<div class="sidebar">

    <!-- 1. JUDUL SIDEBAR (Brand) -->
    <div class="brand">
        @if(request()->is('admin*'))
            SIMKO
        @else
            SIMKO
        @endif
    </div>

    <div class="mt-3">

        {{-- LOGIKA PEMISAH MENU --}}
        @if(request()->is('admin*'))

            <!-- MENU KHUSUS ADMIN -->
            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-house"></i> Dashboard
            </a>

            <a href="{{ route('dataAnggota.index') }}"
               class="{{ request()->routeIs('dataAnggota.*') ? 'active' : '' }}">
                <i class="fa-solid fa-users"></i> Data Anggota
            </a>

            <a href="{{ route('transaksiPemasukan.index') }}"
               class="{{ request()->routeIs('transaksiPemasukan.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-down-circle"></i> Pemasukan
            </a>

            <a href="{{ route('transaksiPengeluaran.index') }}"
               class="{{ request()->routeIs('transaksiPengeluaran.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-up-circle"></i> Pengeluaran
            </a>

            <a href="{{ route('anggaranKegiatan.index') }}"
               class="{{ request()->routeIs('anggaranKegiatan.*') ? 'active' : '' }}">
                <i class="fa-solid fa-file-invoice-dollar"></i> Anggaran Kegiatan
            </a>

            <a href="{{ route('daftarKas.index') }}"
               class="{{ request()->routeIs('daftarKas.*') ? 'active' : '' }}">
                <i class="fas fa-money-check-alt"></i> Daftar Kas
            </a>

        @else

            <!-- MENU KHUSUS USER BIASA -->
            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-house"></i> Dashboard
            </a>

            <a href="{{ route('profilSaya.index') }}"
               class="{{ request()->routeIs('profilSaya.*') ? 'active' : '' }}">
                <i class="fa-solid fa-user"></i> Profil Saya
            </a>

            <a href="{{ route('iuran.index') }}"
               class="{{ request()->routeIs('iuran.*') ? 'active' : '' }}">
                <i class="fa-solid fa-wallet"></i> Iuran Saya
            </a>

        @endif

    </div>
</div>
