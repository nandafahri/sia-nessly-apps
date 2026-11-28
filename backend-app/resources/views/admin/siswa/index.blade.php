
@extends('admin.layouts.app')

@section('content')

{{-- SWEETALERT SUCCESS --}}
@if (session('success'))
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: @json(session('success')),
                timer: 1300,
                showConfirmButton: false
            });
        });
    </script>
@endif

<h1 class="h3 mb-4 text-gray-800">Manajemen Data Siswa</h1>

<div class="card shadow-sm mb-4">

    {{-- HEADER --}}
    <div class="card-header card-modern-header d-flex justify-content-between align-items-center flex-wrap">

        <h6 class="m-0 font-weight-bold text-primary">
            Daftar Siswa
        </h6>

        <div class="d-flex align-items-center flex-wrap">

            {{-- SEARCH --}}
            <form action="{{ route('admin.siswa.index') }}"
                  method="GET"
                  class="mr-2 mb-1">

                <div class="input-group input-group-sm">

                    <input
                        type="text"
                        name="search"
                        class="form-control input-search-modern"
                        placeholder="Cari siswa..."
                        value="{{ request('search') }}"
                    >

                    <div class="input-group-append">
                        <button
                            class="btn btn-primary btn-search-modern"
                            type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>

                </div>
            </form>

            {{-- RESET --}}
            <a href="{{ route('admin.siswa.index') }}"
               class="btn btn-secondary btn-sm mr-2 mb-1"
               title="Reset pencarian">
                <i class="fas fa-sync"></i>
            </a>

            {{-- TAMBAH --}}
            <a href="{{ route('admin.siswa.create') }}"
               class="btn btn-primary btn-sm shadow-sm mb-1">
                <i class="fas fa-plus"></i> Tambah Siswa
            </a>

        </div>
    </div>

    {{-- BODY --}}
    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-modern"
                   width="100%"
                   cellspacing="0">

                <thead>
                    <tr>
                        <th class="text-center" style="width: 55px;">No.</th>
                        <th>Nama</th>
                        <th class="text-center">Jenis Kelamin</th>
                        <th>NISN</th>
                        <th>Email</th>
                        <th class="text-center" style="width: 85px;">Foto</th>
                        <th>Kelas</th>
                        <th>Alamat</th>
                        <th>No. Telepon</th>
                        <th class="text-center" style="width: 120px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($siswa as $item)

                    <tr>

                        {{-- NOMOR --}}
                        <td class="text-center align-middle">
                            {{ $loop->iteration + ($siswa->currentPage() - 1) * $siswa->perPage() }}
                        </td>

                        {{-- NAMA --}}
                        <td class="align-middle">
                            {{ $item->nama ?? 'N/A' }}
                        </td>

                        {{-- JENIS KELAMIN --}}
                        <td class="text-center align-middle">
                            {{ $item->jenis_kelamin ?? 'N/A' }}
                        </td>

                        {{-- NISN --}}
                        <td class="align-middle">
                            {{ $item->nisn ?? 'N/A' }}
                        </td>

                        {{-- EMAIL --}}
                        <td class="align-middle">
                            {{ $item->email ?? 'N/A' }}
                        </td>

                        {{-- FOTO SISWA --}}
                        <td class="text-center align-middle">

                            @php
                                $foto = $item->foto_profil
                                    ? asset('storage/' . ltrim($item->foto_profil, '/'))
                                    : asset('admin/img/default_profile.png');
                            @endphp

                            <img
                                src="{{ $foto }}"
                                class="img-student"
                                alt="Foto {{ $item->nama }}"
                                loading="lazy"
                                onerror="this.onerror=null; this.src='{{ asset('admin/img/default_profile.png') }}';"
                            >

                        </td>

                        {{-- KELAS --}}
                        <td class="align-middle">
                            {{ $item->kelas->nama_kelas ?? 'N/A' }}
                        </td>

                        {{-- ALAMAT --}}
                        <td class="align-middle">
                            {{ $item->alamat ?? 'N/A' }}
                        </td>

                        {{-- TELEPON --}}
                        <td class="align-middle">
                            {{ $item->nomor_telepon ?? 'N/A' }}
                        </td>

                        {{-- AKSI --}}
                        <td class="text-center align-middle">

                            {{-- EDIT --}}
                            <a
                                href="{{ route('admin.siswa.edit', $item->id) }}"
                                class="btn btn-warning btn-action mr-1"
                                title="Edit siswa">

                                <i class="fas fa-edit"></i>
                            </a>

                            {{-- DELETE --}}
                            <button
                                type="button"
                                class="btn btn-danger btn-action btn-delete"
                                data-id="{{ $item->id }}"
                                data-name="{{ $item->nama }}"
                                data-action="{{ route('admin.siswa.destroy', $item->id) }}"
                                title="Hapus siswa">

                                <i class="fas fa-trash"></i>
                            </button>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="10"
                            class="text-center text-muted py-4">

                            <i class="fas fa-user-graduate fa-2x mb-2"></i>

                            <div>Belum ada data siswa.</div>

                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="d-flex justify-content-center mt-3">

            {{ $siswa->withQueryString()->links() }}

        </div>

    </div>
</div>

@endsection


{{-- SCRIPT --}}
@push('scripts')

<script>
document.addEventListener("DOMContentLoaded", function () {

    // DELETE SISWA
    document.querySelectorAll(".btn-delete").forEach(btn => {

        btn.addEventListener("click", function () {

            let name = this.dataset.name;
            let action = this.dataset.action;
            let button = this;

            Swal.fire({
                title: "Hapus Siswa?",
                text: "Data siswa '" + name + "' akan dihapus permanen.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#e74a3b",
                cancelButtonColor: "#858796",
                confirmButtonText: "Hapus",
                cancelButtonText: "Batal",
                reverseButtons: true
            }).then((result) => {

                if (result.isConfirmed) {

                    // SPINNER
                    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                    button.disabled = true;

                    // FORM DINAMIS
                    let form = document.createElement("form");

                    form.method = "POST";
                    form.action = action;

                    // CSRF TOKEN
                    let csrf = document.createElement("input");

                    csrf.type = "hidden";
                    csrf.name = "_token";
                    csrf.value = @json(csrf_token());

                    // METHOD DELETE
                    let method = document.createElement("input");

                    method.type = "hidden";
                    method.name = "_method";
                    method.value = "DELETE";

                    form.appendChild(csrf);
                    form.appendChild(method);

                    document.body.appendChild(form);

                    form.submit();

                }

            });

        });

    });

});
</script>

@endpush
