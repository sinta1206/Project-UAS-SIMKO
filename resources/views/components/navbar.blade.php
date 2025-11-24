<div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded shadow-sm">

    {{-- ikon logout --}}
    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
        @csrf
        <button type="submit" class="logout-btn icon-only"
            style="background:none;border:none;cursor:pointer;color:inherit;font-size:1.6rem;">
            <i class="fa-solid fa-right-from-bracket"></i>
        </button>
    </form>

    <!-- BAGIAN KANAN: Profil -->
    <div class="d-flex align-items-center">

        {{-- LOGIKA IF / ELSE --}}
        @if(request()->is('admin*'))

            <!-- TAMPILAN KHUSUS ADMIN -->
            <div class="text-end me-3">
                <small class="d-block text-muted" style="font-size: 0.8rem;">Selamat Datang,</small>
                <span class="fw-bold text-dark">Administrator</span>
            </div>
            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm"
                 style="width: 40px; height: 40px; font-weight: bold; font-size: 1.2rem;">
                A
            </div>

        @else

            <!-- TAMPILAN KHUSUS USER -->
            <div class="text-end me-3">
                <small class="d-block text-muted" style="font-size: 0.8rem;">Halo,</small>
                <span class="fw-bold text-purple">{{ Auth::user()->name ?? 'Anggota' }}</span>
            </div>

            <div class="bg-purple text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm"
                style="width: 40px; height: 40px; font-weight: bold; font-size: 1.2rem;">
                {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
            </div>
        @endif

    </div>
</div>
