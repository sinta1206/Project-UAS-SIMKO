<?php

namespace App\Http\Controllers;

use App\Models\KasBulan;
use App\Models\DataAnggota;
use App\Models\PembayaranKas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasBulanController extends Controller
{
    // Menampilkan form buat bulan baru
    public function create()
    {
        return view('kas_bulan.create');
    }

    // Menyimpan Bulan Baru & Generate Tagihan Otomatis
    public function store(Request $request)
    {
        $request->validate([
            'bulan' => 'required|string|unique:kas_bulans,bulan',
            'target_per_anggota' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {

            //Simpan informasi tagihan bulan ke berapa dan generate tagihan otomatis
            $kasBulan = KasBulan::create($request->only('bulan', 'target_per_anggota'));

            //Generate Tagihan 'belum bayar' untuk semua anggota aktif
            $anggotaAktif = DataAnggota::where('status', 'aktif')->get();

            foreach ($anggotaAktif as $anggota) {
                PembayaranKas::create([
                    'data_anggota_id' => $anggota->id,
                    'kas_bulan_id'    => $kasBulan->id,
                    'jumlah_bayar'    => 0,       // Awalnya 0
                    'status'          => 'belum',
                ]);
            }
        });

        return redirect()->route('daftarKas.index')->with('success', 'Bulan kas baru berhasil dibuat.');
    }
}
