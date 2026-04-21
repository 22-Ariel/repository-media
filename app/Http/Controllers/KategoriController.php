<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KategoriController extends Controller
{
    // 🔍 GET semua data
    public function index()
    {
        $data = DB::table('kategori')->get();

        return response()->json($data);
    }

    // 🆕 FORM CREATE (API)
    public function create()
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Struktur input kategori',
            'data' => [
                'nama_kategori' => ''
            ]
        ]);
    }

    // ➕ SIMPAN data
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255'
        ]);

        DB::table('kategori')->insert([
            'nama_kategori' => $request->nama_kategori,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return response()->json([
            'message' => 'Kategori berhasil ditambahkan'
        ], 201);
    }

    // 🔎 AMBIL 1 DATA
    public function show($id)
    {
        $data = DB::table('kategori')->where('id', $id)->first();

        if (!$data) {
            return response()->json([
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json($data);
    }

    // ✏️ UPDATE
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255'
        ]);

        $cek = DB::table('kategori')->where('id', $id)->first();

        if (!$cek) {
            return response()->json([
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        DB::table('kategori')->where('id', $id)->update([
            'nama_kategori' => $request->nama_kategori,
            'updated_at' => now()
        ]);

        return response()->json([
            'message' => 'Data berhasil diupdate'
        ]);
    }

    // 🗑️ DELETE
    public function destroy($id)
    {
        $cek = DB::table('kategori')->where('id', $id)->first();

        if (!$cek) {
            return response()->json([
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        DB::table('kategori')->where('id', $id)->delete();

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);
    }
}