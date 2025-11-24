<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfilSaya extends Model
{
    use HasFactory;

    protected $table = 'profil_saya';

    protected $fillable = [
        'nama_lengkap',
        'no_telepon',
        'email',
        'divisi',
        'tanggal_bergabung',
        'status',
    ];

    // Relasi: Satu anggota punya banyak iuran
    public function iurans()
    {
        return $this->hasMany(Iuran::class, 'profil_saya_id');
    }
}
