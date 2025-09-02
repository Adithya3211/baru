<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa'; // nama tabel di database
    protected $primaryKey = 'id';   // pastikan ada kolom id di tabel

    protected $fillable = [
        'nama',
        'nim',
        'jurusan',
        'alamat',
    ];
}
