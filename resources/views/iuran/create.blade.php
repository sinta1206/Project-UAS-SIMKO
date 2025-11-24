@extends('components.layoutAdmin')

@section('title', 'Tambah Iuran')
@section('page-title', 'Tambah Iuran')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">

        <!-- Tombol Kembali -->
        <a href="{{ route('iuran.index') }}" class="text-decoration-none text-dark mb-3 d-inline-block">
            <i class="bi bi-arrow-left fs-4"></i> Kembali
        </a>

        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <h4 class="fw-bold text-purple-title mb-4">Tambah Pembayaran Iuran</h4>

            <form action="{{ route('iuran.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Bulan Pembayaran -->
                <div class="mb-3">
                    <label class="form-label small text-muted fw-bold">Bulan Pembayaran</label>
                    <input type="text" class="form-control form-control-lg @error('bulan_pembayaran') is-invalid @enderror"
                           name="bulan_pembayaran" value="{{ old('bulan_pembayaran') }}"
                           placeholder="Contoh: Januari 2024">
                    @error('bulan_pembayaran') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <!-- Tanggal Bayar -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label small text-muted fw-bold">Tanggal Bayar</label>
                        <input type="date" class="form-control form-control-lg @error('tanggal_bayar') is-invalid @enderror"
                               name="tanggal_bayar" value="{{ old('tanggal_bayar', date('Y-m-d')) }}">
                        @error('tanggal_bayar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <!-- Jumlah Iuran -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label small text-muted fw-bold">Jumlah Iuran (Rp)</label>
                        <input type="number" class="form-control form-control-lg @error('jumlah_iuran') is-invalid @enderror"
                               name="jumlah_iuran" value="{{ old('jumlah_iuran') }}" placeholder="0">
                        @error('jumlah_iuran') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <!-- Bukti Transfer -->
                <div class="mb-4">
                    <label class="form-label small text-muted fw-bold">Bukti Transfer (Gambar)</label>
                    <input type="file" class="form-control form-control-lg @error('bukti') is-invalid @enderror"
                           name="bukti" accept="image/*">
                    <div class="form-text text-muted">Format: JPG, PNG, JPEG. Maksimal 2MB.</div>
                    @error('bukti') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Tombol Action -->
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('iuran.index') }}" class="btn btn-light btn-lg px-4">Batal</a>
                    <button type="submit" class="btn btn-purple btn-lg px-4">Kirim Pembayaran</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
