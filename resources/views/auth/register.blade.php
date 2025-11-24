@extends('components.layoutAuth')

@section('content')

<style>
    /* ===== Background halaman ===== */
    body {
        background: #eef0ff !important;
        font-family: 'Poppins', sans-serif !important;
    }

    /* ===== Mengubah card default Tailwind menjadi auth-card ===== */
    .min-h-screen .bg-white {
        background: #f3f4ff !important;
        width: 420px !important;
        padding: 40px !important;
        border-radius: 18px !important;
        border: 1px solid #cdd3ff !important;
        box-shadow: 0px 4px 10px rgba(125, 133, 214, 0.2) !important;
    }

    /* ===== Judul SIMKO ===== */
    .min-h-screen h2 {
        font-size: 42px !important;
        font-weight: 800 !important;
        letter-spacing: 1px;
        text-align: center;
        color: #3c457a !important;
        margin-bottom: 22px !important;
    }

    /* ===== Input label ===== */
    .min-h-screen label {
        font-size: 14px !important;
        font-weight: 600 !important;
        color: #4d4e70 !important;
    }

    /* ===== Input ===== */
    .min-h-screen input {
        width: 100% !important;
        padding: 12px 14px !important;
        border-radius: 12px !important;
        border: 1px solid #c6c9ff !important;
        background: #fff !important;
        font-size: 14px !important;
        outline: none !important;
        transition: .2s ease !important;
    }

    .min-h-screen input:focus {
        border-color: #838bdb !important;
        box-shadow: 0 0 0 2px rgba(131, 139, 219, 0.35) !important;
    }

    /* ===== Tombol Login ===== */
    .min-h-screen button {
        width: 100% !important;
        padding: 11px !important;
        background: #474f91 !important;
        border-radius: 25px !important;
        color: #fff !important;
        font-weight: 700 !important;
        font-size: 16px !important;
        border: none !important;
        cursor: pointer !important;
        transition: .2s ease !important;
        box-shadow: 0 3px 6px rgba(71, 79, 145, 0.35) !important;
    }

    .min-h-screen button:hover {
        background: #3e467f !important;
    }

    .min-h-screen button:active {
        transform: scale(0.97);
    }

    /* ===== Link Register ===== */
    .min-h-screen p {
        font-size: 14px !important;
        color: #4d4e70 !important;
    }

    .min-h-screen a {
        color: #3b3f7f !important;
        font-weight: 600 !important;
        text-decoration: none !important;
    }

    .min-h-screen a:hover {
        text-decoration: underline !important;
    }

    /* ===== Alert Message (success/error) ===== */
    .bg-green-100, .bg-red-100 {
        border-radius: 10px !important;
        font-size: 14px !important;
    }

</style>

<div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="bg-white shadow-xl rounded-xl p-8 w-full max-w-md">
        <h2 class="text-2xl font-bold text-center mb-6">SIMKO</h2>

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>- {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.post') }}">
            @csrf
            <div class="mb-4">
                <label class="block mb-1 font-medium">Nama Lengkap</label>
                <input type="text" name="name" class="w-full border rounded p-2" required value="{{ old('name') }}">
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-medium">Email</label>
                <input type="email" name="email" class="w-full border rounded p-2" required value="{{ old('email') }}">
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-medium">Password</label>
                <input type="password" name="password" class="w-full border rounded p-2" required>
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-medium">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="w-full border rounded p-2" required>
            </div>

            <button type="submit" class="w-full bg-green-600 text-white p-2 rounded hover:bg-green-700 transition">
                Register
            </button>

            <p class="text-sm text-center mt-4">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Login</a>
            </p>
        </form>
    </div>
</div>
@endsection
