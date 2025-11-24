@extends('components.layoutAdmin')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@section('content')
<div class="row">
    <div class="col-12">

        <!-- KARTU HEADER (Avatar & Statistik) -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <div class="d-flex flex-column align-items-center text-center">
                    
                    <!-- Avatar menggunakan class .avatar-profile -->
                    <div class="avatar-profile mb-3">
                        {{ substr($profil->nama_lengkap, 0, 2) }}
                    </div>

                    <!-- Nama & Email -->
                    <h4 class="fw-bold mb-1">{{ $profil->nama_lengkap }}</h4>
                    <p class="text-muted mb-4">{{ $profil->email }}</p>

                    <!-- 3 Kotak Statistik menggunakan class .stat-container & .stat-box -->
                    <div class="stat-container">
                        <div class="stat-box">
                            <div class="stat-label">Divisi</div>
                            <div class="stat-value">{{ $profil->divisi }}</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-label">Bergabung</div>
                            <div class="stat-value">{{ \Carbon\Carbon::parse($profil->tanggal_bergabung)->format('d/m/Y') }}</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-label">Masa Aktif</div>
                            <div class="stat-value">{{ date('Y') }}-{{ date('Y', strtotime('+1 year')) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- KARTU INFORMASI PRIBADI -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">

                <!-- Header dengan Tombol Edit -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Informasi Pribadi</h5>
                    <a href="{{ route('profilSaya.edit') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                        <i class="bi bi-pencil-square me-1"></i> Edit Profil
                    </a>
                </div>

                <!-- Form Tampilan (Readonly) -->
                <div class="row g-3">
                    <!-- Nama -->
                    <div class="col-md-6">
                        <label class="form-label text-muted small">Nama Lengkap</label>
                        <input type="text" class="form-control form-control-readonly" value="{{ $profil->nama_lengkap }}" readonly>
                    </div>

                    <!-- Divisi -->
                    <div class="col-md-6">
                        <label class="form-label text-muted small">Divisi</label>
                        <input type="text" class="form-control form-control-readonly" value="{{ $profil->divisi }}" readonly>
                    </div>

                    <!-- No Telepon -->
                    <div class="col-md-6">
                        <label class="form-label text-muted small">No. Telepon</label>
                        <input type="text" class="form-control form-control-readonly" value="{{ $profil->no_telepon }}" readonly>
                    </div>

                    <!-- Tanggal Bergabung -->
                    <div class="col-md-6">
                        <label class="form-label text-muted small">Tanggal Bergabung</label>
                        <input type="text" class="form-control form-control-readonly" value="{{ \Carbon\Carbon::parse($profil->tanggal_bergabung)->format('d/m/Y') }}" readonly>
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <label class="form-label text-muted small">Email</label>
                        <input type="text" class="form-control form-control-readonly" value="{{ $profil->email }}" readonly>
                    </div>

                    <!-- Status -->
                    <div class="col-md-6">
                        <label class="form-label text-muted small">Status</label>
                        <input type="text" class="form-control form-control-readonly" value="{{ ucfirst($profil->status) }}" readonly>
                    </div>
                </div>

            </div>
        </div>

        <!-- KARTU BAWAH (Akun & Keamanan) -->
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3">Informasi Akun</h6>
                        <div class="d-flex justify-content-between align-items-center border rounded-3 p-3 mb-3">
                            <span>Masa Keanggotaan</span>
                            <span class="text-muted">12 Bulan (365 Hari)</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border rounded-3 p-3">
                            <span>Status Akun</span>
                            <span class="badge bg-success rounded-pill px-3">Aktif</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3">Keamanan</h6>
                        <div class="d-grid gap-2">
                            <button class="btn btn-light text-start border d-flex align-items-center">
                                <i class="bi bi-shield-lock me-2"></i> Verifikasi Password
                            </button>
                            <button class="btn btn-light text-start border d-flex align-items-center">
                                <i class="bi bi-envelope me-2"></i> Verifikasi Email
                            </button>
                            <button class="btn btn-light text-start border d-flex align-items-center">
                                <i class="bi bi-telephone me-2"></i> Verifikasi No.Telepon
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
