@extends('components.layoutAdmin')

@section('title', 'Transaksi Pengeluaran')
@section('page-title', 'Transaksi Pengeluaran')

@section('content')
<div class="row">
    <div class="col-12">

        <h3 class="page-title mt-2">Transaksi Pengeluaran</h3>

        <!-- Tombol Tambah -->
        <div class="mb-4">
            <a href="{{ route('transaksiPengeluaran.create') }}" class="btn btn-purple">
                <i class="bi bi-plus-lg me-1"></i> Tambah Pengeluaran
            </a>
        </div>

        <!-- Card Tabel -->
        <div class="card card-custom bg-white p-4">

            <!-- Search Bar -->
            <div class="mb-3">
                <form action="{{ route('transaksiPengeluaran.index') }}" method="GET">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 rounded-start-3">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0 rounded-end-3"
                               placeholder="Cari deskripsi..." value="{{ request('search') }}">
                    </div>
                </form>
            </div>

            <!-- Tabel -->
            <div class="table-responsive">
                <table class="table table-hover table-custom w-100">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th>Kegiatan</th>
                            <th>Deskripsi</th>
                            <th>Tanggal</th>
                            <th>Jumlah</th>
                            <th>Bukti</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksiPengeluaran as $index => $item)
                        <tr>
                            <td>{{ $transaksiPengeluaran->firstItem() + $index }}</td>
                            <td class="fw-medium text-dark">
                                {{ $item->kegiatan ? $item->kegiatan->kegiatan : '-' }}
                            </td>
                            <td>{{ Str::limit($item->deskripsi, 30) }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d/m/Y') }}</td>

                            <!-- Nominal Merah (Expense) -->
                            <td class="text-expense">
                                - Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                            </td>

                            <td>
                                @if($item->bukti)
                                    <button type="button" class="btn btn-blue btn-sm" data-bs-toggle="modal" data-bs-target="#modalBukti{{ $item->id }}">
                                        <i class="bi bi-eye"></i> Lihat
                                    </button>

                                    <!-- Modal Bukti -->
                                    <div class="modal fade" id="modalBukti{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Bukti Pengeluaran</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body text-center bg-light">
                                                    <img src="{{ asset('uploads/bukti_pengeluaran/' . $item->bukti) }}"
                                                         alt="Bukti" class="img-fluid rounded">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-muted small fst-italic">Tidak ada bukti</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <!-- Edit -->
                                    <a href="{{ route('transaksiPengeluaran.edit', ['transaksiPengeluaran' => $item->id]) }}" class="text-secondary" title="Edit">
                                        <i class="bi bi-pencil-square fs-5"></i>
                                    </a>

                                    <!-- Hapus -->
                                    <form action="{{ route('transaksiPengeluaran.destroy', ['transaksiPengeluaran' => $item->id]) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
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
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada data pengeluaran.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-end mt-3">
                {{ $transaksiPengeluaran->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
