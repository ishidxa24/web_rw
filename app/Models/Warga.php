<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warga extends Model
{
    use HasFactory;

    // Memberitahu Laravel bahwa model ini menggunakan tabel 'wargas'
    protected $table = 'wargas';

    // Kolom mana saja yang boleh diisi datanya (Mass Assignment)
    protected $fillable = [
        'nik',
        'nama_lengkap',
        'alamat',
        'no_hp',
        'status',
    ];
}
