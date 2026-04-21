<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    // 🔍 Ambil semua data
    public function index()
    {
        $data = DB::table('mahasiswa')->get();

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    // 🔎 Ambil 1 data berdasarkan ID
    public function show($id)
    {
        $data = DB::table('mahasiswa')
            ->where('mahasiswa_id', $id)
            ->first();

        if (!$data) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    // 🆕 FORM CREATE (API)
    public function create()
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Form create mahasiswa',
            'fields' => [
                'nama_lengkap' => 'string',
                'nim' => 'string',
                'prodi_id' => 'integer'
            ]
        ]);
    }

    // ➕ Tambah data
    public function store(Request $request)
    {
        DB::table('mahasiswa')->insert([
            'nama_lengkap' => $request->nama_lengkap,
            'nim' => $request->nim,
            'prodi_id' => $request->prodi_id
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil ditambahkan'
        ], 201); // ✅ DIUBAH DI SINI
    }

    // ✏️ Update data
    public function update(Request $request, $id)
    {
        $updated = DB::table('mahasiswa')
            ->where('mahasiswa_id', $id)
            ->update([
                'nama_lengkap' => $request->nama_lengkap,
                'nim' => $request->nim,
                'prodi_id' => $request->prodi_id
            ]);

        if (!$updated) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak ditemukan atau tidak berubah'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil diupdate'
        ]);
    }

    // 🗑️ Hapus data
    public function destroy($id)
    {
        $deleted = DB::table('mahasiswa')
            ->where('mahasiswa_id', $id)
            ->delete();

        if (!$deleted) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil dihapus'
        ]);
    }
}