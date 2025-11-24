@extends('components.layoutAdmin')

@section('title', 'Edit Pengeluaran')
@section('page-title', 'Edit Pengeluaran')

@section('content')
<div class="row">
    <div class="col-md-12">

        <a href="{{ route('transaksiPengeluaran.index') }}" class="text-decoration-none text-dark mb-3 d-inline-block">
            <i class="bi bi-arrow-left fs-4"></i>
        </a>

        <div class="card card-custom p-4 bg-white">
            <h4 class="page-title mb-4">Edit Pengeluaran</h4>

            <form action="{{ route('transaksiPengeluaran.update', ['transaksiPengeluaran' => $transaksiPengeluaran->id]) }}"
                  method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Sumber Dana -->
                <div class="mb-3">
                    <label for="anggaran_kegiatan_id" class="form-label">Kegiatan</label>
                    <select class="form-select @error('anggaran_kegiatan_id') is-invalid @enderror" id="anggaran_kegiatan_id" name="anggaran_kegiatan_id">
                        <option value="" disabled>Pilih Kegiatan</option>
                        @foreach($kegiatans as $kegiatan)
                            <option value="{{ $kegiatan->id }}"
                                {{ old('anggaran_kegiatan_id', $transaksiPengeluaran->anggaran_kegiatan_id) == $kegiatan->id ? 'selected' : '' }}>
                                {{ $kegiatan->kegiatan }}
                            </option>
                        @endforeach
                    </select>
                    @error('anggaran_kegiatan_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Deskripsi -->
                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi Pengeluaran</label>
                    <input type="text" class="form-control @error('deskripsi') is-invalid @enderror"
                           id="deskripsi" name="deskripsi"
                           value="{{ old('deskripsi', $transaksiPengeluaran->deskripsi) }}">
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <!-- Tanggal -->
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_transaksi" class="form-label">Tanggal Transaksi</label>
                        <input type="date" class="form-control @error('tanggal_transaksi') is-invalid @enderror"
                               id="tanggal_transaksi" name="tanggal_transaksi"
                               value="{{ old('tanggal_transaksi', $transaksiPengeluaran->tanggal_transaksi) }}">
                        @error('tanggal_transaksi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Jumlah -->
                    <div class="col-md-6 mb-3">
                        <label for="jumlah" class="form-label">Jumlah (Rp)</label>
                        <input type="number" class="form-control @error('jumlah') is-invalid @enderror"
                               id="jumlah" name="jumlah"
                               value="{{ old('jumlah', $transaksiPengeluaran->jumlah) }}">
                        @error('jumlah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Bukti -->
                <div class="mb-4">
                    <label for="bukti" class="form-label">Bukti Pengeluaran</label>

                    @if($transaksiPengeluaran->bukti)
                        <div class="mb-2 p-2 border rounded bg-light d-inline-block">
                            <small class="d-block text-muted mb-1">File saat ini:</small>
                            <!-- Mengarah ke folder bukti_pengeluaran -->
                            <img src="{{ asset('uploads/bukti_pengeluaran/' . $transaksiPengeluaran->bukti) }}"
                                 alt="Bukti Lama" style="height: 80px; border-radius: 4px;">
                        </div>
                    @endif

                    <input class="form-control @error('bukti') is-invalid @enderror" type="file" id="bukti" name="bukti">
                    <div class="form-text text-muted">Biarkan kosong jika tidak ingin mengubah bukti.</div>
                    @error('bukti')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tombol -->
                <div class="d-flex gap-2">
                    <a href="{{ route('transaksiPengeluaran.index') }}" class="btn btn-outline-cancel">Batal</a>
                    <button type="submit" class="btn btn-green">Update</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
