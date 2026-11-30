@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">📊 Nilai Akhir Siswa</h1>

    {{-- ALERT SUKSES / ERROR --}}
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

    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Daftar Nilai Akhir
            </h6>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="thead-light text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Mata Pelajaran</th>
                            <th>Semester</th>
                            <th>Tahun Ajaran</th>
                            <th>Harian</th>
                            <th>UTS</th>
                            <th>UAS</th>
                            <th>Nilai Akhir</th>
                            <th>Huruf</th>
                            <th style="width: 90px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($nilaiAkhir as $item)
                            @php
                                $color = match($item->nilai_huruf) {
                                    'A' => 'success',
                                    'B' => 'primary',
                                    'C' => 'warning',
                                    default => 'danger'
                                };

                                $deleteUrl = match (true) {
                                    \Illuminate\Support\Facades\Route::has('admin.nilai-akhir.destroy') => route('admin.nilai-akhir.destroy', $item->id),
                                    \Illuminate\Support\Facades\Route::has('admin.nilai_akhir.destroy') => route('admin.nilai_akhir.destroy', $item->id),
                                    \Illuminate\Support\Facades\Route::has('admin.nilaiAkhir.destroy')  => route('admin.nilaiAkhir.destroy', $item->id),
                                    default => url('/admin/nilai-akhir/' . $item->id),
                                };
                            @endphp
                            <tr class="text-center">
                                <td class="align-middle">{{ $loop->iteration }}</td>
                                <td class="text-left align-middle">{{ $item->siswa->nama ?? '-' }}</td>
                                <td class="text-left align-middle">{{ $item->mapel->nama ?? '-' }}</td>
                                <td class="align-middle">{{ $item->semester }}</td>
                                <td class="align-middle">{{ $item->tahun_ajaran }}</td>
                                <td class="align-middle">{{ $item->nilai_harian }}</td>
                                <td class="align-middle">{{ $item->nilai_uts }}</td>
                                <td class="align-middle">{{ $item->nilai_uas }}</td>
                                <td class="align-middle">
                                    <span class="badge badge-info">
                                        {{ $item->nilai_akhir }}
                                    </span>
                                </td>
                                <td class="align-middle">
                                    <span class="badge badge-{{ $color }}">
                                        {{ $item->nilai_huruf }}
                                    </span>
                                </td>
                                <td class="align-middle">
                                    <button type="button"
                                            class="btn btn-danger btn-sm btn-delete"
                                            data-id="{{ $item->id }}"
                                            data-info="{{ ($item->siswa->nama ?? 'Siswa') . ' - ' . ($item->mapel->nama ?? 'Mapel') }}"
                                            title="Hapus Nilai Akhir">
                                        <i class="fas fa-trash"></i>
                                    </button>

                                    <form id="delete-form-{{ $item->id }}"
                                          action="{{ $deleteUrl }}"
                                          method="POST"
                                          class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center text-muted py-4">
                                    Data nilai akhir belum tersedia
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (method_exists($nilaiAkhir, 'links') && $nilaiAkhir->hasPages())
                <div class="d-flex justify-content-center mt-3">
                    {{ $nilaiAkhir->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.btn-delete').forEach(function (button) {
        button.addEventListener('click', function () {
            const id   = this.dataset.id;
            const info = this.dataset.info;
            const form = document.getElementById('delete-form-' + id);

            if (!form) return;

            Swal.fire({
                title: 'Hapus Nilai Akhir?',
                text: `Data nilai akhir "${info}" akan dihapus permanen!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e74a3b',
                cancelButtonColor: '#858796',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>
@endpush