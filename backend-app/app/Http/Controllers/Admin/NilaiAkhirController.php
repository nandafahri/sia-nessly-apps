<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NilaiAkhir;

class NilaiAkhirController extends Controller
{
    public function index()
    {
        $nilaiAkhir = NilaiAkhir::with(['siswa', 'mapel'])
            ->orderBy('tahun_ajaran', 'desc')
            ->orderBy('semester')
            ->get();

        return view('admin.nilai_akhir.index', compact('nilaiAkhir'));
    }
public function destroy($id)
{
    $nilai = Nilai::findOrFail($id);

    $siswaId     = $nilai->siswa_id;
    $mapelId     = $nilai->mapel_id;
    $semester    = $nilai->semester;
    $tahunAjaran = $nilai->tahun_ajaran;

    $nilai->delete();

    // Cek apakah masih ada sisa nilai (harian / uts / uas) untuk kombinasi yang sama
    $sisaNilai = Nilai::where('siswa_id', $siswaId)
        ->where('mapel_id', $mapelId)
        ->where('semester', $semester)
        ->where('tahun_ajaran', $tahunAjaran)
        ->get();

    if ($sisaNilai->isEmpty()) {
        // Jika sudah tidak ada komponen nilai tersisa, hapus baris di nilai_akhirs
        \App\Models\NilaiAkhir::where('siswa_id', $siswaId)
            ->where('mapel_id', $mapelId)
            ->where('semester', $semester)
            ->where('tahun_ajaran', $tahunAjaran)
            ->delete();
    } else {
        // Jika masih ada komponen lain, hitung ulang nilai akhirnya
        $harian = (float) ($sisaNilai->firstWhere('jenis_nilai', 'harian')->nilai_angka ?? 0);
        $uts    = (float) ($sisaNilai->firstWhere('jenis_nilai', 'uts')->nilai_angka ?? 0);
        $uas    = (float) ($sisaNilai->firstWhere('jenis_nilai', 'uas')->nilai_angka ?? 0);

        $nilaiAkhir = round(($harian * 0.4) + ($uts * 0.3) + ($uas * 0.3), 2);
        $huruf = $nilaiAkhir >= 90 ? 'A' : ($nilaiAkhir >= 80 ? 'B' : ($nilaiAkhir >= 75 ? 'C' : 'D'));

        \App\Models\NilaiAkhir::where('siswa_id', $siswaId)
            ->where('mapel_id', $mapelId)
            ->where('semester', $semester)
            ->where('tahun_ajaran', $tahunAjaran)
            ->update([
                'nilai_harian' => $harian,
                'nilai_uts'    => $uts,
                'nilai_uas'    => $uas,
                'nilai_akhir'  => $nilaiAkhir,
                'nilai_huruf'  => $huruf,
            ]);
    }

    return redirect()->route('admin.nilai.index')->with('success', 'Data nilai berhasil dihapus!');
}
}
