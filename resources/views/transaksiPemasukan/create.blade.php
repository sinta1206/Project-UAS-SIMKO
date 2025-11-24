@extends('components.layoutAdmin')

@section('title', 'Tambah Pemasukan')
@section('page-title', 'Tambah Pemasukan')

@section('content')
<div class="row">
    <div class="col-md-12">

        <a href="{{ route('transaksiPemasukan.index') }}" class="text-decoration-none text-dark mb-3 d-inline-block">
            <i class="bi bi-arrow-left fs-4"></i>
        </a>

        <div class="card card-custom p-4 bg-white">
            <h4 class="page-title mb-4">Tambah Pemasukan</h4>

            <form action="{{ route('transaksiPemasukan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Sumber Dana (Dropdown dari Anggaran Kegiatan) -->
                <div class="mb-3">
                    <label for="anggaran_kegiatan_id" class="form-label">Kegiatan</label>
                    <select class="form-select @error('anggaran_kegiatan_id') is-invalid @enderror" id="anggaran_kegiatan_id" name="anggaran_kegiatan_id">
                        <option value="" disabled selected>Pilih Kegiatan</option>
                        @foreach($kegiatans as $kegiatan)
                            <option value="{{ $kegiatan->id }}" {{ old('anggaran_kegiatan_id') == $kegiatan->id ? 'selected' : '' }}>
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
                    <label for="deskripsi" class="form-label">Deskripsi Pemasukan</label>
                    <input type="text" class="form-control @error('deskripsi') is-invalid @enderror"
                           id="deskripsi" name="deskripsi" value="{{ old('deskripsi') }}"
                           placeholder="Contoh: Sisa dana konsumsi rapat">
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <!-- Tanggal Transaksi -->
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_transaksi" class="form-label">Tanggal Transaksi</label>
                        <input type="date" class="form-control @error('tanggal_transaksi') is-invalid @enderror"
                               id="tanggal_transaksi" name="tanggal_transaksi" value="{{ old('tanggal_transaksi') }}">
                        @error('tanggal_transaksi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Jumlah -->
                    <div class="col-md-6 mb-3">
                        <label for="jumlah" class="form-label">Jumlah (Rp)</label>
                        <input type="number" class="form-control @error('jumlah') is-invalid @enderror"
                               id="jumlah" name="jumlah" value="{{ old('jumlah') }}"
                               placeholder="Contoh: 150000">
                        @error('jumlah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Upload Bukti -->
                <div class="mb-4">
                    <label for="bukti" class="form-label">Bukti Pemasukan (Foto/Struk)</label>
                    <input class="form-control @error('bukti') is-invalid @enderror" type="file" id="bukti" name="bukti">
                    <div class="form-text text-muted">Format: jpg, jpeg, png. Maksimal 2MB.</div>
                    @error('bukti')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tombol Action -->
                <div class="d-flex gap-2">
                    <a href="{{ route('transaksiPemasukan.index') }}" class="btn btn-outline-cancel">Batal</a>
                    <button type="submit" class="btn btn-green">Simpan</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
