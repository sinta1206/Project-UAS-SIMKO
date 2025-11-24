@extends('components.layoutAdmin')

@section('title', 'Anggaran Kegiatan')
@section('page-title', 'Anggaran Kegiatan')

@section('content')
<div class="row">
    <div class="col-12">

        <!-- Judul Halaman -->
        <h3 class="page-title mt-2">Anggaran Kegiatan</h3>

        <!-- Tombol Tambah -->
        <div class="mb-4">
            <a href="{{ route('anggaranKegiatan.create') }}" class="btn btn-purple">
                <i class="bi bi-plus-lg me-1"></i> Tambah Anggaran
            </a>
        </div>

        <!-- Card Tabel -->
        <div class="card card-custom bg-white p-4">

            <!-- Search Bar  -->
            <div class="mb-3">
                <form action="{{ route('anggaranKegiatan.index') }}" method="GET">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 rounded-start-3">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0 rounded-end-3"
                               placeholder="Cari kegiatan..." value="{{ request('search') }}">
                    </div>
                </form>
            </div>

            <!-- Tabel -->
            <div class="table-responsive">
                <table class="table table-hover table-custom w-100">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th>Nama Kegiatan</th>
                            <th>Tanggal Terlaksana</th>
                            <th>Jumlah Anggaran</th>
                            <th>Status</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($anggaranKegiatan as $index => $item)
                        <tr>
                            <td>{{ $anggaranKegiatan->firstItem() + $index }}</td>
                            <td class="fw-medium">{{ $item->kegiatan }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_terlaksana)->format('d/m/Y') }}</td>
                            <!-- Format Rupiah -->
                            <td>Rp {{ number_format($item->anggaran, 0, ',', '.') }}</td>
                            <td>
                                @if($item->status == 'terlaksana')
                                    <span class="badge-active">Terlaksana</span>
                                @else
                                    <span class="badge-inactive">Belum Terlaksana</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <!-- Tombol Edit -->
                                    <a href="{{ route('anggaranKegiatan.edit', ['anggaranKegiatan' => $item->id]) }}" class="text-secondary" title="Edit">
                                        <i class="bi bi-pencil-square fs-5"></i>
                                    </a>

                                    <!-- Tombol Hapus -->
                                    <form action="{{ route('anggaranKegiatan.destroy', ['anggaranKegiatan' => $item->id]) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus anggaran ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn p-0 text-danger border-0" title="Hapus">
                                            <i class="bi bi-trash fs-5"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada data anggaran.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-end mt-3">
                {{ $anggaranKegiatan->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
