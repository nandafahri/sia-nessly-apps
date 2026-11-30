@extends('siswa.layouts.app')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-900 font-weight-bold">Jadwal Saya</h1>
    <span class="badge badge-primary px-3 py-2">Kelas: {{ $namaKelas }}</span>
</div>

<div class="card shadow-sm border-0 rounded-xl">
    <div class="card-header bg-white py-3">
        <h6 class="m-0 font-weight-bold text-primary">Jadwal Pelajaran Mingguan</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Mata Pelajaran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwalList as $idx => $jadwal)
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td><span class="badge badge-primary px-3 py-1">{{ $jadwal->hari }}</span></td>
                            <td class="font-weight-bold text-gray-700">{{ $jadwal->jam }}</td>
                            <td class="font-weight-bold text-gray-900">{{ $jadwal->nama_mapel }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Belum ada jadwal pelajaran untuk kelas ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection