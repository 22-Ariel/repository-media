<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MediaController extends Controller
{
    /**
     * GET /api/media
     */
    public function index()
    {
        $data = DB::table('media')->get();

        return response()->json([
            'status' => 'success',
            'data' => $data
        ], 200);
    }

    /**
     * POST /api/media
     */
    public function store(Request $request)
    {
        // VALIDASI 🔥
        $request->validate([
            'mahasiswa_id' => 'required|integer',
            'kategori_id' => 'required|integer',
            'judul' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer'
        ]);

        try {
            DB::table('media')->insert([
                'mahasiswa_id' => $request->mahasiswa_id,
                'kategori_id' => $request->kategori_id,
                'judul' => $request->judul,
                'deskripsi' => $request->deskripsi,
                'judul_penelitian' => $request->judul_penelitian,
                'tahun_terbit' => $request->tahun_terbit,
                'link_media' => $request->link_media,
                'gambar_cover' => $request->gambar_cover,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil ditambahkan'
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyimpan data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET /api/media/{id}
     */
    public function show($id)
    {
        $data = DB::table('media')
            ->where('media_id', $id)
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
        ], 200);
    }

    /**
     * PUT /api/media/{id}
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'mahasiswa_id' => 'required|integer',
            'kategori_id' => 'required|integer',
            'judul' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer'
        ]);

        $cek = DB::table('media')->where('media_id', $id)->first();

        if (!$cek) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        DB::table('media')
            ->where('media_id', $id)
            ->update([
                'mahasiswa_id' => $request->mahasiswa_id,
                'kategori_id' => $request->kategori_id,
                'judul' => $request->judul,
                'deskripsi' => $request->deskripsi,
                'judul_penelitian' => $request->judul_penelitian,
                'tahun_terbit' => $request->tahun_terbit,
                'link_media' => $request->link_media,
                'gambar_cover' => $request->gambar_cover,
                'updated_at' => now(),
            ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil diupdate'
        ], 200);
    }

    /**
     * DELETE /api/media/{id}
     */
    public function destroy($id)
    {
        $cek = DB::table('media')->where('media_id', $id)->first();

        if (!$cek) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        DB::table('media')
            ->where('media_id', $id)
            ->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil dihapus'
        ], 200);
    }
}