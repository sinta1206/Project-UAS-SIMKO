@extends('components.layoutAdmin')

@section('title', 'Tambah Anggaran')
@section('page-title', 'Tambah Anggaran')

@section('content')
<div class="row">
    <div class="col-md-12">

        {{-- Tombol Kembali --}}
        <a href="{{ route('anggaranKegiatan.index') }}" class="text-decoration-none text-dark mb-3 d-inline-block">
            <i class="bi bi-arrow-left fs-4"></i>
        </a>

        <!-- Card Form -->
        <div class="card card-custom p-4 bg-white">
            <h4 class="page-title mb-4">Tambah Anggaran</h4>

            <form action="{{ route('anggaranKegiatan.store') }}" method="POST">
                @csrf

                <!-- Nama Kegiatan -->
                <div class="mb-3">
                    <label for="kegiatan" class="form-label">Nama Kegiatan</label>
                    <input type="text" class="form-control @error('kegiatan') is-invalid @enderror"
                           id="kegiatan" name="kegiatan" value="{{ old('kegiatan') }}"
                           placeholder="Contoh: Rapat Bulanan">
                    @error('kegiatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tanggal Terlaksana -->
                <div class="mb-3">
                    <label for="tanggal_terlaksana" class="form-label">Tanggal Terlaksana</label>
                    <input type="date" class="form-control @error('tanggal_terlaksana') is-invalid @enderror"
                           id="tanggal_terlaksana" name="tanggal_terlaksana" value="{{ old('tanggal_terlaksana') }}">
                    @error('tanggal_terlaksana')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Jumlah Anggaran -->
                <div class="mb-3">
                    <label for="anggaran" class="form-label">Jumlah Anggaran (Rp)</label>
                    <input type="number" class="form-control @error('anggaran') is-invalid @enderror"
                           id="anggaran" name="anggaran" value="{{ old('anggaran') }}"
                           placeholder="Contoh: 500000">
                    @error('anggaran')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Status -->
                <div class="mb-4">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                        <option value="" disabled selected>Pilih Status</option>
                        <option value="terlaksana" {{ old('status') == 'terlaksana' ? 'selected' : '' }}>Terlaksana</option>
                        <option value="belum terlaksana" {{ old('status') == 'belum terlaksana' ? 'selected' : '' }}>Belum Terlaksana</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tombol Action -->
                <div class="d-flex gap-2">
                    <a href="{{ route('anggaranKegiatan.index') }}" class="btn btn-outline-cancel">Batal</a>
                    <button type="submit" class="btn btn-green">Simpan</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
