@extends('components.layoutAdmin')

@section('title', 'Iuran Saya')
@section('page-title', 'Iuran Saya')

@section('content')



<div class="row">

    <!-- INFORMASI PROFIL & REKENING (BARU) -->
   <div class="col-12 mb-4">
    <div class="row g-4">

        <div class="col-md-7">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white p-4 d-flex flex-column justify-content-center">
                <div class="d-flex align-items-center gap-4">

                    <div class="d-flex align-items-center justify-content-center bg-purple text-white rounded-circle flex-shrink-0"
                         style="width: 60px; height: 60px; font-size: 1.5rem; background-color: #484f78;">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>

                    <div class="flex-grow-1">
                        <h5 class="fw-bold mb-3">{{ $anggota->nama_lengkap ?? Auth::user()->name }}</h5>

                        <div class="d-flex flex-wrap gap-3 text-muted small">
                            <span><i class="bi bi-building me-1"></i> {{ $anggota->divisi ?? '-' }}</span>
                            <span><i class="bi bi-calendar-event me-1"></i> {{ $anggota ? \Carbon\Carbon::parse($anggota->tanggal_bergabung)->format('d M Y') : '-' }}</span>
                        </div>
                    </div>

                    <div class="text-end">
                        @if($anggota && $anggota->status == 'aktif')
                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                                <i class="bi bi-check-circle-fill me-1"></i> Aktif
                            </span>
                        @else
                            <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill">
                                <i class="bi bi-x-circle-fill me-1"></i> Non-Aktif
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4 h-100 text-white p-4 d-flex flex-column justify-content-center"
                 style="background: linear-gradient(135deg, #484f78 0%, #2c304d 100%);">

                @php
                    $rek = $rekening ?? null;
                @endphp

                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="mb-1 opacity-75 small text-uppercase fw-bold">Rekening Pembayaran</p>

                        <h4 class="fw-bold mb-0" style="letter-spacing: 1px;">
                            {{ $rek?->nomor_rekening ?? 'Belum diatur' }}
                        </h4>

                        <p class="mb-0 small mt-1">
                            A.n. {{ $rek?->atas_nama ?? '-' }}
                        </p>
                    </div>

                    <div class="bg-white bg-opacity-25 p-2 rounded">
                        <i class="bi bi-credit-card-2-front fs-3"></i>
                    </div>
                </div>

                <div class="mt-3 pt-3 border-top border-white border-opacity-25 d-flex justify-content-between align-items-center">
                    <span class="badge bg-white text-purple fw-bold badge-bank-besar">
                        {{ strtoupper($rek?->nama_bank ?? 'BELUM ADA') }}
                    </span>

                    @if($rek)
                    <button class="btn btn-sm btn-link text-white text-decoration-none p-0" onclick="copyRekening()">
                        <i class="bi bi-clipboard me-1"></i> Salin
                    </button>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>

    <!-- TABEL RIWAYAT (YANG SUDAH ADA) -->
    <div class="col-12">

        <!-- Header & Tombol Tambah -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="text-purple-title fw-bold mb-0">Riwayat Iuran</h4>
            <a href="{{ route('iuran.create') }}" class="btn btn-purple px-4 rounded-3">
                <i class="bi bi-plus-lg me-2"></i> Bayar Iuran Baru
            </a>
        </div>

        <!-- Card Tabel -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-secondary small text-uppercase fw-bold ps-3 rounded-start">#</th>
                            <th class="text-secondary small text-uppercase fw-bold">Bulan</th>
                            <th class="text-secondary small text-uppercase fw-bold">Tanggal</th>
                            <th class="text-secondary small text-uppercase fw-bold">Jumlah</th>
                            <th class="text-secondary small text-uppercase fw-bold">Bukti</th>
                            <th class="text-secondary small text-uppercase fw-bold">Status</th>
                            <th class="text-secondary small text-uppercase fw-bold text-end rounded-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($iuran as $key => $item)
                        <tr>
                            <td class="ps-3 fw-bold text-muted">{{ $iuran->firstItem() + $key }}</td>

                            <td class="fw-bold text-dark">{{ $item->bulan_pembayaran }}</td>

                            <td class="text-muted small">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ \Carbon\Carbon::parse($item->tanggal_bayar)->format('d M Y') }}
                            </td>

                            <td class="fw-bold text-primary">Rp {{ number_format($item->jumlah_iuran, 0, ',', '.') }}</td>

                            <td>
                                @if($item->bukti)
                                    <a href="{{ asset('uploads/bukti_bayar/' . $item->bukti) }}" target="_blank" class="btn btn-sm btn-outline-info rounded-pill px-3">
                                        <i class="bi bi-eye me-1"></i> Lihat
                                    </a>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 border border-secondary">Manual</span>
                                @endif
                            </td>

                            <td>
                                @if($item->status == 'lunas')
                                    <span class="badge bg-success rounded-pill px-3">
                                        <i class="bi bi-check-circle-fill me-1"></i> Lunas
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark rounded-pill px-3">
                                        <i class="bi bi-hourglass-split me-1"></i> Menunggu
                                    </span>
                                @endif
                            </td>

                            <td class="text-end pe-3">
                                <div class="d-flex justify-content-end gap-2">
                                    @if($item->status != 'lunas')
                                        <a href="{{ route('iuran.edit', $item->id) }}" class="btn btn-sm btn-outline-secondary border-0" title="Edit">
                                            <i class="bi bi-pencil-square fs-5"></i>
                                        </a>
                                        <form action="{{ route('iuran.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data iuran ini?');" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger border-0" title="Hapus">
                                                <i class="bi bi-trash fs-5"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted small fst-italic">Verified</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <div class="d-flex flex-column align-items-center justify-content-center">
                                    <i class="bi bi-inbox fs-1 opacity-25 mb-2"></i>
                                    <p class="mb-0">Belum ada riwayat pembayaran.</p>
                                </div>
                            </td>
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

<!-- Script Copy Rekening -->
<script>
    function copyRekening() {
        // Fungsi copy ke clipboard sederhana
        var rekening = "{{ $rek?->nomor_rekening }}";
        navigator.clipboard.writeText(rekening).then(function() {
            alert("Nomor rekening " + rekening + " berhasil disalin!");
        }, function(err) {
            console.error('Gagal menyalin: ', err);
        });
    }
</script>
@endsection
