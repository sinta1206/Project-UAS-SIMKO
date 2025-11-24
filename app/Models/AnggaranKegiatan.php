<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnggaranKegiatan extends Model
{
    use HasFactory;

    protected $table = 'anggaran_kegiatans';

    protected $fillable = [
        'kegiatan',
        'tanggal_terlaksana',
        'anggaran',
        'status',
    ];
}
