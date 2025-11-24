<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\DataAnggota;
use App\Models\Iuran;

class UserDashboardController extends Controller
{
    public function index()
    {
        //ambil data user
        $user = Auth::user();

        //cari data anggota berdasarkan user_id, jika ada maka datanya diambil, jika tidak ada, maka insert baru
        $anggota = DataAnggota::firstOrCreate(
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

        //Hitung periode iuran yang sudah lunas baik yang bayar lewat rekening atau manual
        $periodeLunas = Iuran::where('data_anggota_id', $anggota->id)->where('status', 'lunas')->count();

        // ambil daat iuran yang paling terakhir dari tabel iuran
        $riwayatIuran = Iuran::where('data_anggota_id', $anggota->id)->latest()->take(3)->get();

        // 5. kirim datanya ke view
        return view('dashboardUser', [
            'anggota'       => $anggota,
            'periodeLunas'  => $periodeLunas,
            'daftarIuran'   => $riwayatIuran,
            'user'          => $user
        ]);
    }
}
