{{-- resources/views/admin/profile/index.blade.php --}}

@extends('admin.layouts.app')

@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Profil Administrator</h1>
        <p class="mb-0 text-muted small">Kelola informasi akun, foto profil, dan keamanan kata sandi administrator.</p>
    </div>
</div>

{{-- ALERT NOTIFIKASI --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
        <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<div class="row">

    {{-- ======================================================= --}}
    {{-- KIRI: Form Update Profil dan Foto                       --}}
    {{-- ======================================================= --}}
    <div class="col-lg-6 mb-4">
        <div class="card shadow mb-4 h-100">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-user-cog mr-1"></i> Informasi Profil
                </h6>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Preview Foto Profil --}}
                    <div class="form-group text-center mb-4">
                        <div id="avatar-wrapper" class="avatar-wrapper d-inline-block position-relative" title="Klik untuk mengganti foto profil">
                            <img id="profile-picture-preview"
                                 src="{{ $admin->foto_profil
                                     ? asset('profile_photos/' . $admin->foto_profil)
                                     : asset('admin/img/undraw_profile.svg') }}"
                                 alt="Foto Profil"
                                 class="profile-img-preview">
                            <span class="avatar-badge bg-primary text-white">
                                <i class="fas fa-camera"></i>
                            </span>
                        </div>
                        <div class="small text-muted mt-2">Klik foto di atas atau pilih file di bawah untuk mengganti foto</div>
                    </div>

                    {{-- Input Upload Foto --}}
                    <div class="form-group">
                        <label for="foto_profil" class="font-weight-semibold text-gray-700 small">Unggah Foto Profil Baru</label>
                        <div class="custom-file">
                            <input type="file"
                                   class="custom-file-input @error('foto_profil') is-invalid @enderror"
                                   id="foto_profil"
                                   name="foto_profil"
                                   accept="image/jpeg,image/png,image/jpg">
                            <label class="custom-file-label" for="foto_profil" id="foto_profil_label">Pilih file foto...</label>
                        </div>
                        <small class="form-text text-muted">Maksimal 2MB. Format yang didukung: JPG, JPEG, PNG.</small>
                        @error('foto_profil')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr class="my-4">

                    {{-- Field Nama --}}
                    <div class="form-group">
                        <label for="name" class="font-weight-semibold text-gray-700 small">
                            Nama Lengkap <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               class="form-control @error('name') is-invalid @enderror"
                               id="name"
                               name="name"
                               value="{{ old('name', $admin->name) }}"
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Field Email --}}
                    <div class="form-group">
                        <label for="email" class="font-weight-semibold text-gray-700 small">
                            Alamat Email <span class="text-danger">*</span>
                        </label>
                        <input type="email"
                               class="form-control @error('email') is-invalid @enderror"
                               id="email"
                               name="email"
                               value="{{ old('email', $admin->email) }}"
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-block mt-4 shadow-sm">
                        <i class="fas fa-save mr-1"></i> Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- ======================================================= --}}
    {{-- KANAN: Form Ubah Kata Sandi                             --}}
    {{-- ======================================================= --}}
    <div class="col-lg-6 mb-4">
        <div class="card shadow mb-4 h-100">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-lock mr-1"></i> Ubah Kata Sandi
                </h6>
            </div>

            <div class="card-body d-flex flex-column justify-content-between">
                <form method="POST" action="{{ route('admin.profile.password') }}" class="h-100 d-flex flex-column">
                    @csrf
                    @method('PUT')

                    <div>
                        <div class="alert alert-light border small text-muted mb-4">
                            <i class="fas fa-shield-alt text-primary mr-1"></i>
                            Gunakan kombinasi minimal 8 karakter dengan huruf dan angka untuk menjaga keamanan akun administrator.
                        </div>

                        {{-- Kata Sandi Saat Ini --}}
                        <div class="form-group">
                            <label for="current_password" class="font-weight-semibold text-gray-700 small">
                                Kata Sandi Saat Ini <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="password"
                                       class="form-control @error('current_password') is-invalid @enderror"
                                       id="current_password"
                                       name="current_password"
                                       required>
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary toggle-password" type="button" data-target="current_password" title="Tampilkan/Sembunyikan">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Kata Sandi Baru --}}
                        <div class="form-group">
                            <label for="password" class="font-weight-semibold text-gray-700 small">
                                Kata Sandi Baru <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       id="password"
                                       name="password"
                                       required>
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary toggle-password" type="button" data-target="password" title="Tampilkan/Sembunyikan">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Konfirmasi Kata Sandi Baru --}}
                        <div class="form-group">
                            <label for="password_confirmation" class="font-weight-semibold text-gray-700 small">
                                Konfirmasi Kata Sandi Baru <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="password"
                                       class="form-control"
                                       id="password_confirmation"
                                       name="password_confirmation"
                                       required>
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary toggle-password" type="button" data-target="password_confirmation" title="Tampilkan/Sembunyikan">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block mt-auto shadow-sm">
                        <i class="fas fa-key mr-1"></i> Ubah Kata Sandi
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>

@endsection

@push('styles')
<style>
    .avatar-wrapper {
        cursor: pointer;
    }

    .profile-img-preview {
        width: 140px;
        height: 140px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid #eaecf4;
        box-shadow: 0 0.15rem 1rem rgba(58, 59, 69, 0.15);
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }

    .avatar-wrapper:hover .profile-img-preview {
        transform: scale(1.03);
        box-shadow: 0 0.35rem 1.25rem rgba(78, 115, 223, 0.25);
    }

    .avatar-badge {
        position: absolute;
        bottom: 4px;
        right: 4px;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 3px solid #ffffff;
        font-size: 0.8rem;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput     = document.getElementById('foto_profil');
    const fileLabel     = document.getElementById('foto_profil_label');
    const previewImg    = document.getElementById('profile-picture-preview');
    const avatarWrapper = document.getElementById('avatar-wrapper');

    // Klik foto profil untuk membuka dialog pilih file
    if (avatarWrapper && fileInput) {
        avatarWrapper.addEventListener('click', function () {
            fileInput.click();
        });
    }

    // Preview gambar & tampilkan nama file saat dipilih
    if (fileInput) {
        fileInput.addEventListener('change', function (evt) {
            const [file] = evt.target.files;
            if (file) {
                previewImg.src = URL.createObjectURL(file);
                if (fileLabel) {
                    fileLabel.textContent = file.name;
                }
            }
        });
    }

    // Toggle tampilkan/sembunyikan kata sandi
    document.querySelectorAll('.toggle-password').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetInput = document.getElementById(this.dataset.target);
            const icon        = this.querySelector('i');

            if (!targetInput) return;

            if (targetInput.type === 'password') {
                targetInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                targetInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });
});
</script>
@endpush