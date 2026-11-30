@extends('siswa.layouts.app')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-900 font-weight-bold">Mata Pelajaran & Guru</h1>
    <span class="badge badge-primary px-3 py-2">Kelas: {{ $namaKelas }}</span>
</div>

<div class="card shadow-sm border-0 rounded-xl">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Guru & Mata Pelajaran yang Diampu</h6>
        <span class="badge badge-pill badge-info">{{ $daftarGuruMapel->count() }} Guru</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>NIP</th>
                        <th>Nama</th>
                        <th>Telepon</th>
                        <th>Mata Pelajaran yang Diampu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($daftarGuruMapel as $idx => $item)
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td class="text-gray-700">{{ $item->nip }}</td>
                            <td class="font-weight-bold text-gray-900">{{ $item->nama_guru }}</td>
                            <td class="text-gray-700">{{ $item->telepon }}</td>
                            <td>
                                @forelse($item->mapel_diampu as $mapel)
                                    <span class="badge badge-primary px-3 py-1 mr-1 mb-1">{{ $mapel }}</span>
                                @empty
                                    <span class="badge badge-light text-muted border px-2 py-1">Belum ada jadwal mapel</span>
                                @endforelse
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Belum ada data guru terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection