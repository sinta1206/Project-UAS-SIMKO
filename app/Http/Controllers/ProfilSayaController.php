<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\DataAnggota;
use App\Models\User;
use Illuminate\Http\Request;

class ProfilSayaController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        //cari data anggota berdasarkan User ID
        $profil = DataAnggota::where('user_id', $user->id)->first();

        //kalau profil tidak ditemukan, jangan redirect, tapi buat baru.
        if (!$profil) {
            $profil = DataAnggota::create([
                'user_id' => $user->id,
                'nama_lengkap' => $user->name,
                'email' => $user->email,
                'divisi' => 'Anggota Baru',
                'no_telepon' => '-',
                'alamat' => '-',
                'tanggal_bergabung' => now(),
                'status' => 'aktif'
            ]);
        }

        return view('profilSaya.index', compact('profil'));
    }

    public function edit()
    {
        $user = Auth::user();

        $profil = DataAnggota::firstOrCreate(
            ['user_id' => $user->id],
            [
                'nama_lengkap' => $user->name,
                'email' => $user->email,
                'divisi' => 'Anggota Baru',
                'no_telepon' => '-',
                'alamat' => '-',
                'tanggal_bergabung' => now(),
                'status' => 'aktif'
            ]
        );

        return view('profilSaya.edit', compact('profil'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $profil = DataAnggota::where('user_id', $user->id)->firstOrFail();

        // Validasi input
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'no_telepon' => 'required|string|max:20',

        ]);

        $profil->update([
            'nama_lengkap' => $request->nama_lengkap,
            'no_telepon' => $request->no_telepon,

        ]);

        // Terhubung ke akun user (Tabel Users) agar nama yang tertera bisa menyesuaikan dengan nama user yang login
        $user->update([
            'name' => $request->nama_lengkap
        ]);

        return redirect()->route('profilSaya.index')->with('success', 'Profil Anda berhasil diperbarui');
    }
}
