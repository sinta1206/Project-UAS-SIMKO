@extends('components.layoutAdmin')

@section('title', 'Dashboard Saya')
@section('page-title', 'Dashboard')

@section('content')
<div class="row">

    <!-- 1. HERO CARD (PROFIL BESAR) -->
    <div class="col-12 mb-4">
        <div class="card hero-card">
            <div class="d-flex flex-column flex-md-row align-items-center align-items-md-start gap-4">

                <!-- Avatar (Inisial Nama) -->
                <div class="avatar-large">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>

                <!-- Info User -->
                <div class="text-center text-md-start flex-grow-1">
                    <h4 class="hero-title">Halo, {{ Auth::user()->name }}! 👋</h4>
                    <p class="hero-subtitle mb-2">
                        Selamat datang di Panel Anggota SIMKO.
                    </p>

                    @if($anggota)
                        <div class="d-flex flex-wrap justify-content-center justify-content-md-start gap-2 mt-3">
                            <span class="badge bg-white text-dark bg-opacity-75 px-3 py-2 rounded-pill">
                                <i class="bi bi-building me-1"></i> Divisi: {{ $anggota->divisi }}
                            </span>
                            <span class="badge bg-white text-dark bg-opacity-75 px-3 py-2 rounded-pill">
                                <i class="bi bi-telephone me-1"></i> {{ $anggota->no_telepon }}
                            </span>
                        </div>
                    @else
                        <div class="alert alert-warning bg-warning text-dark border-0 py-2 px-3 rounded-3 mt-2 d-inline-block mb-0">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            <strong>Perhatian:</strong> Akun Anda belum terhubung dengan Data Anggota. Hubungi Admin.
                        </div>
                    @endif
                </div>

                <!-- Tombol Aksi Cepat (Di Hero) -->
                <div class="d-none d-md-block border-start border-white border-opacity-25 ps-4">
                    <p class="mb-2 small opacity-75">Aksi Cepat</p>
                    <a href="{{ route('iuran.create') }}" class="btn btn-light text-primary fw-bold w-100 mb-2 shadow-sm">
                        <i class="bi bi-plus-lg me-1"></i> Bayar Iuran
                    </a>
                    <a href="{{ route('profilSaya.index') }}" class="btn btn-outline-light w-100 border-opacity-50">
                        Edit Profil
                    </a>
                </div>

            </div>
        </div>
    </div>

    <!-- 2. KARTU STATISTIK RINGKAS -->
    <!-- Total Lunas -->
    <div class="col-md-4 mb-4">
        <div class="stat-card-user d-flex flex-column justify-content-between">
            <div>
                <div class="stat-icon-bg bg-icon-green">
                    <i class="bi bi-check-lg"></i>
                </div>
                <h6 class="text-muted mb-1">Total Iuran Lunas</h6>
                <h3 class="fw-bold text-dark mb-0">{{ $periodeLunas }} <small class="fs-6 text-muted fw-normal">Bulan</small></h3>
            </div>
            <div class="mt-3 pt-3 border-top">
                <small class="text-success fw-bold"><i class="bi bi-graph-up-arrow"></i> Terverifikasi</small>
            </div>
        </div>
    </div>

    <!-- Status Anggota -->
    <div class="col-md-4 mb-4">
        <div class="stat-card-user d-flex flex-column justify-content-between">
            <div>
                <div class="stat-icon-bg bg-icon-purple">
                    <i class="bi bi-person-badge"></i>
                </div>
                <h6 class="text-muted mb-1">Status Keanggotaan</h6>
                <h3 class="fw-bold text-dark mb-0">
                    @if($anggota && $anggota->status == 'aktif')
                        Aktif
                    @else
                        Non-Aktif
                    @endif
                </h3>
            </div>
            <div class="mt-3 pt-3 border-top">
                @if($anggota && $anggota->status == 'aktif')
                    <small class="text-success fw-bold">Anggota Resmi</small>
                @else
                    <small class="text-danger fw-bold">Perlu Perhatian</small>
                @endif
            </div>
        </div>
    </div>

    <!-- Tombol Mobile (Hanya muncul di HP) -->
    <div class="col-md-4 mb-4 d-md-none">
        <div class="stat-card-user d-flex flex-column justify-content-center align-items-center text-center">
            <a href="{{ route('iuran.create') }}" class="btn btn-purple w-100 py-3 mb-2">
                <i class="bi bi-upload me-1"></i> Bayar Iuran Sekarang
            </a>
            <small class="text-muted">Klik untuk upload bukti transfer</small>
        </div>
    </div>

    <!-- Tanggal Bergabung -->
    <div class="col-md-4 mb-4">
        <div class="stat-card-user d-flex flex-column justify-content-between">
            <div>
                <div class="stat-icon-bg bg-icon-orange">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <h6 class="text-muted mb-1">Bergabung Sejak</h6>
                <h4 class="fw-bold text-dark mb-0">
                    {{ $anggota ? \Carbon\Carbon::parse($anggota->tanggal_bergabung)->format('d M Y') : '-' }}
                </h4>
            </div>
            <div class="mt-3 pt-3 border-top">
                <small class="text-muted">Terhitung sejak tanggal registrasi</small>
            </div>
        </div>
    </div>

    <!-- 3. TABEL RIWAYAT TERAKHIR (SUDAH DIPERBAIKI SESUAI MODEL IURAN) -->
    <div class="col-12">
        <div class="card card-custom border-0 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold text-dark mb-0">Riwayat Pembayaran Terakhir</h5>
                <a href="{{ route('iuran.index') }}" class="btn btn-sm btn-outline-secondary">Lihat Semua</a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th class="py-3 ps-3 rounded-start text-uppercase small fw-bold">Tanggal Bayar</th>
                            <th class="py-3 text-uppercase small fw-bold">Periode</th>
                            <th class="py-3 text-uppercase small fw-bold">Jumlah</th>
                            <th class="py-3 text-uppercase small fw-bold">Metode</th>
                            <th class="py-3 rounded-end text-center text-uppercase small fw-bold">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($daftarIuran as $item)
                        <tr>
                            <!-- Tanggal Bayar (Fix: Menggunakan kolom tanggal_bayar) -->
                            <td class="ps-3 text-muted">
                                <i class="bi bi-calendar-event me-1"></i>
                                {{ \Carbon\Carbon::parse($item->tanggal_bayar)->format('d M Y') }}
                            </td>

                            <!-- Periode (Fix: Menggunakan kolom bulan_pembayaran) -->
                            <td class="fw-bold text-dark">{{ $item->bulan_pembayaran }}</td>

                            <!-- Jumlah (Fix: Menggunakan kolom jumlah_iuran) -->
                            <td class="text-primary fw-bold">Rp {{ number_format($item->jumlah_iuran, 0, ',', '.') }}</td>

                            <!-- Metode Pembayaran (Logika Baru: Cek Bukti) -->
                            <td>
                                @if($item->bukti)
                                    <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-2 border border-info">
                                        <i class="bi bi-phone me-1"></i> Transfer
                                    </span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-2 border border-secondary">
                                        <i class="bi bi-cash-stack me-1"></i> Tunai/Manual
                                    </span>
                                @endif
                            </td>

                            <!-- Status -->
                            <td class="text-center">
                                @if($item->status == 'lunas')
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                                        <i class="bi bi-check-circle-fill me-1"></i> Lunas
                                    </span>
                                @else
                                    <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill">
                                        <i class="bi bi-clock-history me-1"></i> Menunggu
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>
                                Belum ada riwayat pembayaran.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
