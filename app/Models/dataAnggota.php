<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;


class DataAnggota extends Model
{
    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'email',
        'alamat',
        'no_telepon',
        'divisi',
        'tanggal_bergabung',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

