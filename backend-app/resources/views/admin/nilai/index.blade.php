@extends('admin.layouts.app')

@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Manajemen Nilai Siswa</h1>
        <p class="mb-0 text-muted small">Data nilai dikelompokkan berdasarkan masing-masing siswa dan mata pelajaran.</p>
    </div>
    <a href="{{ route('admin.nilai.create') }}" class="btn btn-primary btn-sm shadow-sm mt-2 mt-sm-0">
        <i class="fas fa-plus mr-1"></i> Input Nilai
    </a>
</div>

{{-- ALERT SUKSES --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

{{-- FILTER & PENCARIAN --}}
<div class="card shadow-sm mb-4 border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap">
        <h6 class="m-0 font-weight-bold text-primary mb-2 mb-md-0">
            <i class="fas fa-filter mr-1"></i> Filter Data Nilai
        </h6>

        <form action="{{ route('admin.nilai.index') }}" method="GET" class="form-inline">
            <input type="text"
                   name="search"
                   class="form-control form-control-sm mr-2 mb-1"
                   placeholder="Cari siswa / mapel..."
                   value="{{ request('search') }}">

            <select name="jenis_nilai" class="form-control form-control-sm mr-2 mb-1">
                <option value="">Semua Jenis</option>
                <option value="harian" {{ request('jenis_nilai') == 'harian' ? 'selected' : '' }}>Harian</option>
                <option value="uts" {{ request('jenis_nilai') == 'uts' ? 'selected' : '' }}>UTS</option>
                <option value="uas" {{ request('jenis_nilai') == 'uas' ? 'selected' : '' }}>UAS</option>
            </select>

            <select name="semester" class="form-control form-control-sm mr-2 mb-1">
                <option value="">Semua Semester</option>
                <option value="Ganjil" {{ request('semester') == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                <option value="Genap" {{ request('semester') == 'Genap' ? 'selected' : '' }}>Genap</option>
            </select>

            <button type="submit" class="btn btn-primary btn-sm mr-2 mb-1" title="Terapkan Filter">
                <i class="fas fa-search mr-1"></i> Filter
            </button>

            <a href="{{ route('admin.nilai.index') }}" class="btn btn-secondary btn-sm mb-1" title="Reset Filter">
                <i class="fas fa-sync"></i>
            </a>
        </form>
    </div>
</div>

{{-- DAFTAR NILAI TERKELOMPOK PER SISWA --}}
@php
    $groupedNilai = $nilai->groupBy(fn ($item) => $item->siswa_id ?? 'unknown');
    $urutanJenis  = ['harian' => 1, 'uts' => 2, 'uas' => 3];
@endphp

@forelse ($groupedNilai as $siswaId => $items)
    @php
        $siswa      = $items->first()->siswa;
        $namaSiswa  = $siswa->nama ?? 'Siswa Tidak Ditemukan';
        $nisnSiswa  = $siswa->nisn ?? null;
        $kelasSiswa = $siswa->kelas->nama_kelas ?? $siswa->kelas->nama ?? null;
        $rataRata   = round($items->avg(fn ($n) => (float) ($n->nilai_angka ?? 0)), 1);

        // Urutkan per Mata Pelajaran lalu urutan jenis penilaian (Harian -> UTS -> UAS)
        $sortedItems = $items->sortBy(function ($n) use ($urutanJenis) {
            $namaMapel = strtolower($n->mapel->nama ?? 'zzz');
            $kodeJenis = $urutanJenis[strtolower($n->jenis_nilai ?? '')] ?? 9;
            return $namaMapel . '-' . $kodeJenis;
        })->values();

        $prevMapelId = null;
    @endphp

    <div class="card shadow-sm mb-4 border-left-primary">
        {{-- HEADER IDENTITAS SISWA --}}
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap">
            <div class="d-flex align-items-center mb-2 mb-md-0">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mr-3 font-weight-bold"
                     style="width: 40px; height: 40px; font-size: 1rem;">
                    {{ strtoupper(mb_substr($namaSiswa, 0, 1)) }}
                </div>
                <div>
                    <div class="font-weight-bold text-gray-900" style="font-size: 1.05rem;">
                        {{ $namaSiswa }}
                    </div>
                    <div class="small text-muted">
                        @if ($nisnSiswa)
                            <span>NISN: <strong>{{ $nisnSiswa }}</strong></span>
                        @endif
                        @if ($nisnSiswa && $kelasSiswa)
                            <span class="mx-1">&bull;</span>
                        @endif
                        @if ($kelasSiswa)
                            <span>Kelas: <strong>{{ $kelasSiswa }}</strong></span>
                        @endif
                        @if (!$nisnSiswa && !$kelasSiswa)
                            <span>ID Siswa: #{{ $siswaId }}</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- RINGKASAN STATISTIK SISWA --}}
            <div class="d-flex align-items-center">
                <span class="badge badge-light border text-gray-700 px-3 py-2 mr-2">
                    <i class="fas fa-book-open text-primary mr-1"></i>
                    {{ $items->pluck('mapel_id')->unique()->count() }} Mapel ({{ $items->count() }} Nilai)
                </span>
                <span class="badge {{ $rataRata >= 75 ? 'badge-success' : 'badge-warning' }} px-3 py-2">
                    Rata-rata: {{ number_format($rataRata, 1) }}
                </span>
            </div>
        </div>

        {{-- TABEL RINCIAN NILAI MILIK SISWA --}}
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" width="100%">
                    <thead class="thead-light">
                        <tr>
                            <th style="width: 50px;" class="text-center">No</th>
                            <th>Mata Pelajaran</th>
                            <th class="text-center" style="width: 120px;">Jenis</th>
                            <th class="text-center" style="width: 110px;">Semester</th>
                            <th class="text-center" style="width: 130px;">Tahun Ajaran</th>
                            <th class="text-center" style="width: 100px;">Nilai</th>
                            <th class="text-center" style="width: 90px;">Huruf</th>
                            <th class="text-center" style="width: 110px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($sortedItems as $idx => $item)
                            @php
                                $isNewMapel  = $prevMapelId !== null && $prevMapelId !== $item->mapel_id;
                                $prevMapelId = $item->mapel_id;

                                $jenis = strtolower($item->jenis_nilai ?? '');
                                $jenisBadge = match ($jenis) {
                                    'harian' => 'badge-info',
                                    'uts'    => 'badge-warning',
                                    'uas'    => 'badge-primary',
                                    default  => 'badge-secondary',
                                };

                                $angka = (float) ($item->nilai_angka ?? 0);
                            @endphp
                            <tr class="{{ $isNewMapel ? 'border-top' : '' }}">
                                <td class="align-middle text-center text-muted">{{ $idx + 1 }}</td>

                                <td class="align-middle font-weight-bold text-gray-800">
                                    <i class="fas fa-book text-primary mr-2 small"></i>
                                    {{ $item->mapel->nama ?? '-' }}
                                </td>

                                <td class="align-middle text-center">
                                    <span class="badge {{ $jenisBadge }} text-uppercase px-2 py-1">
                                        {{ $item->jenis_nilai ?? '-' }}
                                    </span>
                                </td>

                                <td class="align-middle text-center">{{ $item->semester ?? '-' }}</td>

                                <td class="align-middle text-center">{{ $item->tahun_ajaran ?? '-' }}</td>

                                <td class="align-middle text-center">
                                    <span class="font-weight-bold {{ $angka < 75 ? 'text-danger' : 'text-success' }}" style="font-size: 1rem;">
                                        {{ $item->nilai_angka ?? '-' }}
                                    </span>
                                </td>

                                <td class="align-middle text-center">
                                    <span class="badge badge-light border font-weight-bold px-2 py-1">
                                        {{ $item->nilai_huruf ?? '-' }}
                                    </span>
                                </td>

                                <td class="align-middle text-center">
                                    <a href="{{ route('admin.nilai.edit', $item->id) }}"
                                       class="btn btn-warning btn-sm"
                                       title="Edit Nilai">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <button type="button"
                                            class="btn btn-danger btn-sm btn-delete"
                                            data-id="{{ $item->id }}"
                                            data-info="{{ ($item->siswa->nama ?? 'Siswa') . ' - ' . ($item->mapel->nama ?? 'Mapel') . ' (' . strtoupper($item->jenis_nilai ?? '') . ')' }}"
                                            title="Hapus Nilai">
                                        <i class="fas fa-trash"></i>
                                    </button>

                                    <form id="delete-form-{{ $item->id }}"
                                          action="{{ route('admin.nilai.destroy', $item->id) }}"
                                          method="POST"
                                          class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@empty
    <div class="card shadow-sm border-0">
        <div class="card-body text-center text-muted py-5">
            <i class="fas fa-folder-open fa-2x mb-2 text-gray-400"></i>
            <div>Tidak ada data nilai ditemukan.</div>
        </div>
    </div>
@endforelse

{{-- PAGINATION --}}
@if (method_exists($nilai, 'links') && $nilai->hasPages())
    <div class="d-flex justify-content-center mt-3 mb-4">
        {{ $nilai->withQueryString()->links() }}
    </div>
@endif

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
                title: 'Hapus Data Nilai?',
                text: `Nilai "${info}" akan dihapus permanen!`,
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