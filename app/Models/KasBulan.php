<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KasBulan extends Model
{
    use HasFactory;

    protected $table = 'kas_bulans';

    protected $fillable = [
        'bulan',
        'target_per_anggota',
        'total_kas_bulan',
        'total_keseluruhan',
    ];
    
    public function pembayaranKas()
    {
        return $this->hasMany(PembayaranKas::class, 'kas_bulan_id');
    }
}
