@extends('components.layoutAdmin')

@section('title', 'Daftar Rekening')
@section('page-title', 'Daftar Rekening')

@section('content')
<div class="row">
    <div class="col-12">

        <a href="{{ route('daftarKas.index') }}" class="text-decoration-none text-dark mb-3 d-inline-block">
            <i class="bi bi-arrow-left fs-4"></i>
        </a>

        <h3 class="page-title mt-2">Daftar Rekening</h3>

        <div class="mb-4">
            <a href="{{ route('rekening.create') }}" class="btn btn-purple">
                <i class="bi bi-plus-lg me-1"></i> Tambah Rekening
            </a>
        </div>

        <div class="card card-custom bg-white p-4">

            <div class="table-responsive">
                <table class="table table-hover table-custom w-100">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Bank</th>
                            <th>Nomor Rekening</th>
                            <th>Atas Nama</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rekening as $r)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-medium">{{ $r->nama_bank }}</td>
                            <td class="font-monospace">{{ $r->nomor_rekening }}</td> <td>{{ $r->atas_nama }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">

                                    <a href="{{ route('rekening.edit', $r->id) }}"
                                       class="btn btn-sm btn-outline-secondary border-0"
                                       title="Edit">
                                        <i class="bi bi-pencil-square fs-5"></i>
                                    </a>

                                    <form action="{{ route('rekening.destroy', $r->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Yakin hapus rekening ini?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger border-0">
                                            <i class="bi bi-trash fs-5"></i>
                                        </button>
                                    </form>


                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                Belum ada data rekening.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            </div>
        </div>
</div>

<style>
    /* Card Custom */
    .card-custom {
        border: none;
        border-radius: 12px;
        box-shadow: 0 2px 15px rgba(0,0,0,0.03);
    }

    /* Tombol Ungu */
    .btn-purple {
        background-color: #484f78;
        color: white;
        border-radius: 6px;
        padding: 8px 20px;
        border: 1px solid #484f78;
        transition: 0.3s;
        text-decoration: none;
        display: inline-block;
    }
    .btn-purple:hover {
        background-color: #363b5b;
        color: white;
    }

    /* Styling Tabel */
    .table-custom {
        border-collapse: separate;
        border-spacing: 0;
    }
    .table-custom thead th {
        background-color: #e9ecef;
        color: #495057;
        border-bottom: none;
        font-weight: 600;
        padding: 12px;
        font-size: 0.9rem;
    }
    .table-custom tbody td {
        vertical-align: middle;
        padding: 12px;
        border-bottom: 1px solid #f0f0f0;
        color: #333;
    }
    .table-custom tbody tr:hover {
        background-color: #fcfcfc;
    }
</style>
@endsection
