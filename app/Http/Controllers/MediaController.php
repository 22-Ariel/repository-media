<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MediaController extends Controller
{
    // 🔍 GET semua data
    public function index()
    {
        $data = DB::table('media')->get();
        return response()->json($data);
    }

    // 🆕 FORM CREATE (API)
    public function create()
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Struktur input media',
            'data' => [
                'mahasiswa_id' => '',
                'kategori_id' => '',
                'judul' => '',
                'deskripsi' => '',
                'judul_penelitian' => '',
                'tahun_terbit' => '',
                'link_media' => '',
                'gambar_cover' => ''
            ]
        ]);
    }

    // ➕ SIMPAN
    public function store(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required|integer',
            'kategori_id' => 'required|integer',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'judul_penelitian' => 'required|string',
            'tahun_terbit' => 'required|integer',
            'link_media' => 'required|url',
            'gambar_cover' => 'required|url'
        ]);

        // 🔥 VALIDASI RELASI
        $cekMahasiswa = DB::table('mahasiswa')
            ->where('mahasiswa_id', $request->mahasiswa_id)
            ->first();

        $cekKategori = DB::table('kategori')
            ->where('kategori_id', $request->kategori_id)
            ->first();

        if (!$cekMahasiswa) {
            return response()->json([
                'message' => 'Mahasiswa tidak ditemukan'
            ], 400);
        }

        if (!$cekKategori) {
            return response()->json([
                'message' => 'Kategori tidak ditemukan'
            ], 400);
        }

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
            'message' => 'Data berhasil ditambahkan'
        ], 201);
    }

    // 🔎 SHOW
    public function show($id)
    {
        $data = DB::table('media')
            ->where('media_id', $id)
            ->first();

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
            'mahasiswa_id' => 'required|integer',
            'kategori_id' => 'required|integer',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'judul_penelitian' => 'required|string',
            'tahun_terbit' => 'required|integer',
            'link_media' => 'required|url',
            'gambar_cover' => 'required|url'
        ]);

        $cek = DB::table('media')->where('media_id', $id)->first();

        if (!$cek) {
            return response()->json([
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
            'message' => 'Data berhasil diupdate'
        ]);
    }

    // 🗑️ DELETE
    public function destroy($id)
    {
        $cek = DB::table('media')->where('media_id', $id)->first();

        if (!$cek) {
            return response()->json([
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        DB::table('media')
            ->where('media_id', $id)
            ->delete();

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);
    }
}