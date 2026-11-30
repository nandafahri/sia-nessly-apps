@extends('siswa.layouts.app')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">Dashboard Siswa</h1>
        <p class="mb-0 text-muted small">
            Selamat datang kembali, <strong>{{ $siswa->nama ?? $siswa->nisn }}</strong> (NISN: {{ $siswa->nisn }})
            @if($waliKelas)
                &bull; Wali Kelas: <strong>{{ $waliKelas->nama_guru ?? $waliKelas->nama }}</strong>
            @endif
        </p>
    </div>
</div>

{{-- ======================================================= --}}
{{-- BAGIAN 1: KARTU STATISTIK AKADEMIK SISWA                --}}
{{-- ======================================================= --}}
<div class="row">
    {{-- Kartu 1: Kelas (Teks) --}}
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card shadow-lg border-0 rounded-xl stat-card h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-sm font-weight-semibold text-primary text-uppercase mb-1">Kelas Saya</div>
                        <div class="h4 mb-0 font-weight-extrabold text-gray-900">{{ $namaKelas }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-school fa-3x text-primary opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Kartu 2 & 3: Angka dengan Animasi Count-Up --}}
    @foreach([
        ['label' => 'Mata Pelajaran',  'count' => $jumlahMapel,   'icon' => 'book',  'color' => 'info',    'decimal' => false],
        ['label' => 'Rata-Rata Nilai', 'count' => $rataRataNilai, 'icon' => 'award', 'color' => 'success', 'decimal' => true]
    ] as $card)
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card shadow-lg border-0 rounded-xl stat-card h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-sm font-weight-semibold text-{{ $card['color'] }} text-uppercase mb-1">{{ $card['label'] }}</div>
                        <div class="h3 mb-0 font-weight-extrabold text-gray-900 count-up"
                             data-count="{{ $card['count'] }}"
                             data-decimal="{{ $card['decimal'] ? '1' : '0' }}">0</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-{{ $card['icon'] }} fa-3x text-{{ $card['color'] }} opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<hr class="my-4 border-gray-200">

{{-- ======================================================= --}}
{{-- BAGIAN 2: GRAFIK NILAI & DAFTAR MATA PELAJARAN          --}}
{{-- ======================================================= --}}
<div class="row" id="section-mapel-guru">

    {{-- Chart Nilai Mata Pelajaran --}}
    <div class="col-lg-6 mb-4">
        <div class="card shadow-lg border-0 rounded-xl h-100">
            <div class="card-header modern-header">
                <h6 class="m-0 font-weight-bold text-primary">📊 Grafik Nilai Mata Pelajaran</h6>
            </div>
            <div class="card-body">
                @if($nilaiList->isNotEmpty())
                    <div style="position: relative; height: 300px;">
                        <canvas id="siswaNilaiChart" class="rounded"></canvas>
                    </div>
                @else
                    <div class="d-flex flex-column align-items-center justify-content-center text-muted" style="height: 300px;">
                        <i class="fas fa-chart-bar fa-2x mb-2 opacity-50"></i>
                        <span>Data nilai belum tersedia untuk ditampilkan pada grafik.</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Daftar Mata Pelajaran --}}
    <div class="col-lg-6 mb-4">
        <div class="card shadow-lg border-0 rounded-xl h-100">
            <div class="card-header modern-header d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">📚 Mata Pelajaran</h6>
                <span class="badge badge-pill badge-primary">{{ $jumlahMapel }} Mapel</span>
            </div>
            <div class="card-body p-2">
                <div class="list-group" id="mapel-list" style="max-height: 300px; overflow-y: auto;">
                    @forelse($daftarMapelGuru as $item)
                        <div class="list-group-item activity-item bg-info-subtle">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-book-open text-info mr-3"></i>
                                <div>
                                    <div class="font-weight-bold text-gray-900">{{ $item->nama_mapel }}</div>
                                    @if(!empty($item->nama_guru))
                                        <small class="text-muted">Guru: {{ $item->nama_guru }}</small>
                                    @endif
                                </div>
                            </div>
                            @if(!empty($item->hari) || !empty($item->jam))
                                <small class="text-muted text-right">
                                    {{ $item->hari ?? '' }}<br>{{ $item->jam ?? '' }}
                                </small>
                            @endif
                        </div>
                    @empty
                        <div class="text-center text-muted py-5">Belum ada data mata pelajaran.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ======================================================= --}}
{{-- BAGIAN 3: RINCIAN NILAI SISWA                           --}}
{{-- ======================================================= --}}
<div class="row" id="section-nilai-siswa">
    <div class="col-12 mb-4">
        <div class="card shadow-lg border-0 rounded-xl">
            <div class="card-header modern-header d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">🏆 Daftar Nilai Siswa</h6>
                <span class="small text-muted">Kelas: <strong>{{ $namaKelas }}</strong></span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th>Mata Pelajaran</th>
                                <th class="text-center">Nilai Akhir</th>
                                <th class="text-center">Predikat</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($nilaiList as $index => $nilai)
                                @php
                                    $skor = (float) ($nilai->nilai_akhir ?? $nilai->nilai ?? 0);

                                    if ($skor >= 90) {
                                        $predikat = 'A';
                                        $badgeClass = 'bg-success-subtle text-success';
                                    } elseif ($skor >= 80) {
                                        $predikat = 'B';
                                        $badgeClass = 'bg-primary-subtle text-primary';
                                    } elseif ($skor >= 75) {
                                        $predikat = 'C';
                                        $badgeClass = 'bg-warning-subtle text-warning';
                                    } else {
                                        $predikat = 'D';
                                        $badgeClass = 'bg-danger-subtle text-danger';
                                    }

                                    $lulus = $skor >= 75;
                                @endphp
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td class="font-weight-bold text-gray-800">
                                        {{ $nilai->mapel->nama_mapel ?? $nilai->mapel->nama ?? '-' }}
                                    </td>
                                    <td class="text-center font-weight-extrabold text-gray-900" style="font-size: 1.05rem;">
                                        {{ number_format($skor, 0) }}
                                    </td>
                                    <td class="text-center">
                                        <span class="badge px-3 py-2 font-weight-bold {{ $badgeClass }}" style="border-radius: 0.6rem;">
                                            {{ $predikat }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        @if($lulus)
                                            <span class="badge badge-success px-3 py-1">Tuntas</span>
                                        @else
                                            <span class="badge badge-danger px-3 py-1">Perlu Remedial</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        Belum ada nilai yang diinputkan untuk Anda.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .card {
        border: none !important;
        border-radius: 1.25rem !important;
        transition: all 0.3s ease-in-out;
    }

    .shadow-lg {
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
    }

    .stat-card:hover {
        transform: scale(1.02);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04) !important;
        cursor: pointer;
    }

    .modern-header {
        background-color: white !important;
        border-bottom: none !important;
        padding-top: 1.25rem !important;
        padding-bottom: 0.75rem !important;
    }

    .bg-primary-subtle { background-color: rgba(78, 115, 223, 0.12) !important; }
    .bg-success-subtle { background-color: rgba(28, 200, 138, 0.12) !important; }
    .bg-warning-subtle { background-color: rgba(246, 194, 62, 0.15) !important; }
    .bg-danger-subtle  { background-color: rgba(231, 74, 59, 0.12) !important; }
    .bg-info-subtle    { background-color: rgba(54, 185, 204, 0.1) !important; }

    #mapel-list .activity-item {
        border: none;
        border-radius: 0.75rem;
        margin-bottom: 0.35rem;
        padding: 0.75rem 1rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: background-color 0.2s ease;
    }

    .bg-info-subtle:hover {
        background-color: rgba(54, 185, 204, 0.2) !important;
    }

    .h3.mb-0.font-weight-extrabold {
        font-size: 1.75rem;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
<script>
    // Grafik Bar Nilai Per Mata Pelajaran
    var ctx = document.getElementById("siswaNilaiChart");
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: "Nilai Akhir",
                    backgroundColor: "#4e73df",
                    hoverBackgroundColor: "#2e59d9",
                    borderColor: "#4e73df",
                    data: @json($chartScores),
                    barPercentage: 0.55,
                }],
            },
            options: {
                maintainAspectRatio: false,
                legend: { display: false },
                scales: {
                    xAxes: [{
                        gridLines: { display: false, drawBorder: false }
                    }],
                    yAxes: [{
                        ticks: {
                            min: 0,
                            max: 100,
                            stepSize: 20
                        },
                        gridLines: {
                            color: "rgb(234, 236, 244)",
                            zeroLineColor: "rgb(234, 236, 244)",
                            drawBorder: false
                        }
                    }],
                },
            }
        });
    }

    // Animasi Count-Up
    document.querySelectorAll('.count-up').forEach(el => {
        let countTo = parseFloat(el.dataset.count) || 0;
        let isDecimal = el.dataset.decimal === '1';
        let count = 0;
        let step = Math.max(0.1, countTo / 40);

        if (countTo === 0) {
            el.textContent = '0';
            return;
        }

        let interval = setInterval(() => {
            count += step;
            if (count >= countTo) {
                count = countTo;
                clearInterval(interval);
            }
            el.textContent = isDecimal
                ? count.toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 })
                : Math.round(count).toLocaleString('id-ID');
        }, 20);
    });
</script>
@endpush