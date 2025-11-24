<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PembayaranKas extends Model
{
    use HasFactory;

    protected $table = 'pembayaran_kas';

    protected $fillable = [
        'data_anggota_id',
        'kas_bulan_id',
        'jumlah_bayar',
        'tanggal_bayar',
        'status',
    ];

    // Relasi dengan DataAnggota pada kolom data_anggota_id
    public function anggota()
    {
        return $this->belongsTo(DataAnggota::class, 'data_anggota_id');
    }

    // Relasi dengan Kas Bulan pada kolom kas_bulan_id
    public function kasBulan()
    {
        return $this->belongsTo(KasBulan::class, 'kas_bulan_id');
    }
}
