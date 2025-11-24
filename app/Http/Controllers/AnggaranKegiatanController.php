<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AnggaranKegiatan;
use Illuminate\Support\Facades\Validator;

class AnggaranKegiatanController extends Controller
{
    //menampilkan daftar anggaran dengan fitur search
    public function index(Request $request)
    {
        $query = AnggaranKegiatan::latest();

        //Logika search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;

            $query->where(function($q) use ($search) {
                $q->where('kegiatan', 'like', '%' . $search . '%')
                  ->orWhere('anggaran', 'like', '%' . $search . '%')
                  ->orWhere('status', 'like', '%' . $search . '%')
                  ->orWhere('tanggal_terlaksana', 'like', '%' . $search . '%');
            });
        }

        //Eksekusi dengan pagination
        $anggaranKegiatan = $query->paginate(10);

        //Append query string agar search tidak hilang saat pindah halaman
        $anggaranKegiatan->appends(['search' => $request->search]);

        return view('anggaranKegiatan.index', compact('anggaranKegiatan'));
    }

    // Form tambah anggaran
    public function create()
    {
        return view('anggaranKegiatan.create');
    }

    // Proses simpan
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kegiatan' => 'required|string|max:255',
            'tanggal_terlaksana' => 'required|date',
            'anggaran' => 'required|numeric|min:0',
            'status' => 'required|in:terlaksana,belum terlaksana',
        ]);

        if ($validator->fails()) {
            return redirect()->route('anggaranKegiatan.create')->withErrors($validator)->withInput();
        }

        AnggaranKegiatan::create([
            'kegiatan' => $request->kegiatan,
            'tanggal_terlaksana' => $request->tanggal_terlaksana,
            'anggaran' => $request->anggaran,
            'status' => $request->status
        ]);

        return redirect()->route('anggaranKegiatan.index')
            ->with('success', 'Anggaran kegiatan berhasil ditambahkan.');
    }

    // Form edit
    public function edit(AnggaranKegiatan $anggaranKegiatan)
    {
        return view('anggaranKegiatan.edit', compact('anggaranKegiatan'));
    }

    // Proses update
    public function update(Request $request, AnggaranKegiatan $anggaranKegiatan)
    {
        $validator = Validator::make($request->all(), [
            'kegiatan' => 'required|string|max:255',
            'tanggal_terlaksana' => 'required|date',
            'anggaran' => 'required|numeric|min:0',
            'status' => 'required|in:terlaksana,belum terlaksana',
        ]);

        if ($validator->fails()) {
            return redirect()->route('anggaranKegiatan.edit', $anggaranKegiatan->id)->withErrors($validator)->withInput();
        }

        $anggaranKegiatan->update([
            'kegiatan' => $request->kegiatan,
            'tanggal_terlaksana' => $request->tanggal_terlaksana,
            'anggaran' => $request->anggaran,
            'status' => $request->status
        ]);

        return redirect()->route('anggaranKegiatan.index')->with('success', 'Anggaran kegiatan berhasil diperbarui.');
    }

    // Hapus anggaran
    public function destroy(AnggaranKegiatan $anggaranKegiatan)
    {
        $anggaranKegiatan->delete();

        return redirect()->route('anggaranKegiatan.index')->with('success', 'Anggaran kegiatan berhasil dihapus.');
    }
}
