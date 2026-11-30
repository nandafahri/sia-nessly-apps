@extends('admin.layouts.app')

@section('content')

<style>
    /* Kolom aksi */
    .action-column {
        width: 120px;
        min-width: 120px;
        text-align: center;
        vertical-align: middle !important;
        white-space: nowrap;
    }

    /* Wrapper tombol aksi */
    .action-buttons {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        flex-wrap: nowrap;
    }

    /* Ukuran tombol edit dan delete */
    .action-buttons .btn-action {
        width: 36px;
        height: 36px;
        min-width: 36px;
        padding: 0;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        border-radius: 6px;
        font-size: 14px;
        line-height: 1;
        transition: all 0.2s ease-in-out;
    }

    .action-buttons .btn-action i {
        margin: 0;
    }

    /* Efek hover */
    .action-buttons .btn-edit:hover {
        background-color: #dda20a;
        border-color: #dda20a;
        transform: translateY(-2px);
    }

    .action-buttons .btn-delete:hover {
        background-color: #c82333;
        border-color: #bd2130;
        transform: translateY(-2px);
    }

    /* Posisi isi tabel */
    .table-jadwal th,
    .table-jadwal td {
        vertical-align: middle !important;
    }

    .table-jadwal th:last-child {
        text-align: center;
    }

    /* Responsif */
    @media (max-width: 576px) {
        .action-column {
            width: 100px;
            min-width: 100px;
        }

        .action-buttons {
            gap: 5px;
        }

        .action-buttons .btn-action {
            width: 32px;
            height: 32px;
            min-width: 32px;
        }
    }
</style>

<h1 class="h3 mb-4 text-gray-800">Manajemen Jadwal Pelajaran</h1>

{{-- PESAN SUKSES --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<div class="card shadow mb-4">

    {{-- HEADER --}}
    <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">

        <h6 class="m-0 font-weight-bold text-primary mb-2 mb-md-0">
            Daftar Jadwal Pelajaran
        </h6>

        <div class="d-flex align-items-center flex-wrap">

            {{-- FORM CARI --}}
            <form action="{{ route('admin.jadwal.index') }}" method="GET" class="mr-2 mb-1">
                <div class="input-group input-group-sm">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari kelas/mapel/hari"
                        value="{{ request('search') }}"
                    >

                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit" title="Cari">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>

            {{-- RESET --}}
            <a href="{{ route('admin.jadwal.index') }}"
               class="btn btn-secondary btn-sm mr-2 mb-1"
               title="Reset pencarian">
                <i class="fas fa-sync"></i>
            </a>

            {{-- TAMBAH --}}
            <a href="{{ route('admin.jadwal.create') }}"
               class="btn btn-primary btn-sm mb-1">
                <i class="fas fa-plus"></i> Tambah Jadwal
            </a>

        </div>
    </div>

    {{-- BODY --}}
    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover table-jadwal"
                   width="100%"
                   cellspacing="0">

                <thead class="thead-light">
                    <tr>
                        <th style="width: 60px;">No.</th>
                        <th>Kelas</th>
                        <th>Mata Pelajaran</th>
                        <th>Hari</th>
                        <th>Waktu</th>
                        <th class="action-column">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($jadwals as $j)
                        <tr>
                            <td>
                                {{ method_exists($jadwals, 'firstItem') && $jadwals->firstItem() ? $jadwals->firstItem() + $loop->index : $loop->iteration }}
                            </td>

                            <td>
                                {{ $j->kelas->nama_kelas ?? '-' }}
                            </td>

                            <td>
                                {{ $j->mapel->nama ?? '-' }}
                            </td>

                            <td>
                                {{ $j->hari }}
                            </td>

                            <td>
                                {{ $j->jam_mulai ? \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') : '-' }}
                                -
                                {{ $j->jam_selesai ? \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') : '-' }}
                            </td>

                            {{-- KOLOM AKSI --}}
                            <td class="action-column">

                                <div class="action-buttons">

                                    {{-- EDIT --}}
                                    <a
                                        href="{{ route('admin.jadwal.edit', $j->id) }}"
                                        class="btn btn-warning btn-action btn-edit"
                                        title="Edit Jadwal"
                                        aria-label="Edit Jadwal"
                                    >
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    {{-- DELETE --}}
                                    <button
                                        type="button"
                                        class="btn btn-danger btn-action btn-delete"
                                        data-id="{{ $j->id }}"
                                        data-name="{{ $j->mapel->nama ?? 'Jadwal' }}"
                                        title="Hapus Jadwal"
                                        aria-label="Hapus Jadwal"
                                    >
                                        <i class="fas fa-trash"></i>
                                    </button>

                                    {{-- FORM DELETE --}}
                                    <form
                                        id="delete-form-{{ $j->id }}"
                                        action="{{ route('admin.jadwal.destroy', $j->id) }}"
                                        method="POST"
                                        class="d-none"
                                    >
                                        @csrf
                                        @method('DELETE')
                                    </form>

                                </div>

                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="fas fa-calendar-times text-gray-400 mb-2"
                                   style="font-size: 30px;"></i>
                                <br>
                                Belum ada data jadwal pelajaran.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if (method_exists($jadwals, 'links'))
            <div class="mt-3">
                {{ $jadwals->withQueryString()->links() }}
            </div>
        @endif

    </div>
</div>

@endsection

{{-- SWEETALERT DELETE SCRIPT --}}
@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.btn-delete').forEach(button => {

        button.addEventListener('click', function () {

            const id = this.dataset.id;
            const name = this.dataset.name;
            const form = document.getElementById('delete-form-' + id);

            if (!form) {
                return;
            }

            Swal.fire({
                title: 'Hapus Jadwal?',
                text: "Jadwal pelajaran '" + name + "' akan dihapus!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e74a3b',
                cancelButtonColor: '#858796',
                confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                focusCancel: true
            }).then((result) => {

                if (result.isConfirmed) {
                    form.submit();
                }

            });

        });

    });

});
</script>

@endpush