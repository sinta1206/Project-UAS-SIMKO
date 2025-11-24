@extends('components.layoutAdmin')

@section('title', 'Edit Profil')
@section('page-title', 'Edit Profil')

@section('content')
<div class="row">
    <div class="col-12">

        <!-- Header Halaman -->
        <div class="mb-4">
            <h4 class="text-purple-title">Edit Profil</h4>
        </div>

        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">

            <form action="{{ route('profilSaya.update') }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Nama Lengkap (Bisa Diedit) -->
                <div class="mb-3">
                    <label class="form-label small text-muted">Nama Lengkap</label>
                    <input type="text" class="form-control form-control-editable @error('nama_lengkap') is-invalid @enderror"
                           name="nama_lengkap" value="{{ old('nama_lengkap', $profil->nama_lengkap) }}">
                    @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- No Telepon (Bisa Diedit) -->
                <div class="mb-3">
                    <label class="form-label small text-muted">No Telepon</label>
                    <input type="text" class="form-control form-control-editable @error('no_telepon') is-invalid @enderror"
                           name="no_telepon" value="{{ old('no_telepon', $profil->no_telepon) }}">
                    @error('no_telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Email (Readonly) -->
                <div class="mb-3">
                    <label class="form-label small text-muted">Email</label>
                    <!-- Menggunakan class .form-control-readonly -->
                    <input type="text" class="form-control form-control-readonly" value="{{ $profil->email }}" readonly disabled>
                </div>

                <!-- Divisi (Readonly) -->
                <div class="mb-3">
                    <label class="form-label small text-muted">Divisi</label>
                    <input type="text" class="form-control form-control-readonly" value="{{ $profil->divisi }}" readonly disabled>
                </div>

                <!-- Tanggal Bergabung (Readonly) -->
                <div class="mb-3">
                    <label class="form-label small text-muted">Tanggal Bergabung</label>
                    <input type="text" class="form-control form-control-readonly" value="{{ \Carbon\Carbon::parse($profil->tanggal_bergabung)->format('d/m/Y') }}" readonly disabled>
                </div>

                 <!-- Status (Readonly) -->
                 <div class="mb-4">
                    <label class="form-label small text-muted">Status</label>
                    <select class="form-select form-control-readonly" disabled>
                        <option selected>{{ ucfirst($profil->status) }}</option>
                    </select>
                </div>

                <!-- Tombol Action -->
                <div class="d-flex gap-3 mt-4">
                    <a href="{{ route('profilSaya.index') }}" class="btn btn-outline-secondary px-4 rounded-3 btn-cancel-profile">Batal</a>

                    <!-- Tombol Update menggunakan class .btn-update-profile -->
                    <button type="submit" class="btn btn-update-profile px-4 rounded-3">
                        Update
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
