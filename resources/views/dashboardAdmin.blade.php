@extends('components.layoutAdmin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Overview')

@section('content')

<style>
    /* ===== Background halaman ===== */
    body {
        background: #eef1ff;
        font-family: 'Poppins', sans-serif;
    }

    /* ===== Judul Halaman ===== */
    .page-title {
        font-size: 30px;
        font-weight: 700;
        color: #3b437d;
        margin-bottom: 25px;
    }

    .section-title {
        font-size: 22px;
        font-weight: 650;
        color: #3b437d;
        margin-top: 35px;
        margin-bottom: 18px;
    }

    /* ===== Penyusunan area kartu ===== */
    .dashboard-cards {
        display: flex;
        gap: 22px;
        margin-bottom: 30px;
    }

    .card-box {
        flex: 1;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: white;
        padding: 22px 26px;
        border-radius: 14px;
        border: 1px solid #d9dff7;
        box-shadow: 0 3px 8px rgba(50, 60, 130, 0.08);
        transition: .2s ease;
    }

    /* Hover animasi lembut */
    .card-box:hover {
        transform: translateY(-2px);
    }

    /* ===== Isi Kartu ===== */
    .card-text {
        display: flex;
        flex-direction: column;
    }

    .card-title {
        font-size: 15px;
        font-weight: 500;
        color: #444;
    }

    .card-value {
        font-size: 22px;
        font-weight: 700;
        margin-top: 4px;
    }

    /* Ikon card */
    .card-icon-wrapper {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }

    /* ===== Warna tiap card sesuai referensi ===== */
    .saldo-card {
        background: #eaf1ff;
        border: 2px solid #8bb0ff;
    }
    .saldo-card .card-value { color: #296fff; }
    .saldo-card .card-icon-wrapper {
        background: #296fff;
        color: white;
    }

    .pemasukan-card {
        background: #e8ffe8;
        border: 2px solid #7cd98a;
    }
    .pemasukan-card .card-value { color: #1fa63c; }
    .pemasukan-card .card-icon-wrapper {
        background: #1fa63c;
        color: white;
    }

    .pengeluaran-card {
        background: #ffe8e8;
        border: 2px solid #ef9696;
    }
    .pengeluaran-card .card-value { color: #e73636; }
    .pengeluaran-card .card-icon-wrapper {
        background: #e73636;
        color: white;
    }

    .anggaran-card {
        background: #fff7db;
        border: 2px solid #ffd479;
    }
    .anggaran-card .card-value { color: #d79b10; }
    .anggaran-card .card-icon-wrapper {
        background: #d79b10;
        color: white;
    }
</style>

    <h3 class="page-title mt-2">Dashboard</h3>

    <!-- 1. BARIS KARTU STATISTIK -->
    <div class="dashboard-cards">

        {{-- 1. Saldo --}}
        <div class="card-box saldo-card">
            <div class="card-text">
                <span class="card-title">Saldo</span>
                <p class="card-value">Rp {{ number_format($saldo, 0, ',', '.') }}</p>
            </div>
            <div class="card-icon-wrapper">
                {{-- Ikon Uang --}}
                <i class="fa-solid fa-wallet"></i>
            </div>
        </div>

        {{-- 2. Pemasukan --}}
        <div class="card-box pemasukan-card">
            <div class="card-text">
                <span class="card-title">Pemasukan</span>
                <p class="card-value">Rp {{ number_format($pemasukan, 0, ',', '.') }}</p>
            </div>
            <div class="card-icon-wrapper">
                {{-- Ikon Panah Atas Hijau --}}
                <i class="fa-solid fa-arrow-up"></i>
            </div>
        </div>

        {{-- 3. Pengeluaran --}}
        <div class="card-box pengeluaran-card">
            <div class="card-text">
                <span class="card-title">Pengeluaran</span>
                <p class="card-value">Rp {{ number_format($pengeluaran, 0, ',', '.') }}</p>
            </div>
            <div class="card-icon-wrapper">
                {{-- Ikon Panah Atas Merah --}}
                <i class="fa-solid fa-arrow-up"></i>
            </div>
        </div>

        {{-- 4. Anggaran --}}
        <div class="card-box anggaran-card">
            <div class="card-text">
                <span class="card-title">Anggaran</span>
                <p class="card-value">{{ number_format($anggaran, 0, ',', '.') }}</p>
            </div>
            <div class="card-icon-wrapper">
                {{-- Ikon Bendera --}}
                <i class="fa-solid fa-flag"></i>
            </div>
    </div>

    </div>

    <!-- 2. TABEL TRANSAKSI TERBARU -->
    <div class="card card-custom bg-white p-4">

        <h5 class="fw-bold text-secondary mb-4">Riwayat Transaksi Terbaru</h5>

        <div class="table-responsive">
            <table class="table table-hover table-custom w-100 align-middle">
                <thead>
                    <tr>
                        <th class="ps-4" width="15%">Tanggal</th>
                        <th>Deskripsi</th>
                        <th>Kategori</th>
                        <th>Tipe</th>
                        <th class="text-end pe-4">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksi as $item)
                    <tr>
                        <td class="ps-4 fw-medium text-muted">
                            {{ \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d/m/Y') }}
                        </td>

                        <td class="fw-bold text-dark">
                            {{ $item->deskripsi }}
                        </td>

                        <td>
                            <span class="badge bg-light text-dark border">
                                {{ $item->kegiatan->kegiatan ?? 'Umum' }}
                            </span>
                        </td>

                        <td>
                            @if($item->jenis_transaksi == 'Pemasukan')
                                <span class="badge-custom badge-masuk">Pemasukan</span>
                            @else
                                <span class="badge-custom badge-keluar">Pengeluaran</span>
                            @endif
                        </td>

                        <td class="text-end pe-4 fw-bold {{ $item->jenis_transaksi == 'Pemasukan' ? 'text-success' : 'text-danger' }}">
                            Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            Belum ada data transaksi terbaru.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
