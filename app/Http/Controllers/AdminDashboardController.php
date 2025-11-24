<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransaksiPemasukan;
use App\Models\TransaksiPengeluaran;
use App\Models\AnggaranKegiatan;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // hitung kartu ststistik menggunakan kolom 'jumlah' sesuai migration
        $totalPemasukan   = TransaksiPemasukan::sum('jumlah');
        $totalPengeluaran = TransaksiPengeluaran::sum('jumlah');

        // Saldo = Masuk - Keluar
        $saldoAkhir = $totalPemasukan - $totalPengeluaran;

        // Menghitung jumlah program kerja (Anggaran Kegiatan)
        $totalKegiatan = AnggaranKegiatan::count();

        //data gabungan dari pemasukan dan pengeluaran
        // Ambil 5 data terbaru dari Pemasukan
        $pemasukan = TransaksiPemasukan::with('kegiatan') // Eager load relasi
                    ->latest('tanggal_transaksi')
                    ->take(5)
                    ->get()
                    ->map(function ($item) {
                        $item->jenis_transaksi = 'Pemasukan'; // Label manual
                        return $item;
                    });

        // Ambil 5 data terbaru dari Pengeluaran
        $pengeluaran = TransaksiPengeluaran::with('kegiatan') // Eager load relasi
                      ->latest('tanggal_transaksi')
                      ->take(5)
                      ->get()
                      ->map(function ($item) {
                          $item->jenis_transaksi = 'Pengeluaran'; // Label manual
                          return $item;
                      });

        // menggabungkan keduanya, urutkan berdasarkan tanggal, ambil 10 teratas
        $transaksiGabungan = $pemasukan->merge($pengeluaran)
                                       ->sortByDesc('tanggal_transaksi')
                                       ->take(10);

        // kirim ke view
        return view('dashboardAdmin', [
            'saldo'       => $saldoAkhir,
            'pemasukan'   => $totalPemasukan,
            'pengeluaran' => $totalPengeluaran,
            'anggaran'    => $totalKegiatan,
            'transaksi'   => $transaksiGabungan
        ]);
    }
}
