<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Portal Nessly — Dashboard Siswa</title>

    <link href="{{ asset('admin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
    <link href="{{ asset('admin/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <style>
        /* Penyesuaian ukuran profil & dropdown di topbar */
        .topbar .nav-item .nav-link .user-name-label {
            font-size: 0.95rem;
        }

        .topbar .nav-item .nav-link .img-profile {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border: 2px solid #eaecf4;
        }

        .topbar .user-dropdown-menu {
            min-width: 215px;
            border-radius: 0.75rem;
            padding: 0.5rem 0;
        }

        .topbar .user-dropdown-menu .dropdown-item-text {
            font-size: 0.9rem;
            padding: 0.5rem 1.15rem;
        }

        .topbar .user-dropdown-menu .dropdown-item {
            font-size: 0.92rem;
            padding: 0.55rem 1.15rem;
            font-weight: 600;
        }
    </style>

    @stack('styles')
</head>

<body id="page-top">
    @php
        $authSiswa = Auth::guard('siswa_web')->user();
        $fotoUrl = !empty($authSiswa->foto_profil)
            ? asset('storage/' . $authSiswa->foto_profil)
            : asset('admin/img/logo_sma.png');
    @endphp

    <div id="wrapper">

        {{-- SIDEBAR SISWA --}}
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            {{-- Brand Sidebar (Logo & Teks disamakan dengan Sidebar Admin/Guru) --}}
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('siswa.dashboard') }}">
                <div class="sidebar-brand-icon">
                    <img src="{{ asset('admin/img/logo_sma.png') }}" alt="Logo SMA" style="width: 40px; height: 40px; object-fit: contain;">
                </div>
                <div class="sidebar-brand-text mx-3">Portal Siswa</div>
            </a>

            <hr class="sidebar-divider my-0">

            {{-- Menu Dashboard --}}
            <li class="nav-item {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('siswa.dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <hr class="sidebar-divider">

            <div class="sidebar-heading">Menu Akademik</div>

            {{-- Menu Kelas --}}
            <li class="nav-item {{ request()->routeIs('siswa.kelas') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('siswa.kelas') }}">
                    <i class="fas fa-fw fa-school"></i>
                    <span>Kelas</span>
                </a>
            </li>

            {{-- Menu Mata Pelajaran & Guru --}}
            <li class="nav-item {{ request()->routeIs('siswa.mapel') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('siswa.mapel') }}">
                    <i class="fas fa-fw fa-chalkboard-teacher"></i>
                    <span>Mata Pelajaran & Guru</span>
                </a>
            </li>

            {{-- Menu Nilai Saya --}}
            <li class="nav-item {{ request()->routeIs('siswa.nilai') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('siswa.nilai') }}">
                    <i class="fas fa-fw fa-award"></i>
                    <span>Nilai Saya</span>
                </a>
            </li>

            {{-- Menu Jadwal Saya --}}
            <li class="nav-item {{ request()->routeIs('siswa.jadwal') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('siswa.jadwal') }}">
                    <i class="fas fa-fw fa-calendar-alt"></i>
                    <span>Jadwal Saya</span>
                </a>
            </li>

            {{-- Menu Absensi Saya --}}
            <li class="nav-item {{ request()->routeIs('siswa.absensi') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('siswa.absensi') }}">
                    <i class="fas fa-fw fa-clipboard-check"></i>
                    <span>Absensi Saya</span>
                </a>
            </li>

            <hr class="sidebar-divider d-none d-md-block">

            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
        </ul>

        {{-- CONTENT WRAPPER --}}
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">

                {{-- TOPBAR --}}
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow-sm">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <div class="d-none d-sm-inline-block mr-auto ml-md-3 my-2 my-md-0">
                        <span class="badge badge-primary px-3 py-2" style="border-radius: 999px; font-size: 0.8rem;">
                            <i class="fas fa-graduation-cap mr-1"></i> SMA Negeri 1 Sliyeg
                        </span>
                    </div>

                    <ul class="navbar-nav ml-auto">
                        <div class="topbar-divider d-none d-sm-block"></div>

                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-800 font-weight-bold user-name-label">
                                    {{ $authSiswa->nama ?? $authSiswa->nisn }}
                                </span>
                                <img class="img-profile rounded-circle" src="{{ $fotoUrl }}" alt="Foto Profil">
                            </a>

                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in user-dropdown-menu" aria-labelledby="userDropdown">
                                <div class="dropdown-item-text text-muted">
                                    NISN: <strong class="text-gray-800">{{ $authSiswa->nisn }}</strong>
                                </div>
                                <div class="dropdown-divider my-1"></div>
                                <form method="POST" action="{{ route('siswa.logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="fas fa-sign-out-alt fa-fw mr-2 text-danger"></i>
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </li>
                    </ul>
                </nav>

                {{-- MAIN CONTENT --}}
                <div class="container-fluid">
                    @yield('content')
                </div>

            </div>

            {{-- FOOTER --}}
            <footer class="sticky-footer bg-white mt-4">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Portal Nessly &bull; &copy; 2026 SMA Negeri 1 Sliyeg</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="{{ asset('admin/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('admin/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('admin/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('admin/js/sb-admin-2.min.js') }}"></script>

    @stack('scripts')
</body>
</html>