<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    private const URUTAN_HARI = [
        'Senin'  => 1,
        'Selasa' => 2,
        'Rabu'   => 3,
        'Kamis'  => 4,
        'Jumat'  => 5,
        'Sabtu'  => 6,
    ];

    private function formatRentangJam($jadwal): string
    {
        if (!empty($jadwal->jam_mulai) && !empty($jadwal->jam_selesai)) {
            return Carbon::parse($jadwal->jam_mulai)->format('H:i')
                . ' - '
                . Carbon::parse($jadwal->jam_selesai)->format('H:i');
        }

        return $jadwal->jam ?? '-';
    }

    private function resolveGuruName($guru): ?string
    {
        if (!$guru) {
            return null;
        }

        return $guru->nama ?? $guru->nama_guru ?? null;
    }

    private function resolveMapelName($mapel): string
    {
        if (!$mapel) {
            return '-';
        }

        return $mapel->nama_mapel ?? $mapel->nama ?? '-';
    }

    private function getAcademicData(): array
    {
        /** @var Siswa $siswa */
        $siswa = Auth::guard('siswa_web')->user();
        $siswa->load(['kelas', 'nilaiAkhir.mapel', 'absensi']);

        $kelas     = $siswa->kelas;
        $namaKelas = $kelas->nama_kelas ?? $kelas->nama ?? 'Belum Ada Kelas';

        $guruById   = class_exists(Guru::class) ? Guru::orderBy('id')->get()->keyBy('id') : collect();
        $mapelById  = class_exists(Mapel::class) ? Mapel::with('guru')->get()->keyBy('id') : collect();
        $waliKelas  = ($kelas && !empty($kelas->wali_kelas_id)) ? $guruById->get($kelas->wali_kelas_id) : null;

        // Deteksi skema kolom pada tabel jadwals, mapels, dan nilais
        $jadwalTable      = class_exists(Jadwal::class) ? (new Jadwal)->getTable() : null;
        $mapelTable       = class_exists(Mapel::class) ? (new Mapel)->getTable() : null;
        $hasGuruIdOnJadwal = $jadwalTable && Schema::hasColumn($jadwalTable, 'guru_id');
        $hasGuruIdOnMapel  = $mapelTable && Schema::hasColumn($mapelTable, 'guru_id');
        $hasPivotGuruMapel = Schema::hasTable('guru_mapel');

        $nilaiModelClass  = class_exists(Nilai::class) ? Nilai::class : null;
        $hasGuruIdOnNilai = $nilaiModelClass && Schema::hasColumn((new $nilaiModelClass)->getTable(), 'guru_id');

        // 1. Ambil seluruh jadwal kelas siswa (diurutkan berdasarkan hari & jam mulai)
        $jadwals = collect();
        if ($siswa->kelas_id && class_exists(Jadwal::class)) {
            $jadwals = Jadwal::with('mapel.guru')
                ->where('kelas_id', $siswa->kelas_id)
                ->get()
                ->sortBy(function ($j) {
                    $kodeHari = self::URUTAN_HARI[$j->hari] ?? 99;
                    $jamMulai = !empty($j->jam_mulai) ? Carbon::parse($j->jam_mulai)->format('H:i') : '99:99';

                    return sprintf('%02d-%s', $kodeHari, $jamMulai);
                })
                ->values();
        }

        // 2. Daftar mata pelajaran & jumlahnya murni sesuai jadwal kelas siswa
        $daftarMapelGuru = $jadwals->map(function ($jadwal) use ($mapelById, $guruById, $hasGuruIdOnJadwal) {
            $mapel = $jadwal->mapel ?? $mapelById->get($jadwal->mapel_id ?? null);

            $guru = $mapel?->guru;
            if (!$guru && $hasGuruIdOnJadwal && !empty($jadwal->guru_id)) {
                $guru = $guruById->get($jadwal->guru_id);
            }

            $jam = $this->formatRentangJam($jadwal);

            return (object) [
                'mapel_id'   => $mapel->id ?? ($jadwal->mapel_id ?? null),
                'nama_mapel' => $this->resolveMapelName($mapel),
                'kode_mapel' => $mapel->kode_mapel ?? $mapel->kode ?? null,
                'nama_guru'  => $this->resolveGuruName($guru),
                'hari'       => $jadwal->hari ?? null,
                'jam'        => $jam !== '-' ? $jam : null,
            ];
        })->values();

        // 3. Ambil rincian nilai per jenis penilaian (Harian, UTS, UAS) milik siswa
        $rincianNilai = collect();
        if ($nilaiModelClass) {
            $rincianNilai = $nilaiModelClass::with('mapel')
                ->where('siswa_id', $siswa->id)
                ->orderByDesc('tahun_ajaran')
                ->orderBy('semester')
                ->get();
        }

        // 4. Saring nilaiAkhir agar baris kosong sisa penghapusan nilai tidak muncul
        $nilaiList = $siswa->nilaiAkhir->filter(function ($na) use ($rincianNilai) {
            $punyaKomponen = ((float) ($na->nilai_harian ?? $na->harian ?? 0) > 0)
                || ((float) ($na->nilai_uts ?? $na->uts ?? 0) > 0)
                || ((float) ($na->nilai_uas ?? $na->uas ?? 0) > 0)
                || ((float) ($na->nilai_akhir ?? $na->nilai ?? 0) > 0);

            $punyaRincian = $rincianNilai->where('mapel_id', $na->mapel_id)->isNotEmpty();

            return $punyaKomponen || $punyaRincian;
        })->values();

        // 5. Ambil seluruh data Guru (NIP, Nama, Telepon) + Mata Pelajaran yang Diampu
        $pivotMapelIdsByGuru = collect();
        if ($hasPivotGuruMapel) {
            $pivotMapelIdsByGuru = DB::table('guru_mapel')
                ->get()
                ->groupBy('guru_id')
                ->map(fn ($rows) => $rows->pluck('mapel_id'));
        }

        $nilaiRowsByGuru = collect();
        if ($hasGuruIdOnNilai && $nilaiModelClass) {
            $nilaiRowsByGuru = $nilaiModelClass::whereNotNull('guru_id')->get()->groupBy('guru_id');
        }

        $jadwalKelasSiswa = $siswa->kelas_id
            ? $jadwals
            : (class_exists(Jadwal::class) ? Jadwal::all() : collect());

        $daftarGuruMapel = $guruById->map(function ($guru) use (
            $jadwalKelasSiswa,
            $mapelById,
            $hasGuruIdOnJadwal,
            $hasGuruIdOnMapel,
            $pivotMapelIdsByGuru,
            $nilaiRowsByGuru
        ) {
            $mapelList = collect();

            if ($hasGuruIdOnJadwal) {
                $jadwalGuru = $jadwalKelasSiswa->where('guru_id', $guru->id);
                foreach ($jadwalGuru as $j) {
                    $m = $j->mapel ?? $mapelById->get($j->mapel_id ?? null);
                    if ($m) {
                        $mapelList->push($this->resolveMapelName($m));
                    }
                }
            }

            if ($hasGuruIdOnMapel) {
                foreach ($mapelById->where('guru_id', $guru->id) as $m) {
                    $mapelList->push($this->resolveMapelName($m));
                }
            }

            if ($pivotMapelIdsByGuru->has($guru->id)) {
                foreach ($pivotMapelIdsByGuru->get($guru->id) as $mapelId) {
                    $m = $mapelById->get($mapelId);
                    if ($m) {
                        $mapelList->push($this->resolveMapelName($m));
                    }
                }
            }

            if ($nilaiRowsByGuru->has($guru->id)) {
                foreach ($nilaiRowsByGuru->get($guru->id) as $n) {
                    $m = $n->mapel ?? $mapelById->get($n->mapel_id ?? null);
                    if ($m) {
                        $mapelList->push($this->resolveMapelName($m));
                    }
                }
            }

            return (object) [
                'nip'          => $guru->nip ?? '-',
                'nama_guru'    => $this->resolveGuruName($guru) ?? '-',
                'telepon'      => $guru->telepon ?? $guru->nomor_telepon ?? $guru->no_telepon ?? $guru->no_hp ?? '-',
                'mapel_diampu' => $mapelList->filter(fn ($nama) => $nama !== '-')->unique()->values(),
            ];
        })->values();

        $jumlahGuru    = $guruById->count();
        $jumlahMapel   = $daftarMapelGuru->count();
        $rataRataNilai = $nilaiList->isNotEmpty()
            ? round($nilaiList->avg(fn ($n) => (float) ($n->nilai_akhir ?? $n->nilai ?? 0)), 1)
            : 0;

        return compact(
            'siswa',
            'kelas',
            'waliKelas',
            'namaKelas',
            'jumlahGuru',
            'jumlahMapel',
            'rataRataNilai',
            'daftarMapelGuru',
            'daftarGuruMapel',
            'jadwals',
            'nilaiList',
            'rincianNilai',
            'mapelById',
            'guruById',
            'hasGuruIdOnJadwal',
            'hasGuruIdOnMapel'
        );
    }

    public function index()
    {
        $data = $this->getAcademicData();
        $data['chartLabels'] = $data['nilaiList']->map(fn ($n) => $this->resolveMapelName($n->mapel))->values();
        $data['chartScores'] = $data['nilaiList']->map(fn ($n) => (float) ($n->nilai_akhir ?? $n->nilai ?? 0))->values();

        return view('siswa.dashboard', $data);
    }

    public function kelas()
    {
        $data = $this->getAcademicData();
        $data['temanSekelas'] = $data['siswa']->kelas_id
            ? Siswa::where('kelas_id', $data['siswa']->kelas_id)->orderBy('nama')->get()
            : collect();

        return view('siswa.kelas', $data);
    }

    public function mapel()
    {
        $data = $this->getAcademicData();

        return view('siswa.mapel', $data);
    }

    public function nilai()
    {
        $data = $this->getAcademicData();

        return view('siswa.nilai', $data);
    }

    public function jadwal()
    {
        $data              = $this->getAcademicData();
        $mapelById         = $data['mapelById'];
        $guruById          = $data['guruById'];
        $hasGuruIdOnJadwal = $data['hasGuruIdOnJadwal'];
        $hasGuruIdOnMapel  = $data['hasGuruIdOnMapel'];

        $data['jadwalList'] = $data['jadwals']->map(function ($jadwal) use (
            $mapelById,
            $guruById,
            $hasGuruIdOnJadwal,
            $hasGuruIdOnMapel
        ) {
            $mapel = $jadwal->mapel ?? $mapelById->get($jadwal->mapel_id ?? null);

            $guru = null;
            if ($hasGuruIdOnJadwal && !empty($jadwal->guru_id)) {
                $guru = $guruById->get($jadwal->guru_id);
            } elseif ($hasGuruIdOnMapel && $mapel && !empty($mapel->guru_id)) {
                $guru = $guruById->get($mapel->guru_id);
            } elseif ($mapel?->guru) {
                $guru = $mapel->guru;
            }

            return (object) [
                'hari'       => $jadwal->hari ?? '-',
                'jam'        => $this->formatRentangJam($jadwal),
                'nama_mapel' => $this->resolveMapelName($mapel),
                'nama_guru'  => $this->resolveGuruName($guru) ?? '-',
            ];
        })->sortBy(fn ($item) => self::URUTAN_HARI[$item->hari] ?? 99)->values();

        return view('siswa.jadwal', $data);
    }

    public function absensi()
    {
        $data        = $this->getAcademicData();
        $absensiList = $data['siswa']->absensi->sortByDesc(fn ($a) => $a->tanggal ?? $a->created_at)->values();

        $data['absensiList'] = $absensiList;
        $data['totalHadir']  = $absensiList->filter(fn ($a) => strtolower($a->status ?? '') === 'hadir')->count();
        $data['totalIzin']   = $absensiList->filter(fn ($a) => strtolower($a->status ?? '') === 'izin')->count();
        $data['totalSakit']  = $absensiList->filter(fn ($a) => strtolower($a->status ?? '') === 'sakit')->count();
        $data['totalAlpha']  = $absensiList->filter(fn ($a) => in_array(strtolower($a->status ?? ''), ['alpha', 'alpa', 'tanpa keterangan']))->count();

        return view('siswa.absensi', $data);
    }
}