<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    //menampilkan halaman login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    //proses login
    public function login(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);


        if (Auth::attempt($credentials)) {
            // Regenerate session untuk keamanan (Mencegah Session Fixation)
            $request->session()->regenerate();

            // logika redirect berdasarkan role(admin/user)
            // Mengambil data user yang sedang login
            $user = Auth::user();

            if ($user->role === 'admin') {
                // Jika Admin, lempar ke dashboard admin
                return redirect()->intended('admin/dashboard');
            } else {
                // Jika User biasa, lempar ke dashboard user
                return redirect()->intended('dashboard');
            }
        }

        // Jika Login Gagal (Password/Email salah)
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    //proses logout
    public function logout(Request $request)
    {
        Auth::logout();

        // Invalidate session & token supaya tidak bisa di-back
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    // Menampilkan halaman register
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Proses register
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|confirmed|min:6',
        ]);

        // Create User
        \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'user', // default role user
        ]);

        // Arahkan ke route 'login' dengan pesan sukses
        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login dengan akun Anda.');
    }
}
