@extends('components.layoutAdmin')

@section('title', 'Data Anggota')
@section('page-title', 'Data Anggota')

@section('content')
<div class="row">
    <div class="col-12">

        <h3 class="page-title mt-2">Data Anggota</h3>

        <div class="card card-custom bg-white p-4">

            <div class="mb-3">
                <form action="{{ route('dataAnggota.index') }}" method="GET">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 rounded-start-3">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0 rounded-end-3"
                               placeholder="Masukkan keyword pencarian" value="{{ request('search') }}">
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-custom w-100">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>Alamat</th>
                            <th>No Telepon</th>
                            <th>Divisi</th>
                            <th>Tanggal Bergabung</th>
                            <th>Status</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dataAnggota as $anggota)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-medium">{{ $anggota->nama_lengkap }}</td>
                            <td>{{ $anggota->email }}</td>
                            <td>{{ $anggota->alamat }}</td>
                            <td>{{ $anggota->no_telepon }}</td>
                            <td>{{ $anggota->divisi }}</td>
                            <td>{{ \Carbon\Carbon::parse($anggota->tanggal_bergabung)->format('d/m/Y') }}</td>
                            <td>
                                @if($anggota->status == 'aktif')
                                    <span class="badge-active">Aktif</span>
                                @else
                                    <span class="badge-inactive">Non-Aktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <a href="{{ route('dataAnggota.edit', $anggota->id) }}" class="btn btn-sm btn-outline-secondary border-0" title="Edit">
                                        <i class="bi bi-pencil-square fs-5"></i>
                                    </a>

                                    <form action="{{ route('dataAnggota.destroy', $anggota->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data {{ $anggota->nama_lengkap }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger border-0" title="Hapus">
                                            <i class="bi bi-trash fs-5"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">Data tidak ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            </div>
        <div class="mt-3">
            {{ $dataAnggota->links() }}
        </div>

    </div>
</div>
@endsection
