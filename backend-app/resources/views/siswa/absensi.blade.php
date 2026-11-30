@extends('siswa.layouts.app')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-900 font-weight-bold">Absensi Saya</h1>
</div>

<div class="row mb-3">
    @foreach([
        ['label' => 'Hadir', 'count' => $totalHadir, 'color' => 'success', 'icon' => 'check-circle'],
        ['label' => 'Izin',  'count' => $totalIzin,  'color' => 'info',    'icon' => 'envelope-open-text'],
        ['label' => 'Sakit', 'count' => $totalSakit, 'color' => 'warning', 'icon' => 'notes-medical'],
        ['label' => 'Alpha', 'count' => $totalAlpha, 'color' => 'danger',  'icon' => 'times-circle'],
    ] as $stat)
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card shadow-sm border-0 rounded-xl h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-xs font-weight-bold text-{{ $stat['color'] }} text-uppercase mb-1">{{ $stat['label'] }}</div>
                    <div class="h4 mb-0 font-weight-bold text-gray-900">{{ $stat['count'] }}</div>
                </div>
                <i class="fas fa-{{ $stat['icon'] }} fa-2x text-{{ $stat['color'] }} opacity-50"></i>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="card shadow-sm border-0 rounded-xl">
    <div class="card-header bg-white py-3">
        <h6 class="m-0 font-weight-bold text-primary">Riwayat Kehadiran Siswa</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Tanggal</th>
                        <th class="text-center">Status Kehadiran</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($absensiList as $idx => $absen)
                        @php
                            $status = strtolower($absen->status ?? '-');
                            $badge = match ($status) {
                                'hadir' => 'badge-success',
                                'izin'  => 'badge-info',
                                'sakit' => 'badge-warning',
                                default => 'badge-danger',
                            };
                        @endphp
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td class="font-weight-bold text-gray-800">
                                {{ $absen->tanggal ?? ($absen->created_at ? $absen->created_at->format('d M Y') : '-') }}
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $badge }} px-3 py-1 text-uppercase">{{ $absen->status ?? '-' }}</span>
                            </td>
                            <td class="text-muted">{{ $absen->keterangan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Belum ada riwayat absensi tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection