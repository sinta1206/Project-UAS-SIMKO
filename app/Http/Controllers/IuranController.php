<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Iuran;
use Illuminate\Support\Facades\Validator;
use App\Models\DataAnggota;
use App\Models\Rekening;
use Illuminate\Support\Facades\Auth;

class IuranController extends Controller
{

    // A. bagian user (Iuran Saya)
    public function index()
    {
        $user = Auth::user();
        $anggota = DataAnggota::where('user_id', $user->id)->first();

        if (!$anggota) {
            $iuran = Iuran::where('id', -1)->paginate(10);
        } else {
            $iuran = Iuran::where('data_anggota_id', $anggota->id)->latest()->paginate(10);
        }

        // Ambil rekening pertama
        $rekening = Rekening::first();

        return view('iuran.index', compact('iuran', 'anggota', 'rekening'));
    }

    public function create()
    {
        return view('iuran.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'bulan_pembayaran' => 'required',
            'tanggal_bayar'    => 'required|date',
            'jumlah_iuran'     => 'required|numeric',
            'bukti'            => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user = Auth::user();
        $anggota = DataAnggota::where('user_id', $user->id)->first();

        if (!$anggota) {
            return redirect()->route('profilSaya.index')->with('warning', 'Lengkapi profil dulu.');
        }

        $imageName = null;
        if ($request->hasFile('bukti')) {
            $imageName = time().'.'.$request->bukti->extension();
            $request->bukti->move(public_path('uploads/bukti_bayar'), $imageName);
        }

        Iuran::create([
            'data_anggota_id'   => $anggota->id,
            'bulan_pembayaran'  => $request->bulan_pembayaran,
            'tanggal_bayar'     => $request->tanggal_bayar,
            'jumlah_iuran'      => $request->jumlah_iuran,
            'status'            => 'belum lunas', // Default User upload
            'bukti'             => $imageName,
        ]);

        return redirect()->route('iuran.index')->with('success', 'Pembayaran dikirim, menunggu verifikasi.');
    }

    //bagian admin (Kelola Bukti Iuran)

    // logika untuk kelola bukti iuran
    public function adminIndex()
    {
        if (Auth::user()->role !== 'admin') {
            return abort(403, 'Akses Ditolak');
        }

        // menampilkan seluruh data, yang belum lunas di atas
        $iuran = Iuran::with('anggota')->orderByRaw("FIELD(status, 'belum lunas', 'lunas')")->latest()->paginate(10);

        return view('iuran.admin_index', compact('iuran'));
    }

    // C. fungsi yang ada di user dan admin (Edit/Update/Delete)
    public function edit($id)
    {
        $iuran = Iuran::findOrFail($id);
        $user = Auth::user();

        // Bypass untuk Admin
        if ($user->role === 'admin') {
            return view('iuran.edit', compact('iuran'));
        }

        // Cek kepemilikan untuk User Biasa
        $anggota = DataAnggota::where('user_id', $user->id)->first();
        if ($anggota && $iuran->data_anggota_id != $anggota->id) {
            return abort(403, 'Anda tidak berhak mengedit data ini.');
        }

        return view('iuran.edit', compact('iuran'));
    }

    public function update(Request $request, $id)
    {
        $iuran = Iuran::findOrFail($id);

        $request->validate([
            'bulan_pembayaran' => 'required|string|max:255',
            'tanggal_bayar' => 'required|date',
            'jumlah_iuran' => 'required|numeric|min:0',
            'bukti' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Logic Upload Gambar
        if ($request->hasFile('bukti')) {
            if ($iuran->bukti && file_exists(public_path('uploads/bukti_bayar/'.$iuran->bukti))) {
                unlink(public_path('uploads/bukti_bayar/'.$iuran->bukti));
            }
            $imageName = time().'.'.$request->bukti->extension();
            $request->bukti->move(public_path('uploads/bukti_bayar'), $imageName);
            $iuran->bukti = $imageName;
        }

        $iuran->bulan_pembayaran = $request->bulan_pembayaran;
        $iuran->tanggal_bayar = $request->tanggal_bayar;
        $iuran->jumlah_iuran = $request->jumlah_iuran;

        // Admin bisa ubah status lewat sini
        if($request->has('status')){
             $iuran->status = $request->status;
        }

        $iuran->save();

        // Jika Admin yang update (Verifikasi), kembali ke halaman Admin
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.iuran.index')->with('success', 'Status pembayaran berhasil diperbarui.');
        }

        // Jika User yang update, kembali ke halaman User
        return redirect()->route('iuran.index')->with('success', 'Data iuran berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $iuran = Iuran::findOrFail($id);
        $user = Auth::user();

        if ($user->role !== 'admin') {
            $anggota = DataAnggota::where('user_id', $user->id)->first();
            if ($anggota && $iuran->data_anggota_id != $anggota->id) {
                 return abort(403, 'Dilarang menghapus data orang lain.');
            }
        }

        if ($iuran->bukti && file_exists(public_path('uploads/bukti_bayar/'.$iuran->bukti))) {
            unlink(public_path('uploads/bukti_bayar/'.$iuran->bukti));
        }

        $iuran->delete();

        // Redirect Back agar fleksibel (bisa balik ke admin atau user page)
        return redirect()->back()->with('success', 'Data iuran dihapus.');
    }
}
