<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Prodi;

class ProdiController extends Controller
{
    // 🔍 INDEX (GET semua data)
    public function index()
    {
        $prodi = Prodi::all();
        return response()->json($prodi);
    }

    // 🆕 FORM CREATE (API)
    public function create()
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Struktur input prodi',
            'data' => [
                'nama_prodi' => '',
                'singkatan' => ''
            ]
        ]);
    }

    // ➕ STORE / SIMPAN
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_prodi' => 'required|string|max:255',
            'singkatan' => 'required|string|max:10'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $prodi = Prodi::create([
            'nama_prodi' => $request->nama_prodi,
            'singkatan' => $request->singkatan
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $prodi
        ], 201);
    }

    // 🔎 SHOW (GET BY prodi_id)
    public function show($id)
    {
        $prodi = Prodi::where('prodi_id', $id)->first();

        if (!$prodi) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json($prodi);
    }

    // ✏️ UPDATE
    public function update(Request $request, $id)
    {
        $prodi = Prodi::where('prodi_id', $id)->first();

        if (!$prodi) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_prodi' => 'required|string|max:255',
            'singkatan' => 'required|string|max:10'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $prodi->update([
            'nama_prodi' => $request->nama_prodi,
            'singkatan' => $request->singkatan
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $prodi
        ]);
    }

    // 🗑️ DELETE / HAPUS
    public function destroy($id)
    {
        $prodi = Prodi::where('prodi_id', $id)->first();

        if (!$prodi) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $prodi->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil dihapus'
        ]);
    }
}