<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    use HasFactory;

    // Nama tabel di database (pastikan sesuai, biasanya 'beritas' atau 'berita')
    protected $table = 'beritas'; 

    // Ini adalah kunci untuk memperbaiki error format() tadi
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Kolom yang boleh diisi
    protected $fillable = [
        'judul',
        'isi',
        'gambar',
    ];
}