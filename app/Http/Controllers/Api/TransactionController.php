<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function index()
    {
        return response()->json([
            'message' => 'Riwayat transaksi',
            'data' => Transaction::with('items')->latest()->get(),
        ]);
    }

    public function show(Transaction $transaction)
    {
        return response()->json([
            'message' => 'Detail transaksi',
            'data' => $transaction->load('items'),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'bayar' => 'required|integer|min:0',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        $transaction = DB::transaction(function () use ($request) {
            $total = 0;
            $baris = [];

            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);

                if ($product->stok < $item['qty']) {
                    throw ValidationException::withMessages([
                        'items' => 'Stok ' . $product->nama . ' tidak cukup (sisa ' . $product->stok . ').',
                    ]);
                }

                $subtotal = $product->harga * $item['qty'];
                $total += $subtotal;

                $baris[] = [
                    'product_id' => $product->id,
                    'nama' => $product->nama,
                    'harga' => $product->harga,
                    'qty' => $item['qty'],
                    'subtotal' => $subtotal,
                ];

                $product->decrement('stok', $item['qty']);
            }

            if ($request->bayar < $total) {
                throw ValidationException::withMessages([
                    'bayar' => 'Uang bayar kurang dari total ' . $total . '.',
                ]);
            }

            $transaction = Transaction::create([
                'total' => $total,
                'bayar' => $request->bayar,
                'kembalian' => $request->bayar - $total,
            ]);

            $transaction->items()->createMany($baris);

            return $transaction;
        });

        return response()->json([
            'message' => 'Transaksi berhasil',
            'data' => $transaction->load('items'),
        ], 201);
    }
}