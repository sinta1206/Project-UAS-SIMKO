@extends('components.layoutAdmin')

@section('title', 'Edit Iuran')
@section('page-title', 'Edit Iuran')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">

        <a href="{{ route('iuran.index') }}" class="text-decoration-none text-dark mb-3 d-inline-block">
            <i class="bi bi-arrow-left fs-4"></i> Kembali
        </a>

        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <h4 class="fw-bold text-purple-title mb-4">Edit Data Iuran</h4>

            <form action="{{ route('iuran.update', $iuran->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Bulan Pembayaran -->
                <div class="mb-3">
                    <label class="form-label small text-muted fw-bold">Bulan Pembayaran</label>
                    <input type="text" class="form-control form-control-lg @error('bulan_pembayaran') is-invalid @enderror"
                           name="bulan_pembayaran" value="{{ old('bulan_pembayaran', $iuran->bulan_pembayaran) }}">
                    @error('bulan_pembayaran') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <!-- Tanggal Bayar -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label small text-muted fw-bold">Tanggal Bayar</label>
                        <input type="date" class="form-control form-control-lg @error('tanggal_bayar') is-invalid @enderror"
                               name="tanggal_bayar" value="{{ old('tanggal_bayar', \Carbon\Carbon::parse($iuran->tanggal_bayar)->format('Y-m-d')) }}">
                        @error('tanggal_bayar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <!-- Jumlah Iuran -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label small text-muted fw-bold">Jumlah Iuran (Rp)</label>
                        <input type="number" class="form-control form-control-lg @error('jumlah_iuran') is-invalid @enderror"
                               name="jumlah_iuran" value="{{ old('jumlah_iuran', $iuran->jumlah_iuran) }}">
                        @error('jumlah_iuran') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <!-- Bukti Transfer -->
                <div class="mb-3">
                    <label class="form-label small text-muted fw-bold">Bukti Transfer (Upload Baru jika ingin mengganti)</label>
                    <input type="file" class="form-control form-control-lg @error('bukti') is-invalid @enderror"
                           name="bukti" accept="image/*">
                    @error('bukti') <div class="invalid-feedback">{{ $message }}</div> @enderror

                    @if($iuran->bukti)
                        <div class="mt-2 p-2 border rounded bg-light d-inline-block">
                            <small class="d-block text-muted mb-1">Bukti saat ini:</small>
                            <img src="{{ asset('uploads/bukti_bayar/' . $iuran->bukti) }}" alt="Bukti Lama" style="height: 80px; width: auto;">
                        </div>
                    @endif
                </div>

                <!-- ditampilkan dengan disabled agar user tidak asal ubah jadi lunas, tapi kirim value lewat hidden input -->
                <div class="mb-4">
                    <label class="form-label small text-muted fw-bold">Status Pembayaran</label>
                    <select class="form-select form-control-lg bg-light" disabled>
                        <option value="belum lunas" {{ $iuran->status == 'belum lunas' ? 'selected' : '' }}>Belum Lunas</option>
                        <option value="lunas" {{ $iuran->status == 'lunas' ? 'selected' : '' }}>Lunas</option>
                    </select>
                    
                    <!-- Input Hidden agar validasi required status di controller tetap lolos -->
                    <input type="hidden" name="status" value="{{ $iuran->status }}">
                    @error('status') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <!-- Tombol Action -->
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('iuran.index') }}" class="btn btn-light btn-lg px-4">Batal</a>
                    <button type="submit" class="btn btn-purple btn-lg px-4">Simpan Perubahan</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
