<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class ProdukController extends Controller
{
    public function index()
    {
        $produks = Produk::all(); 
        // Mendapatkan seluruh record dari tabel produks
        // hasilnya dimasukkan ke dalam variabel $produks

        return response()->json([
            'message' => 'Berhasil mendapatkan data seluruh produk',
            'data' => $produks
        ]);
    }

    public function store(Request $request){
        $validated = $request->validate([
            'nama' => 'required|max:50|string',
            'harga' => 'required|max_digits:10|integer',
            'stok' => 'required|max_digits:6|integer',
        ]);

        $produk = Produk::create($validated);

        return response()->json([
            'message' => 'Berhasil menambahkan produk baru',
            'data' => $produk
        ]);
    }

    public function show($id){  
        $produk = Produk::findOrFail($id);

        return response()->json([
            'message' => "berhasil mendapatkan detail produk: " . $produk->nama,
            'data' => $produk
        ]);
    }

    public function update(Request $request, $id){
        $produk = Produk::findOrFail($id);
        $validated = $request->validate([
            'nama' => 'nullable|max:50|string',
            'harga' => 'nullable|max_digits:10|integer',
            'stok' => 'nullable|max_digits:6|integer',
        ]);

        $produk->update($validated);

        return response()->json([
            'message' => 'Berhasil mengupdate produk: ' . $produk->nama,
            'data' => $produk
        ]);
    }

    public function destroy($id){
        $produk = Produk::findOrFail($id);

        $produk->delete();

        return response()->json([
            'message' => 'Berhasil menghapus produk: ' . $produk->nama
        ]);
    }
}
