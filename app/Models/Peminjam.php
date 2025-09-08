<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjam extends Model
{
    use HasFactory;

    // Nama tabel yang dipakai (default Laravel pakai 'peminjams', kita ganti ke 'peminjam')
    protected $table = 'peminjam';

    // Kolom yang bisa diisi (mass assignment)
    protected $fillable = [
        'nama',
        'kelas',
        'jurusan',
        'no_hp',
    ];
}