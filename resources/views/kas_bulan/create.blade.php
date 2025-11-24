@extends('components.layoutAdmin')

@section('title', 'Buat Kas Bulan Baru')
@section('page-title', 'Buat Kas Bulan Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">

        <a href="{{ route('daftarKas.index') }}" class="text-decoration-none text-dark mb-3 d-inline-block">
            <i class="bi bi-arrow-left fs-4"></i> Kembali
        </a>

        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <div class="text-center mb-4">
                <div class="bg-purple bg-opacity-10 text-purple p-3 rounded-circle d-inline-block mb-3" style="color: #484f78; background-color: #eaeaf0;">
                    <i class="bi bi-calendar-plus fs-1"></i>
                </div>
                <h4 class="fw-bold" style="color: #484f78;">Mulai Kas Bulan Ini</h4>
                <p class="text-muted">Sistem akan membuat tagihan otomatis untuk semua anggota aktif.</p>
            </div>

            <form action="{{ route('kasBulan.store') }}" method="POST">
                @csrf

                <!-- Input Bulan (Otomatis Terisi) -->
                <div class="mb-3">
                    <label class="form-label fw-bold text-muted small">Nama Bulan</label>
                    <input type="text" class="form-control form-control-lg"
                           name="bulan"
                           value="{{ \Carbon\Carbon::now()->translatedFormat('F Y') }}"
                           readonly>
                    <div class="form-text text-muted">Otomatis mendeteksi bulan berjalan.</div>
                </div>

                <!-- Input Target Per Anggota -->
                <div class="mb-4">
                    <label class="form-label fw-bold text-muted small">Target Iuran Per Anggota (Rp)</label>
                    <input type="number" class="form-control form-control-lg"
                           name="target_per_anggota"
                           placeholder="Contoh: 20000" required>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg" style="background-color: #484f78; border-color: #484f78;">
                        <i class="bi bi-save me-2"></i> Generate Tagihan
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection
