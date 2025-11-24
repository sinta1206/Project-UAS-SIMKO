<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Iuran extends Model
{
    use HasFactory;

    protected $table = 'iurans';

    protected $fillable = [
        'data_anggota_id',
        'bulan_pembayaran',
        'tanggal_bayar',
        'jumlah_iuran',
        'status',
        'bukti',
    ];

    // Relasi ke DataAnggota
    public function anggota()
    {
        return $this->belongsTo(DataAnggota::class, 'data_anggota_id');
    }
}
