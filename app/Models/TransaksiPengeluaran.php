<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiPengeluaran extends Model
{
    use HasFactory;

    protected $table = 'transaksi_pengeluarans';

    protected $fillable = [
        'anggaran_kegiatan_id',
        'deskripsi',
        'tanggal_transaksi',
        'jumlah',
        'bukti',
    ];

    // Relasi dengan AnggaranKegiatan, transaksi pengeluaran bergantung pada tabel anggran kegiatan
    public function kegiatan()
    {
        return $this->belongsTo(AnggaranKegiatan::class, 'anggaran_kegiatan_id');
    }
}
