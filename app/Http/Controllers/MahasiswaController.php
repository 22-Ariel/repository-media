<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    // ✅ GET semua data → output []
    public function index()
    {
        $data = DB::table('mahasiswa')->get();

        return response()->json($data);
    }

    // ✅ SIMPAN data
    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required',
            'nama_lengkap' => 'required',
            'prodi_id' => 'required'
        ]);

        DB::table('mahasiswa')->insert([
            'nim' => $request->nim,
            'nama_lengkap' => $request->nama_lengkap,
            'prodi_id' => $request->prodi_id,
        ]);

        return response()->json([
            'message' => 'Data mahasiswa berhasil ditambahkan'
        ], 201);
    }

    // ✅ AMBIL 1 DATA
    public function show($id)
    {
        $data = DB::table('mahasiswa')
            ->where('mahasiswa_id', $id)
            ->first();

        if (!$data) {
            return response()->json([
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json($data);
    }

    // ✅ UPDATE
    public function update(Request $request, $id)
    {
        $request->validate([
            'nim' => 'required',
            'nama_lengkap' => 'required',
            'prodi_id' => 'required'
        ]);

        $cek = DB::table('mahasiswa')
            ->where('mahasiswa_id', $id)
            ->first();

        if (!$cek) {
            return response()->json([
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        DB::table('mahasiswa')
            ->where('mahasiswa_id', $id)
            ->update([
                'nim' => $request->nim,
                'nama_lengkap' => $request->nama_lengkap,
                'prodi_id' => $request->prodi_id,
            ]);

        return response()->json([
            'message' => 'Data mahasiswa berhasil diupdate'
        ]);
    }

    // ✅ DELETE
    public function destroy($id)
    {
        $cek = DB::table('mahasiswa')
            ->where('mahasiswa_id', $id)
            ->first();

        if (!$cek) {
            return response()->json([
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        DB::table('mahasiswa')
            ->where('mahasiswa_id', $id)
            ->delete();

        return response()->json([
            'message' => 'Data mahasiswa berhasil dihapus'
        ]);
    }
}