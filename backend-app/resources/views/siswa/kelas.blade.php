@extends('siswa.layouts.app')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-900 font-weight-bold">Informasi Kelas</h1>
</div>

<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm border-0 rounded-xl h-100">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Nama Kelas</div>
                <div class="h4 mb-0 font-weight-bold text-gray-900">{{ $namaKelas }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm border-0 rounded-xl h-100">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Wali Kelas</div>
                <div class="h4 mb-0 font-weight-bold text-gray-900">{{ $waliKelas->nama_guru ?? $waliKelas->nama ?? 'Belum ditentukan' }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-xl">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Anggota Kelas ({{ $temanSekelas->count() }} Siswa)</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>NISN</th>
                        <th>Nama Siswa</th>
                        <th>Jenis Kelamin</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($temanSekelas as $idx => $teman)
                        <tr class="{{ $teman->id === $siswa->id ? 'table-primary font-weight-bold' : '' }}">
                            <td>{{ $idx + 1 }}</td>
                            <td>{{ $teman->nisn }}</td>
                            <td>
                                {{ $teman->nama }}
                                @if($teman->id === $siswa->id)
                                    <span class="badge badge-primary ml-1">Saya</span>
                                @endif
                            </td>
                            <td>{{ $teman->jenis_kelamin ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Belum ada data siswa di kelas ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection