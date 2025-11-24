<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiPemasukan extends Model
{
    use HasFactory;

    protected $table = 'transaksi_pemasukans';

    protected $fillable = [
        'anggaran_kegiatan_id',
        'deskripsi',
        'tanggal_transaksi',
        'jumlah',
        'bukti',
    ];

    // Relasi ke tabel anggaran, setiap pemasukan akan bergantung pada tabel anggaran kegiatan
    public function kegiatan()
    {
        return $this->belongsTo(AnggaranKegiatan::class, 'anggaran_kegiatan_id');
    }
}
