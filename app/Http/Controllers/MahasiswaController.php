<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    /**
     * GET /api/mahasiswa
     */
    public function index()
    {
        $data = DB::table('mahasiswa')->get();

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    /**
     * POST /api/mahasiswa
     */
    public function store(Request $request)
    {
        // VALIDASI 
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
            'status' => 'success',
            'message' => 'Data mahasiswa berhasil ditambahkan'
        ], 201);
    }

    /**
     * GET /api/mahasiswa/{id}
     */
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

    /**
     * PUT /api/mahasiswa/{id}
     */
    public function update(Request $request, $id)
    {
        // VALIDASI
        $request->validate([
            'nim' => 'required',
            'nama_lengkap' => 'required',
            'prodi_id' => 'required'
        ]);

        $update = DB::table('mahasiswa')
            ->where('mahasiswa_id', $id)
            ->update([
                'nim' => $request->nim,
                'nama_lengkap' => $request->nama_lengkap,
                'prodi_id' => $request->prodi_id,
            ]);

        if (!$update) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data gagal diupdate / tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Data mahasiswa berhasil diupdate'
        ]);
    }

    /**
     * DELETE /api/mahasiswa/{id}
     */
    public function destroy($id)
    {
        $delete = DB::table('mahasiswa')
            ->where('mahasiswa_id', $id)
            ->delete();

        if (!$delete) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Data mahasiswa berhasil dihapus'
        ]);
    }
}