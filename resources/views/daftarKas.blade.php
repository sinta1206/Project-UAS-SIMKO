@extends('components.layoutAdmin')

@section('title', 'Daftar Kas')
@section('page-title', 'Daftar Kas')

@section('content')

<style>
    .btn-btn-primary-px-4-rounded-3 {
        background-color: #35457e;
        color: white;
        border: none;
        border-radius: 12px;
        padding: 10px 20px;
        font-weight: bold;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .btn-btn-primary-rounded-pill-px-4-mt-2 {
        background-color: #35457e;
        color: white;
        border: none;
        border-radius: 50px;
        padding: 10px 20px;
        font-weight: bold;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        margin-top: 0.5rem;
    }

    .nav-link-belum-lunas {
        background-color: #35457e;
        color: white;
        border-radius: 50px;
        padding: 8px 20px;
        font-weight: 600;
    }

    .nav-link-belum-lunas:hover {
        background-color: #5263a0;
        color: white;
    }
</style>

<div class="row">
    <div class="col-12">

        <!-- HEADER & TOMBOL -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="text-purple-title fw-bold mb-1">Kas Bulan {{ $namaBulanIni }}</h4>
                <p class="text-muted mb-0 small">Laporan pembayaran kas anggota periode ini.</p>
            </div>

            <div class="d-flex gap-2">
                <!-- Tombol Atur Rekening Pembayaran -->
                <a href="{{ route('rekening.index') }}"
                    class="btn btn-purple fw-bold px-4 rounded-3 shadow-sm">
                    <i class="bi bi-gear me-2"></i> Atur Rekening
                </a>

                <!-- Tombol Buat Bulan Baru (Jika belum ada bulan ini) -->
                @if(!$kasBulan)
                    <a href="{{ route('kasBulan.create') }}" class="btn-btn-primary-px-4-rounded-3">
                        <i class="bi bi-plus-circle me-2"></i> Buat Bulan Ini
                    </a>
                @endif

                <!-- Tombol Ke Halaman Verifikasi Iuran -->
                <a href="{{ route('admin.iuran.index') }}" class="btn btn-warning fw-bold px-4 rounded-3 shadow-sm">
                    <i class="bi bi-ui-checks me-2"></i> Verifikasi Bukti Transfer
                </a>
            </div>
        </div>

        <!-- KARTU STATISTIK (Sesuai Desain) -->
        <div class="row g-3 mb-4">

            <!-- 1. Total Kas Bulan Ini (UNGU) -->
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 h-100 text-white" style="background: #474f8e;">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-white bg-opacity-25 p-3 rounded-circle">
                                <i class="bi bi-wallet2 fs-3"></i>
                            </div>
                            <div>
                                <p class="mb-0 opacity-75 small">Kas Bulan Ini</p>
                                <h5 class="fw-bold mb-0">Rp {{ number_format($totalKasBulanIni, 0, ',', '.') }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Total Saldo Keseluruhan (HIJAU) -->
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 h-100 text-white bg-success">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-white bg-opacity-25 p-3 rounded-circle">
                                <i class="bi bi-safe fs-3"></i>
                            </div>
                            <div>
                                <p class="mb-0 opacity-75 small">Total Saldo Kas</p>
                                <h5 class="fw-bold mb-0">Rp {{ number_format($totalKeseluruhan, 0, ',', '.') }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Belum Bayar (PUTIH - TEXT MERAH) -->
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 h-100 bg-white position-relative overflow-hidden">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-danger bg-opacity-10 p-3 rounded-circle">
                                <i class="bi bi-person-x fs-3 text-danger"></i>
                            </div>
                            <div>
                                <p class="text-muted mb-0 small">Belum Bayar</p>
                                <h5 class="fw-bold mb-0 text-danger">{{ $jumlahBelum }} Anggota</h5>
                            </div>
                        </div>
                        <!-- Aksen warna di pinggir -->
                        <div class="position-absolute top-0 start-0 h-100 bg-danger" style="width: 4px;"></div>
                    </div>
                </div>
            </div>

            <!-- 4. Sudah Bayar (PUTIH - TEXT HIJAU) -->
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 h-100 bg-white position-relative overflow-hidden">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                                <i class="bi bi-person-check fs-3 text-success"></i>
                            </div>
                            <div>
                                <p class="text-muted mb-0 small">Sudah Lunas</p>
                                <h5 class="fw-bold mb-0 text-success">{{ $jumlahSudah }} Anggota</h5>
                            </div>
                        </div>
                        <!-- Aksen warna di pinggir -->
                        <div class="position-absolute top-0 start-0 h-100 bg-success" style="width: 4px;"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TABEL DATA -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">

            <!-- Tabs Navigasi -->
            <ul class="nav nav-pills mb-4 gap-2" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link-belum-lunas" id="pills-belum-tab" data-bs-toggle="pill" data-bs-target="#pills-belum" type="button">
                        <i class="bi bi-exclamation-circle me-2"></i> Belum Lunas
                        <span class="badge bg-danger ms-2">{{ $jumlahBelum }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-4 border" id="pills-sudah-tab" data-bs-toggle="pill" data-bs-target="#pills-sudah" type="button">
                        <i class="bi bi-check-circle me-2"></i> Sudah Lunas
                        <span class="badge bg-success ms-2">{{ $jumlahSudah }}</span>
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="pills-tabContent">

                <!-- TAB 1: BELUM LUNAS -->
                <div class="tab-pane fade show active" id="pills-belum">
                    @if($kasBulan)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="py-3 ps-3 rounded-start-3">Nama Anggota</th>
                                        <th class="py-3">Divisi</th>
                                        <th class="py-3">Tagihan</th>
                                        <th class="py-3">Status</th>
                                        <th class="py-3 pe-3 rounded-end-3 text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($belumBayar as $item)
                                    <tr>
                                        <td class="ps-3 fw-bold text-purple-title">{{ $item->anggota->nama_lengkap }}</td>
                                        <td class="text-muted small">{{ $item->anggota->divisi }}</td>
                                        <td class="text-danger fw-bold">Rp {{ number_format($kasBulan->target_per_anggota, 0, ',', '.') }}</td>
                                        <td>
                                            <span class="badge bg-danger bg-opacity-10 text-danger px-3 rounded-pill">Belum Bayar</span>
                                        </td>
                                        <td class="text-end pe-3">
                                            <!-- Tombol Bayar Manual (Modal Trigger) -->
                                            <button type="button" class="btn btn-sm btn-outline-purple rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalBayar{{ $item->id }}">
                                                <i class="bi bi-cash-coin me-1"></i> Bayar Manual
                                            </button>

                                            <!-- MODAL BAYAR MANUAL -->
                                            <div class="modal fade" id="modalBayar{{ $item->id }}" tabindex="-1">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content border-0 shadow rounded-4">
                                                        <div class="modal-header border-0">
                                                            <h5 class="modal-title fw-bold">Bayar Kas Manual</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <form action="{{ route('pembayaran.konfirmasi', $item->id) }}" method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                            <div class="modal-body text-start">
                                                                <div class="alert alert-light border mb-3">
                                                                    <small class="d-block text-muted">Nama Anggota</small>
                                                                    <strong>{{ $item->anggota->nama_lengkap }}</strong>
                                                                </div>
                                                                <label class="form-label small fw-bold text-muted">Nominal Pembayaran (Rp)</label>
                                                                <input type="number" name="jumlah_bayar" class="form-control form-control-lg" value="{{ $kasBulan->target_per_anggota }}" required>
                                                            </div>
                                                            <div class="modal-footer border-0">
                                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                                                <button type="submit" class="btn btn-purple">Simpan Pembayaran</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="5" class="text-center py-5 text-muted">Tidak ada data.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-calendar-x fs-1 text-muted opacity-50"></i>
                            <p class="mt-3 text-muted">Data kas bulan <strong>{{ $namaBulanIni }}</strong> belum dibuat.</p>
                            <a href="{{ route('kasBulan.create') }}" class="btn-btn-primary-rounded-pill-px-4-mt-2">Buat Sekarang</a>
                        </div>
                    @endif
                </div>

                <!-- TAB 2: SUDAH LUNAS -->
                <div class="tab-pane fade" id="pills-sudah">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th class="py-3 ps-3 rounded-start-3">Nama Anggota</th>
                                    <th class="py-3">Tanggal Bayar</th>
                                    <th class="py-3">Nominal</th>
                                    <th class="py-3">Metode</th>
                                    <th class="py-3">Status</th>
                                    <th class="py-3 pe-3 rounded-end-3 text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sudahBayar as $item)
                                <tr>
                                    <td class="ps-3 fw-bold text-dark">{{ $item->anggota->nama_lengkap }}</td>
                                    <td class="text-muted small">
                                        <i class="bi bi-calendar-event me-1"></i>
                                        {{ \Carbon\Carbon::parse($item->tanggal_bayar)->format('d M Y') }}
                                    </td>
                                    <td class="fw-bold text-success">Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}</td>
                                    <td>
                                        @if($item->bukti_transfer)
                                            <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-2">Transfer</span>
                                        @else
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-2">Tunai/Manual</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-success bg-opacity-10 text-success px-3 rounded-pill">
                                            <i class="bi bi-check-circle-fill me-1"></i> Lunas
                                        </span>
                                    </td>

                                    <!-- TOMBOL BATALKAN -->
                                    <td class="pe-3 text-end">
                                        <form action="{{ route('pembayaran.konfirmasi', $item->id) }}" method="POST" onsubmit="return confirm('Batalkan status lunas anggota ini? Saldo & data iuran akan dihapus.');">
                                            @csrf
                                            @method('PUT')
                                            <!-- Input Action Batal -->
                                            <input type="hidden" name="action" value="batal">

                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                                <i class="bi bi-x-circle me-1"></i> Batal
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="6" class="text-center py-5 text-muted">Belum ada pembayaran masuk bulan ini.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection
