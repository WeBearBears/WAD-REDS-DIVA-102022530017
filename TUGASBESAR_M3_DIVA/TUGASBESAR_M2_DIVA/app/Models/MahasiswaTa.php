<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MahasiswaTa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa_ta';

    protected $fillable = [
        'nim',
        'nama',
        'fakultas',
        'jurusan',
        'angkatan',
        'sks_lulus',
        'status',
        'judul_ta',
    ];
}