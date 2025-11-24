@extends('components.layoutAdmin')

@section('title', 'Kelola Iuran Anggota')
@section('page-title', 'Kelola Iuran Anggota')

@section('content')
<div class="row">
    <div class="col-12">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="{{ route('daftarKas.index') }}" class="text-decoration-none text-muted small mb-2 d-block">
                    <i class="bi bi-arrow-left"></i> Kembali ke Kas
                </a>
                <h4 class="text-purple-title fw-bold mb-0">Kelola Bukti Iuran</h4>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th>Anggota</th>
                            <th>Bulan</th>
                            <th>Tanggal & Jumlah</th>
                            <th>Bukti</th>
                            <th>Status</th>
                            <th class="text-end">Aksi (Ubah Status)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($iuran as $item)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $item->anggota->nama_lengkap ?? 'User Terhapus' }}</div>
                                <div class="small text-muted">{{ $item->anggota->divisi ?? '-' }}</div>
                            </td>
                            <td>{{ $item->bulan_pembayaran }}</td>
                            <td>
                                <div class="small text-muted">{{ \Carbon\Carbon::parse($item->tanggal_bayar)->format('d/m/Y') }}</div>
                                <div class="fw-bold text-dark">Rp {{ number_format($item->jumlah_iuran, 0, ',', '.') }}</div>
                            </td>
                            <td>
                                @if($item->bukti)
                                    <a href="{{ asset('uploads/bukti_bayar/' . $item->bukti) }}" target="_blank" class="btn btn-sm btn-outline-info rounded-pill px-3">
                                        <i class="bi bi-image me-1"></i> Cek Bukti
                                    </a>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td>
                                @if($item->status == 'lunas')
                                    <span class="badge bg-success rounded-pill px-3">Lunas</span>
                                @else
                                    <span class="badge bg-warning text-dark rounded-pill px-3">Belum Lunas</span>
                                @endif
                            </td>
                            <td class="text-end">

                                <!-- Form Cepat Ubah Status -->
                                <form action="{{ route('iuran.update', $item->id) }}" method="POST" class="d-inline-flex gap-2">
                                    @csrf
                                    @method('PUT')

                                    <!-- Data wajib (hidden) agar validasi lolos -->
                                    <input type="hidden" name="bulan_pembayaran" value="{{ $item->bulan_pembayaran }}">
                                    <input type="hidden" name="tanggal_bayar" value="{{ $item->tanggal_bayar }}">
                                    <input type="hidden" name="jumlah_iuran" value="{{ $item->jumlah_iuran }}">

                                    @if($item->status == 'belum lunas')
                                        <button type="submit" name="status" value="lunas" class="btn btn-sm btn-success rounded-pill px-3" onclick="return confirm('Verifikasi iuran ini menjadi LUNAS?')">
                                            <i class="bi bi-check-lg me-1"></i> Set Lunas
                                        </button>
                                    @else
                                        <button type="submit" name="status" value="belum lunas" class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="return confirm('Batalkan status lunas?')">
                                            <i class="bi bi-x-lg me-1"></i> Batal Lunas
                                        </button>
                                    @endif

                                    <!-- Tombol Edit Detail (untuk edit nominal dll) -->
                                    <a href="{{ route('iuran.edit', $item->id) }}" class="btn btn-sm btn-light text-secondary border-0" title="Edit Detail">
                                        <i class="bi bi-pencil-square fs-5"></i>
                                    </a>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Belum ada data iuran masuk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $iuran->links() }}
            </div>
        </div>

    </div>
</div>
@endsection
