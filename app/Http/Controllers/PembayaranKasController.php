<?php

namespace App\Http\Controllers;

use App\Models\PembayaranKas;
use App\Models\KasBulan;
use App\Models\Iuran;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PembayaranKasController extends Controller
{
    public function index()
    {
        Carbon::setLocale('id');
        $namaBulanIni = Carbon::now()->translatedFormat('F Y');

        $kasBulan = KasBulan::where('bulan', $namaBulanIni)->first();

        $sudahBayar = collect([]);
        $belumBayar = collect([]);
        $jumlahSudah = 0;
        $jumlahBelum = 0;
        $totalKasBulanIni = 0;

        if ($kasBulan) {
            $transaksi = PembayaranKas::with('anggota')
                          ->where('kas_bulan_id', $kasBulan->id)
                          ->get();

            $sudahBayar = $transaksi->where('status', 'sudah');

            //Ambil yang belum bayar, tapi filter hanya yang status anggotanya 'aktif'
            $belumBayar = $transaksi->where('status', 'belum')->filter(function ($item) {

                return $item->anggota && $item->anggota->status == 'aktif';
            });

            $jumlahSudah = $sudahBayar->count();
            $jumlahBelum = $belumBayar->count();
            $totalKasBulanIni = $sudahBayar->sum('jumlah_bayar');
        }

        $totalKeseluruhan = Iuran::where('status', 'lunas')->sum('jumlah_iuran');

        return view('daftarKas', compact(
            'namaBulanIni', 'kasBulan', 'sudahBayar', 'belumBayar',
            'totalKasBulanIni', 'totalKeseluruhan', 'jumlahSudah', 'jumlahBelum'
        ));
    }

    public function update(Request $request, $id)
    {
        $pembayaran = PembayaranKas::findOrFail($id);


        $kasBulan = KasBulan::find($pembayaran->kas_bulan_id);
        $namaBulan = $kasBulan ? $kasBulan->bulan : Carbon::now()->translatedFormat('F Y');

        // Logika reset status
        if ($request->action == 'batal') {

            //menguurangi Statistik Kas Bulanan
            if($kasBulan) {
                $kasBulan->decrement('total_kas_bulan', $pembayaran->jumlah_bayar);

            }

            // hapus Data di Tabel Iuran (Agar tidak muncul di riwayat user)
            Iuran::where('data_anggota_id', $pembayaran->data_anggota_id)->where('bulan_pembayaran', $namaBulan)->delete();

            //ganti Checklist jadi 'belum'
            $pembayaran->update([
                'status' => 'belum',
                'jumlah_bayar' => 0,
                'tanggal_bayar' => null,
            ]);

            return redirect()->back()->with('success', 'Status pembayaran berhasil dibatalkan/direset.');
        }

        // Logika untuk konfirmasi yang bayar manual

        $request->validate(['jumlah_bayar' => 'required|numeric|min:1']);

        //Update Checklist
        $pembayaran->update([
            'status' => 'sudah',
            'jumlah_bayar' => $request->jumlah_bayar,
            'tanggal_bayar' => now(),
        ]);

        // create iuran supaya konfirmasi yang bayar manual masuk ke tabel iuran juga dengan ststus lunas
        $cekIuran = Iuran::where('data_anggota_id', $pembayaran->data_anggota_id)->where('bulan_pembayaran', $namaBulan) ->first();

        if (!$cekIuran) {
            Iuran::create([
                'data_anggota_id' => $pembayaran->data_anggota_id,
                'bulan_pembayaran' => $namaBulan,
                'tanggal_bayar' => now(),
                'jumlah_iuran' => $request->jumlah_bayar,
                'status' => 'lunas',
                'bukti' => null // Null = Manual
            ]);
        } else {
            // Jika data sisaan lama masih ada, update saja
            $cekIuran->update([
                'status' => 'lunas',
                'jumlah_iuran' => $request->jumlah_bayar
            ]);
        }

        // 3. Update Statistik
        if($kasBulan) {
            $totalReal = $kasBulan->pembayaranKas()->where('status', 'sudah')->sum('jumlah_bayar');
            $kasBulan->update(['total_kas_bulan' => $totalReal]);
        }

        return redirect()->back()->with('success', 'Pembayaran berhasil dikonfirmasi dan tercatat di riwayat.');
    }
}
