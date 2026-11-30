<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class JadwalController extends Controller
{
    private function formatJam($value): string
    {
        if (empty($value)) {
            return '-';
        }

        if ($value instanceof \DateTimeInterface) {
            return $value->format('H:i');
        }

        $str = trim((string) $value);
        if (preg_match('/(\d{2}:\d{2})/', $str, $matches)) {
            return $matches[1];
        }

        try {
            return Carbon::parse($str)->format('H:i');
        } catch (\Throwable $e) {
            return $str;
        }
    }

    public function index(Request $request)
    {
        $kelasId = $request->query('kelas_id');

        if (empty($kelasId)) {
            return response()->json([
                'success' => false,
                'message' => 'Parameter kelas_id wajib diisi.',
                'data'    => [],
            ], 400);
        }

        try {
            $urutanHari = [
                'Senin'  => 1,
                'Selasa' => 2,
                'Rabu'   => 3,
                'Kamis'  => 4,
                'Jumat'  => 5,
                'Sabtu'  => 6,
            ];

            $relations = ['mapel', 'kelas'];
            if (method_exists(Jadwal::class, 'guru')) {
                $relations[] = 'guru';
            }

            $jadwal = Jadwal::where('kelas_id', $kelasId)
                ->with($relations)
                ->orderBy('jam_mulai')
                ->get()
                ->sortBy(function ($item) use ($urutanHari) {
                    $hariOrder = $urutanHari[$item->hari] ?? 99;
                    $jamOrder  = $this->formatJam($item->jam_mulai);
                    return sprintf('%02d-%s', $hariOrder, $jamOrder);
                })
                ->values();

            $formattedJadwal = $jadwal->map(function ($item) {
                $qrActive = method_exists($item, 'isQrActive')
                    ? (bool) $item->isQrActive()
                    : (bool) ($item->qr_active ?? false);

                $qrExpiredAt = null;
                if (!empty($item->qr_expired_at)) {
                    $qrExpiredAt = $item->qr_expired_at instanceof \DateTimeInterface
                        ? $item->qr_expired_at->toDateTimeString()
                        : (string) $item->qr_expired_at;
                }

                return [
                    'id'          => $item->id,
                    'hari'        => $item->hari,
                    'jam_mulai'   => $this->formatJam($item->jam_mulai),
                    'jam_selesai' => $this->formatJam($item->jam_selesai),
                    'mapel' => [
                        'id'   => $item->mapel?->id,
                        'nama' => $item->mapel?->nama ?? $item->mapel?->nama_mapel ?? 'Tidak ada mapel',
                    ],
                    'kelas' => [
                        'id'   => $item->kelas?->id,
                        'nama' => $item->kelas?->nama_kelas ?? $item->kelas?->nama ?? '-',
                    ],
                    'qr_active'     => $qrActive,
                    'qr_url'        => $item->qr_url ?? null,
                    'qr_expired_at' => $qrExpiredAt,
                ];
            });

            return response()->json([
                'success' => true,
                'data'    => $formattedJadwal,
            ], 200);
        } catch (\Throwable $e) {
            Log::error('API Jadwal Error: ' . $e->getMessage(), [
                'kelas_id' => $kelasId,
                'trace'    => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data jadwal.',
                'error'   => $e->getMessage(),
                'data'    => [],
            ], 500);
        }
    }
}