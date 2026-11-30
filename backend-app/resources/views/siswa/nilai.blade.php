@extends('siswa.layouts.app')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">Nilai Saya</h1>
        <p class="mb-0 text-muted small">Kelas: <strong>{{ $namaKelas }}</strong> &bull; NISN: {{ $siswa->nisn }}</p>
    </div>
    <span class="badge badge-primary px-3 py-2 mt-2 mt-sm-0" style="font-size: 0.85rem;">
        Rata-Rata Nilai Akhir: {{ number_format($rataRataNilai, 2) }}
    </span>
</div>

{{-- INFORMASI PERHITUNGAN NILAI --}}
<div class="alert alert-info border-0 shadow-sm rounded-xl mb-4" role="alert">
    <div class="d-flex align-items-start">
        <i class="fas fa-info-circle mt-1 mr-2"></i>
        <div class="small">
            <strong>Keterangan Perhitungan Nilai Akhir:</strong>
            Nilai Akhir merupakan gabungan dari komponen <strong>Harian (40%)</strong>, <strong>UTS (30%)</strong>, dan <strong>UAS (30%)</strong>.
            Apabila salah satu komponen (UTS atau UAS) belum diinput oleh guru, status akan ditandai sebagai <strong>Nilai Sementara</strong>.
        </div>
    </div>
</div>

{{-- ======================================================= --}}
{{-- BAGIAN 1: REKAPITULASI NILAI AKHIR (LENGKAP)            --}}
{{-- ======================================================= --}}
<div class="card shadow-sm border-0 rounded-xl mb-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">📊 Rekapitulasi Nilai Akhir ({{ $namaKelas }})</h6>
        <span class="badge badge-pill badge-light border text-muted">{{ $nilaiList->count() }} Mata Pelajaran</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Mata Pelajaran</th>
                        <th class="text-center">Semester</th>
                        <th class="text-center">Tahun Ajaran</th>
                        <th class="text-center">Harian</th>
                        <th class="text-center">UTS</th>
                        <th class="text-center">UAS</th>
                        <th class="text-center">Nilai Akhir</th>
                        <th class="text-center">Huruf</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($nilaiList as $idx => $nilai)
                        @php
                            $harian = (float) ($nilai->harian ?? $nilai->nilai_harian ?? 0);
                            $uts    = (float) ($nilai->uts ?? $nilai->nilai_uts ?? 0);
                            $uas    = (float) ($nilai->uas ?? $nilai->nilai_uas ?? 0);
                            $skor   = (float) ($nilai->nilai_akhir ?? $nilai->nilai ?? 0);

                            // Cek apakah komponen harian, uts, uas sudah benar-benar diinput
                            $nilaiMapelIni = $rincianNilai->where('mapel_id', $nilai->mapel_id);
                            $adaHarian = $nilaiMapelIni->contains(fn ($n) => strtolower($n->jenis_nilai ?? '') === 'harian') || $harian > 0;
                            $adaUts    = $nilaiMapelIni->contains(fn ($n) => strtolower($n->jenis_nilai ?? '') === 'uts') || $uts > 0;
                            $adaUas    = $nilaiMapelIni->contains(fn ($n) => strtolower($n->jenis_nilai ?? '') === 'uas') || $uas > 0;
                            $komponenLengkap = $adaHarian && $adaUts && $adaUas;

                            $huruf = $nilai->huruf ?? $nilai->nilai_huruf ?? ($skor >= 90 ? 'A' : ($skor >= 80 ? 'B' : ($skor >= 75 ? 'C' : 'D')));
                            $badgeHuruf = match (strtoupper($huruf)) {
                                'A' => 'badge-success',
                                'B' => 'badge-primary',
                                'C' => 'badge-warning',
                                default => 'badge-danger',
                            };

                            $belumDiinput = [];
                            if (!$adaHarian) $belumDiinput[] = 'Harian';
                            if (!$adaUts)    $belumDiinput[] = 'UTS';
                            if (!$adaUas)    $belumDiinput[] = 'UAS';
                        @endphp
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td class="font-weight-bold text-gray-800">
                                {{ $nilai->mapel->nama_mapel ?? $nilai->mapel->nama ?? '-' }}
                            </td>
                            <td class="text-center">{{ $nilai->semester ?? '-' }}</td>
                            <td class="text-center">{{ $nilai->tahun_ajaran ?? '-' }}</td>

                            {{-- Nilai Harian --}}
                            <td class="text-center">
                                @if($adaHarian)
                                    <span class="font-weight-bold text-gray-800">{{ number_format($harian, 2) }}</span>
                                @else
                                    <span class="badge badge-light border text-muted">Belum diinput</span>
                                @endif
                            </td>

                            {{-- Nilai UTS --}}
                            <td class="text-center">
                                @if($adaUts)
                                    <span class="font-weight-bold text-gray-800">{{ number_format($uts, 2) }}</span>
                                @else
                                    <span class="badge badge-light border text-muted">Belum diinput</span>
                                @endif
                            </td>

                            {{-- Nilai UAS --}}
                            <td class="text-center">
                                @if($adaUas)
                                    <span class="font-weight-bold text-gray-800">{{ number_format($uas, 2) }}</span>
                                @else
                                    <span class="badge badge-light border text-muted">Belum diinput</span>
                                @endif
                            </td>

                            {{-- Nilai Akhir --}}
                            <td class="text-center">
                                <span class="badge badge-info px-3 py-1 font-weight-bold" style="font-size: 0.9rem;">
                                    {{ number_format($skor, 2) }}
                                </span>
                            </td>

                            {{-- Huruf --}}
                            <td class="text-center">
                                <span class="badge {{ $badgeHuruf }} px-3 py-1 font-weight-bold">
                                    {{ strtoupper($huruf) }}
                                </span>
                            </td>

                            {{-- Status --}}
                            <td class="text-center">
                                @if(!$komponenLengkap)
                                    <span class="badge badge-warning px-3 py-1">Nilai Sementara</span>
                                    <div class="small text-muted mt-1" style="font-size: 0.72rem;">
                                        Menunggu: {{ implode(', ', $belumDiinput) }}
                                    </div>
                                @elseif($skor >= 75)
                                    <span class="badge badge-success px-3 py-1">Tuntas</span>
                                @else
                                    <span class="badge badge-danger px-3 py-1">Perlu Remedial</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
                                Belum ada rekapitulasi nilai akhir yang tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ======================================================= --}}
{{-- BAGIAN 2: RINCIAN NILAI PER KOMPONEN (HARIAN/UTS/UAS)   --}}
{{-- ======================================================= --}}
<div class="card shadow-sm border-0 rounded-xl">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">📝 Rincian Nilai Per Penilaian (Harian, UTS, UAS)</h6>
        <span class="badge badge-pill badge-primary">{{ $rincianNilai->count() }} Data Nilai</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Mata Pelajaran</th>
                        <th class="text-center">Jenis Penilaian</th>
                        <th class="text-center">Semester</th>
                        <th class="text-center">Tahun Ajaran</th>
                        <th class="text-center">Nilai</th>
                        <th class="text-center">Huruf</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rincianNilai as $idx => $item)
                        @php
                            $angka = (float) ($item->nilai_angka ?? 0);
                            $hurufItem = strtoupper($item->nilai_huruf ?? '-');
                            $jenisBadge = match (strtolower($item->jenis_nilai ?? '')) {
                                'harian' => 'badge-info',
                                'uts'    => 'badge-warning',
                                'uas'    => 'badge-primary',
                                default  => 'badge-secondary',
                            };
                        @endphp
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td class="font-weight-bold text-gray-800">{{ $item->mapel->nama ?? '-' }}</td>
                            <td class="text-center">
                                <span class="badge {{ $jenisBadge }} text-uppercase px-3 py-1">
                                    {{ $item->jenis_nilai ?? '-' }}
                                </span>
                            </td>
                            <td class="text-center">{{ $item->semester ?? '-' }}</td>
                            <td class="text-center">{{ $item->tahun_ajaran ?? '-' }}</td>
                            <td class="text-center">
                                <span class="font-weight-bold {{ $angka < 75 ? 'text-danger' : 'text-success' }}" style="font-size: 1rem;">
                                    {{ number_format($angka, 0) }}
                                </span>
                            </td>
                            <td class="text-center font-weight-bold">{{ $hurufItem }}</td>
                            <td class="text-muted">{{ $item->keterangan ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Belum ada rincian nilai harian, UTS, maupun UAS yang diinputkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection