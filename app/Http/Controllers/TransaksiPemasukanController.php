<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransaksiPemasukan;
use App\Models\AnggaranKegiatan;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class TransaksiPemasukanController extends Controller
{
    // Menampilkan daftar transaksi pemasukan dengan fitur Search
    public function index(Request $request)
    {

        $query = TransaksiPemasukan::with('kegiatan')->latest();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;

            $query->where(function($q) use ($search) {
                $q->where('deskripsi', 'like', '%' . $search . '%')
                  ->orWhere('jumlah', 'like', '%' . $search . '%')
                  ->orWhere('tanggal_transaksi', 'like', '%' . $search . '%');

            });
        }

        $transaksiPemasukan = $query->paginate(10);

        $transaksiPemasukan->appends(['search' => $request->search]);

        return view('transaksiPemasukan.index', compact('transaksiPemasukan'));
    }

    public function create()
    {
        $kegiatans = AnggaranKegiatan::all();
        return view('transaksiPemasukan.create', compact('kegiatans'));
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
            return redirect()->route('transaksiPemasukan.create')
                        ->withErrors($validator)
                        ->withInput();
        }

        $data = $request->except('bukti');

        if ($request->hasFile('bukti')) {
            $path = $request->file('bukti')->store('public/bukti_pemasukan');
            $data['bukti'] = basename($path);
        }

        TransaksiPemasukan::create($data);

        return redirect()->route('transaksiPemasukan.index')->with('success', 'Transaksi pemasukan berhasil ditambahkan.');
    }

    public function edit(TransaksiPemasukan $transaksiPemasukan)
    {
        $kegiatans = AnggaranKegiatan::all();
        return view('transaksiPemasukan.edit', compact('transaksiPemasukan', 'kegiatans'));
    }

    public function update(Request $request, TransaksiPemasukan $transaksiPemasukan)
    {
        $validator = Validator::make($request->all(), [
            'anggaran_kegiatan_id' => 'required|exists:anggaran_kegiatans,id',
            'deskripsi'            => 'required|string|max:255',
            'tanggal_transaksi'    => 'required|date',
            'jumlah'               => 'required|numeric|min:0',
            'bukti'                => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->route('transaksiPemasukan.edit', $transaksiPemasukan->id)
                        ->withErrors($validator)
                        ->withInput();
        }

        $data = $request->except('bukti');

        if ($request->hasFile('bukti')) {
            if ($transaksiPemasukan->bukti) {
                Storage::delete('public/bukti_pemasukan/' . $transaksiPemasukan->bukti);
            }
            $path = $request->file('bukti')->store('public/bukti_pemasukan');
            $data['bukti'] = basename($path);
        }

        $transaksiPemasukan->update($data);

        return redirect()->route('transaksiPemasukan.index')->with('success', 'Transaksi pemasukan berhasil diperbarui.');
    }

    public function destroy(TransaksiPemasukan $transaksiPemasukan)
    {
        if ($transaksiPemasukan->bukti) {
            Storage::delete('public/bukti_pemasukan/' . $transaksiPemasukan->bukti);
        }

        $transaksiPemasukan->delete();

        return redirect()->route('transaksiPemasukan.index')->with('success', 'Transaksi pemasukan berhasil dihapus.');
    }
}
