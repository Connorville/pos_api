<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return response()->json([
            'message' => 'Daftar produk',
            'data' => Product::orderBy('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|min:3|max:100',
            'kategori' => 'sometimes|required|string|max:50',
            'harga' => 'required|integer|min:1|max:1000000',
            'stok' => 'sometimes|required|integer|min:0',
        ]);

        $product = Product::create($data);

        return response()->json([
            'message' => 'Produk berhasil ditambahkan',
            'data' => $product,
        ], 201);
    }

    public function show(Product $product)
    {
        return response()->json([
            'message' => 'Detail produk',
            'data' => $product,
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'nama' => 'sometimes|required|string|min:3|max:100',
            'kategori' => 'sometimes|required|string|max:50',
            'harga' => 'sometimes|required|integer|min:1|max:1000000',
            'stok' => 'sometimes|required|integer|min:0',
        ]);

        $product->update($data);

        return response()->json([
            'message' => 'Produk berhasil diubah',
            'data' => $product,
        ]);
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return response()->json([
            'message' => 'Produk berhasil dihapus',
        ]);
    }
}