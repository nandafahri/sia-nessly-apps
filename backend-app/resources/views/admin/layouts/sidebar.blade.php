<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    {{-- Brand Sidebar (Logo & Nama Portal) --}}
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('admin.dashboard') }}">
        <div class="sidebar-brand-icon">
            <img src="{{ asset('admin/img/logo_nessly.png') }}" alt="Logo" style="width: 36px; height: 36px; object-fit: contain;">
        </div>
        <div class="sidebar-brand-text mx-2">Portal <sup>Admin/Guru</sup></div>
    </a>

    <hr class="sidebar-divider my-0">

    {{-- Dashboard --}}
    <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">
        Manajemen Data
    </div>

    {{-- 1. SISWA --}}
    <li class="nav-item {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.siswa.index') }}">
            <i class="fas fa-fw fa-user-graduate"></i>
            <span>Siswa</span>
        </a>
    </li>

    {{-- 2. KELAS --}}
    <li class="nav-item {{ request()->routeIs('admin.kelas.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.kelas.index') }}">
            <i class="fas fa-fw fa-door-open"></i>
            <span>Kelas</span>
        </a>
    </li>

    {{-- 3. GURU --}}
    <li class="nav-item {{ request()->routeIs('admin.guru.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.guru.index') }}">
            <i class="fas fa-fw fa-chalkboard-teacher"></i>
            <span>Guru</span>
        </a>
    </li>

    {{-- 4. MATA PELAJARAN --}}
    <li class="nav-item {{ request()->routeIs('admin.mapel.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.mapel.index') }}">
            <i class="fas fa-fw fa-book"></i>
            <span>Mata Pelajaran</span>
        </a>
    </li>

    @php
        $isNilaiActive = request()->routeIs('admin.nilai.*') || request()->routeIs('admin.nilai-akhir.*');
    @endphp

    {{-- 5. NILAI (SUB MENU) --}}
    <li class="nav-item {{ $isNilaiActive ? 'active' : '' }}">
        <a class="nav-link collapsed no-caret"
           href="#"
           data-toggle="collapse"
           data-target="#collapseNilai"
           aria-expanded="{{ $isNilaiActive ? 'true' : 'false' }}"
           aria-controls="collapseNilai">
            <i class="fas fa-fw fa-chart-bar"></i>
            <span>Nilai</span>
        </a>

        <div id="collapseNilai"
             class="collapse {{ $isNilaiActive ? 'show' : '' }}"
             data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Manajemen Nilai</h6>

                <a class="collapse-item {{ request()->routeIs('admin.nilai.index') ? 'active' : '' }}"
                   href="{{ route('admin.nilai.index') }}">
                    <i class="fas fa-book mr-2"></i> Nilai
                </a>

                <a class="collapse-item {{ request()->routeIs('admin.nilai-akhir.index') ? 'active' : '' }}"
                   href="{{ route('admin.nilai-akhir.index') }}">
                    <i class="fas fa-chart-line mr-2"></i> Nilai Akhir
                </a>
            </div>
        </div>
    </li>

    {{-- 6. JADWAL --}}
    <li class="nav-item {{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.jadwal.index') }}">
            <i class="fas fa-fw fa-calendar-alt"></i>
            <span>Jadwal</span>
        </a>
    </li>

    {{-- 7. NOTIFIKASI --}}
    <li class="nav-item {{ request()->routeIs('admin.notifikasi.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.notifikasi.index') }}">
            <i class="fas fa-fw fa-bell"></i>
            <span>Notifikasi</span>
        </a>
    </li>

    {{-- 8. PESAN HARIAN --}}
    <li class="nav-item {{ request()->routeIs('admin.pesan.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.pesan.index') }}">
            <i class="fas fa-fw fa-comment-dots"></i>
            <span>Pesan Harian</span>
        </a>
    </li>

    {{-- 9. ABSENSI --}}
    <li class="nav-item {{ request()->routeIs('admin.absensi.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.absensi.index') }}">
            <i class="fas fa-fw fa-calendar-check"></i>
            <span>Absensi</span>
        </a>
    </li>

    {{-- 10. QR CODE --}}
    <li class="nav-item {{ request()->routeIs('admin.qr.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.qr.panel') }}">
            <i class="fas fa-fw fa-qrcode"></i>
            <span>QR Code</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>

<style>
    /* Hilangkan caret / panah dropdown sidebar */
    .sidebar .nav-link::after,
    .sidebar .nav-link.collapsed::after {
        display: none !important;
    }
</style>