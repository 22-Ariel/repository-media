<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prodi extends Model
{
    protected $table = 'prodi';

    protected $primaryKey = 'prodi_id';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'nama_prodi',
        'singkatan'
    ];

    public $timestamps = true; // kalau tabel kamu ada created_at & updated_at
}