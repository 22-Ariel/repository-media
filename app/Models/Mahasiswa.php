<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';

    protected $primaryKey = 'mahasiswa_id';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'nim',
        'nama_lengkap',
        'prodi_id'
    ];

    public $timestamps = true; // kalau tabel ada created_at & updated_at
}