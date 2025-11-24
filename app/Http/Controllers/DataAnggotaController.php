<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\DataAnggota;
use Illuminate\Http\Request;

class DataAnggotaController extends Controller
{
   public function index(Request $request)
    {
        $query = DataAnggota::with('user')->latest();

        // Logika Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;

            $query->where(function($q) use ($search) {
                $q->where('nama_lengkap', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhere('divisi', 'like', '%' . $search . '%')
                  ->orWhere('alamat', 'like', '%' . $search . '%');
            });
        }
        // Eksekusi query dengan pagination
        $dataAnggota = $query->paginate(10);

        // Append query string agar saat pindah halaman, pencarian tidak hilang
        if($request->has('search')){
            $dataAnggota->appends(['search' => $request->search]);
        }

        return view('dataAnggota.index', compact('dataAnggota'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required',
            'email' => 'required|email|unique:users,email', // Validasi email unik di tabel users
            'alamat' => 'required',
            'no_telepon' => 'required',
            'divisi' => 'required',
            'tanggal_bergabung' => 'required|date',
            'status' => 'required'
        ], [
            'email.unique' => 'Email ini sudah terdaftar pada akun lain.',
        ]);

        //Buat akun user
        $user = User::create([
            'name' => $request->nama_lengkap,
            'email' => $request->email,
            'password' => bcrypt('user123'), // Password default di-hash
            'role' => 'user',
        ]);

        //Buat data anggota
        DataAnggota::create([
            'user_id' => $user->id,
            'nama_lengkap' => $request->nama_lengkap,
            'email' => $request->email,
            'alamat' => $request->alamat,
            'no_telepon' => $request->no_telepon,
            'divisi' => $request->divisi,
            'tanggal_bergabung' => $request->tanggal_bergabung,
            'status' => $request->status,
        ]);

        return redirect()->route('dataAnggota.index')->with('success', 'Anggota berhasil ditambahkan');
    }

    public function edit($id)
    {
        $dataAnggota = DataAnggota::findOrFail($id);
        return view('dataAnggota.edit', compact('dataAnggota'));
    }

    public function update(Request $request, $id)
    {
        $dataAnggota = DataAnggota::findOrFail($id);

        $request->validate([
            'nama_lengkap' => 'required',
            // Validasi unik email dikecualikan untuk user pemilik akun ini
            'email' => 'required|email|unique:users,email,' . $dataAnggota->user_id,
            'alamat' => 'required',
            'no_telepon' => 'required',
            'divisi' => 'required',
            'status' => 'required',
        ]);

        // Update data user (login info)
        if ($dataAnggota->user) {
            $dataAnggota->user->update([
                'name' => $request->nama_lengkap,
                'email' => $request->email,
            ]);
        }

        // Update data anggota (profil info)
        $dataAnggota->update($request->all());

        return redirect()->route('dataAnggota.index')->with('success', 'Data anggota diperbarui');
    }

    public function destroy($id)
    {
        $dataAnggota = DataAnggota::findOrFail($id);

        // Hapus user/data anggota
        if($dataAnggota->user) {
             $dataAnggota->user->delete();
        }

        $dataAnggota->delete();

        return back()->with('success', 'Anggota berhasil dihapus');
    }
}
