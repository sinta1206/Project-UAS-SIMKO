@extends('components.layoutAdmin')

@section('title', 'Tambah Rekening')
@section('page-title', 'Tambah Rekening')

@section('content')
<div class="row">
    <div class="col-md-12">

        <a href="{{ route('rekening.index') }}" class="text-decoration-none text-dark mb-3 d-inline-block">
            <i class="bi bi-arrow-left fs-4"></i>
        </a>

        <div class="card card-custom p-4 bg-white">
            <h4 class="page-title mb-4">Tambah Rekening</h4>

            <form action="{{ route('rekening.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="nama_bank" class="form-label">Nama Bank</label>
                    <input type="text" class="form-control @error('nama_bank') is-invalid @enderror"
                           id="nama_bank" name="nama_bank"
                           value="{{ old('nama_bank') }}"
                           placeholder="Contoh: BRI, BCA, Mandiri" required>
                    @error('nama_bank')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="nomor_rekening" class="form-label">Nomor Rekening</label>
                    <input type="number" class="form-control @error('nomor_rekening') is-invalid @enderror"
                           id="nomor_rekening" name="nomor_rekening"
                           value="{{ old('nomor_rekening') }}"
                           placeholder="Masukkan nomor rekening tanpa spasi" required>
                    @error('nomor_rekening')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="atas_nama" class="form-label">Atas Nama</label>
                    <input type="text" class="form-control @error('atas_nama') is-invalid @enderror"
                           id="atas_nama" name="atas_nama"
                           value="{{ old('atas_nama') }}"
                           placeholder="Nama pemilik rekening" required>
                    @error('atas_nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('rekening.index') }}" class="btn btn-outline-cancel">Batal</a>
                    <button type="submit" class="btn btn-green">Simpan</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
