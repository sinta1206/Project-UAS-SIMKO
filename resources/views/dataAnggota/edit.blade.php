@extends('components.layoutAdmin')

@section('title', 'Edit Anggota')
@section('page-title', 'Edit Anggota')

@section('content')
<div class="row">
    <div class="col-md-12">

        <!-- Tombol Kembali -->
        <a href="{{ route('dataAnggota.index') }}" class="text-decoration-none text-dark mb-3 d-inline-block">
            <i class="bi bi-arrow-left fs-4"></i>
        </a>

        <!-- Card Form -->
        <div class="card card-custom p-4 bg-white">
            <h4 class="page-title mb-4">Edit Anggota</h4>

            <form action="{{ route('dataAnggota.update', $dataAnggota->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Nama Lengkap -->
                <div class="mb-3">
                    <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control @error('nama_lengkap') is-invalid @enderror"
                           id="nama_lengkap" name="nama_lengkap"
                           value="{{ old('nama_lengkap', $dataAnggota->nama_lengkap) }}">
                    @error('nama_lengkap')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email (Baru) -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                           id="email" name="email"
                           value="{{ old('email', $dataAnggota->email) }}">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Alamat (Baru) -->
                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat</label>
                    <input type="text" class="form-control @error('alamat') is-invalid @enderror"
                           id="alamat" name="alamat"
                           value="{{ old('alamat', $dataAnggota->alamat) }}">
                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- No Telepon -->
                <div class="mb-3">
                    <label for="no_telepon" class="form-label">No Telepon</label>
                    <input type="text" class="form-control @error('no_telepon') is-invalid @enderror"
                           id="no_telepon" name="no_telepon"
                           value="{{ old('no_telepon', $dataAnggota->no_telepon) }}">
                    @error('no_telepon')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Divisi -->
                <div class="mb-3">
                    <label for="divisi" class="form-label">Divisi</label>
                    <input type="text" class="form-control @error('divisi') is-invalid @enderror"
                           id="divisi" name="divisi"
                           value="{{ old('divisi', $dataAnggota->divisi) }}">
                    @error('divisi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tanggal Bergabung -->
                <div class="mb-3">
                    <label for="tanggal_bergabung" class="form-label">Tanggal Bergabung</label>
                    <input type="date" class="form-control @error('tanggal_bergabung') is-invalid @enderror"
                           id="tanggal_bergabung" name="tanggal_bergabung"
                           value="{{ old('tanggal_bergabung', $dataAnggota->tanggal_bergabung) }}">
                    @error('tanggal_bergabung')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Status -->
                <div class="mb-4">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                        <option value="aktif" {{ old('status', $dataAnggota->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="non-aktif" {{ old('status', $dataAnggota->status) == 'non-aktif' ? 'selected' : '' }}>Non-Aktif</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tombol Action -->
                <div class="d-flex gap-2">
                    <a href="{{ route('dataAnggota.index') }}" class="btn btn-outline-cancel">Batal</a>
                    <button type="submit" class="btn btn-green">Update</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
