<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProdiController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\MahasiswaController;

// TEST
Route::get('/test', function () {
    return response()->json(['message' => 'API jalan']);
});

// PRODI
Route::get('/prodi/create', [ProdiController::class, 'create']); // 
Route::get('/prodi', [ProdiController::class, 'index']);
Route::post('/prodi', [ProdiController::class, 'store']);
Route::get('/prodi/{id}', [ProdiController::class, 'show']);
Route::put('/prodi/{id}', [ProdiController::class, 'update']);
Route::delete('/prodi/{id}', [ProdiController::class, 'destroy']);

// MEDIA
Route::get('/media/create', [MediaController::class, 'create']); // 
Route::get('/media', [MediaController::class, 'index']);
Route::post('/media', [MediaController::class, 'store']);
Route::get('/media/{id}', [MediaController::class, 'show']);
Route::put('/media/{id}', [MediaController::class, 'update']);
Route::delete('/media/{id}', [MediaController::class, 'destroy']);

// KATEGORI
Route::get('/kategori/create', [KategoriController::class, 'create']); // 
Route::get('/kategori', [KategoriController::class, 'index']);
Route::post('/kategori', [KategoriController::class, 'store']);
Route::get('/kategori/{id}', [KategoriController::class, 'show']);
Route::put('/kategori/{id}', [KategoriController::class, 'update']);
Route::delete('/kategori/{id}', [KategoriController::class, 'destroy']);

// MAHASISWA
Route::get('/mahasiswa/create', [MahasiswaController::class, 'create']); // 
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);
Route::post('/mahasiswa', [MahasiswaController::class, 'store']);
Route::get('/mahasiswa/{id}', [MahasiswaController::class, 'show']);
Route::put('/mahasiswa/{id}', [MahasiswaController::class, 'update']);
Route::delete('/mahasiswa/{id}', [MahasiswaController::class, 'destroy']);