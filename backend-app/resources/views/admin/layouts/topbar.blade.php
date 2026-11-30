<nav class="navbar navbar-expand navbar-light bg-white topbar topbar-modern mb-4 static-top shadow-sm">

    {{-- Sidebar Toggle (Mobile) --}}
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    {{-- Badge Identitas Sekolah (Sama dengan Topbar Siswa) --}}
    <div class="d-none d-sm-inline-block mr-auto ml-md-3 my-2 my-md-0">
        <span class="badge badge-primary px-3 py-2" style="border-radius: 999px; font-size: 0.8rem;">
            <i class="fas fa-graduation-cap mr-1"></i> SMA Negeri 1 Sliyeg
        </span>
    </div>

    <ul class="navbar-nav ml-auto align-items-center">

        <div class="topbar-divider d-none d-sm-block"></div>

        {{-- User Dropdown --}}
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button"
               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">

                <span class="mr-2 d-none d-lg-inline text-gray-800 font-weight-bold user-name-label">
                    {{ Auth::guard('admin')->user()->name }}
                </span>

                <img class="img-profile rounded-circle"
                     src="{{ Auth::guard('admin')->user()->foto_profil
                        ? asset('profile_photos/' . Auth::guard('admin')->user()->foto_profil)
                        : asset('admin/img/undraw_profile.svg') }}"
                     alt="Foto Profil">
            </a>

            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in user-dropdown-menu"
                 aria-labelledby="userDropdown">

                <a class="dropdown-item text-gray-800" href="{{ route('admin.profile.show') }}">
                    <i class="fas fa-user fa-fw mr-2 text-primary"></i>
                    Profil
                </a>

                <div class="dropdown-divider my-1"></div>

                {{-- Tampilan Logout Sama dengan Web Siswa --}}
                <a class="dropdown-item text-danger" href="#" data-toggle="modal" data-target="#logoutModal">
                    <i class="fas fa-sign-out-alt fa-fw mr-2 text-danger"></i>
                    Keluar
                </a>
            </div>
        </li>

    </ul>

</nav>

<style>
    /* Tinggi & Shadow Topbar disamakan dengan Web Siswa (4.375rem / 70px) */
    .topbar-modern {
        background-color: #ffffff;
        border-bottom: 1px solid #e3e6f0;
        height: 4.375rem;
    }

    /* Ukuran & Ketebalan Nama Admin */
    .topbar-modern .nav-item .nav-link .user-name-label {
        font-size: 0.95rem;
    }

    /* Ukuran Foto Profil (40px x 40px) */
    .topbar-modern .nav-item .nav-link .img-profile {
        width: 40px;
        height: 40px;
        object-fit: cover;
        border: 2px solid #eaecf4;
    }

    /* Ukuran & Radius Dropdown Akun */
    .topbar-modern .user-dropdown-menu {
        min-width: 215px;
        border-radius: 0.75rem;
        padding: 0.5rem 0;
        border: 1px solid #e5e7eb;
    }

    /* Ukuran Item di Dalam Dropdown */
    .topbar-modern .user-dropdown-menu .dropdown-item {
        font-size: 0.92rem;
        padding: 0.55rem 1.15rem;
        font-weight: 600;
        transition: background-color 0.2s ease;
    }

    .topbar-modern .user-dropdown-menu .dropdown-item:hover {
        background-color: #f8f9fc;
    }

    .topbar-modern .user-dropdown-menu .dropdown-item.text-danger:hover {
        background-color: rgba(231, 74, 59, 0.08);
    }
</style>