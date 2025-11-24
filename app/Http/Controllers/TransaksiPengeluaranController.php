<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransaksiPengeluaran;
use App\Models\AnggaranKegiatan;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class TransaksiPengeluaranController extends Controller
{
    // Menampilkan daftar transaksi pengeluaran dengan Fitur Search
    public function index(Request $request)
    {
        // Relasi untuk menampilkan dropdown pilih anggran kegiatan
        $query = TransaksiPengeluaran::with('kegiatan')->latest();

        //Logika untuk search bar
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;

            $query->where(function($q) use ($search) {
                $q->where('deskripsi', 'like', '%' . $search . '%')
                  ->orWhere('jumlah', 'like', '%' . $search . '%')
                  ->orWhere('tanggal_transaksi', 'like', '%' . $search . '%');

            });
        }

        //Eksekusi dengan pagination
        $transaksiPengeluaran = $query->paginate(10);

        //kode ini digunakan agar search tidak hilang saat pindah halaman
        $transaksiPengeluaran->appends(['search' => $request->search]);

        return view('transaksiPengeluaran.index', compact('transaksiPengeluaran'));
    }

    public function create()
    {
        $kegiatans = AnggaranKegiatan::all();
        return view('transaksiPengeluaran.create', compact('kegiatans'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'anggaran_kegiatan_id' => 'required|exists:anggaran_kegiatans,id',
            'deskripsi'            => 'required|string|max:255',
            'tanggal_transaksi'    => 'required|date',
            'jumlah'               => 'required|numeric|min:0',
            'bukti'                => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->route('transaksiPengeluaran.create')
                        ->withErrors($validator)
                        ->withInput();
        }

        $data = $request->except('bukti');

        if ($request->hasFile('bukti')) {
            $path = $request->file('bukti')->store('public/bukti_pengeluaran');
            $data['bukti'] = basename($path);
        }

        TransaksiPengeluaran::create($data);

        return redirect()->route('transaksiPengeluaran.index')->with('success', 'Transaksi pengeluaran berhasil ditambahkan.');
    }

    public function edit(TransaksiPengeluaran $transaksiPengeluaran)
    {
        $kegiatans = AnggaranKegiatan::all();
        return view('transaksiPengeluaran.edit', compact('transaksiPengeluaran', 'kegiatans'));
    }

    public function update(Request $request, TransaksiPengeluaran $transaksiPengeluaran)
    {
        $validator = Validator::make($request->all(), [
            'anggaran_kegiatan_id' => 'required|exists:anggaran_kegiatans,id',
            'deskripsi'            => 'required|string|max:255',
            'tanggal_transaksi'    => 'required|date',
            'jumlah'               => 'required|numeric|min:0',
            'bukti'                => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->route('transaksiPengeluaran.edit', ['transaksiPengeluaran' => $transaksiPengeluaran->id])
                        ->withErrors($validator)
                        ->withInput();
        }

        $data = $request->except('bukti');

        if ($request->hasFile('bukti')) {
            if ($transaksiPengeluaran->bukti) {
                Storage::delete('public/bukti_pengeluaran/' . $transaksiPengeluaran->bukti);
            }

            $path = $request->file('bukti')->store('public/bukti_pengeluaran');
            $data['bukti'] = basename($path);
        }

        $transaksiPengeluaran->update($data);

        return redirect()->route('transaksiPengeluaran.index')->with('success', 'Transaksi pengeluaran berhasil diperbarui.');
    }

    public function destroy(TransaksiPengeluaran $transaksiPengeluaran)
    {
        if ($transaksiPengeluaran->bukti) {
            Storage::delete('public/bukti_pengeluaran/' . $transaksiPengeluaran->bukti);
        }

        $transaksiPengeluaran->delete();

        return redirect()->route('transaksiPengeluaran.index')->with('success', 'Transaksi pengeluaran berhasil dihapus.');
    }
}
