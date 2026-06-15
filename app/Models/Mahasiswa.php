<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    // Memberitahu Laravel kolom mana saja yang boleh diisi
    protected $fillable = [
        'nim',
        'nama_lengkap',
        'program_studi',
        'angkatan'
    ];
}