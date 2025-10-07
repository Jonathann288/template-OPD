<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Katasambutan extends Model
{
    protected $table = 'katasambutan';
    protected $fillable = [
        'judul',
        'deskripsi',
        'nama_kepala_badan',
        'image',
    ];
}

