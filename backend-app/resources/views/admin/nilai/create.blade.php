@extends('admin.layouts.app')

@section('content')

<h1 class="h3 mb-4 text-gray-800">Input Nilai Siswa</h1>

{{-- ALERT ERROR VALIDASI --}}
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Gagal menyimpan nilai!</strong> Periksa kembali isian di bawah:
        <ul class="mb-0 mt-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Form Input Nilai</h6>
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route('admin.nilai.store') }}">
            @csrf

            {{-- Siswa --}}
            <div class="form-group">
                <label for="siswa_id">Siswa <span class="text-danger">*</span></label>
                <select name="siswa_id"
                        id="siswa_id"
                        class="form-control @error('siswa_id') is-invalid @enderror"
                        required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach ($siswa as $s)
                        <option value="{{ $s->id }}" {{ old('siswa_id') == $s->id ? 'selected' : '' }}>
                            {{ $s->nama }} {{ $s->nisn ? '(' . $s->nisn . ')' : '' }}
                        </option>
                    @endforeach
                </select>
                @error('siswa_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Mapel --}}
            <div class="form-group">
                <label for="mapel_id">Mata Pelajaran <span class="text-danger">*</span></label>
                <select name="mapel_id"
                        id="mapel_id"
                        class="form-control @error('mapel_id') is-invalid @enderror"
                        required>
                    <option value="">-- Pilih Mata Pelajaran --</option>
                    @foreach ($mapel as $m)
                        <option value="{{ $m->id }}" {{ old('mapel_id') == $m->id ? 'selected' : '' }}>
                            {{ $m->nama }}
                        </option>
                    @endforeach
                </select>
                @error('mapel_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                {{-- Jenis Nilai --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="jenis_nilai">Jenis Nilai <span class="text-danger">*</span></label>
                        <select name="jenis_nilai"
                                id="jenis_nilai"
                                class="form-control @error('jenis_nilai') is-invalid @enderror"
                                required>
                            <option value="">-- Pilih Jenis Nilai --</option>
                            <option value="harian" {{ old('jenis_nilai') == 'harian' ? 'selected' : '' }}>Harian</option>
                            <option value="uts" {{ old('jenis_nilai') == 'uts' ? 'selected' : '' }}>UTS</option>
                            <option value="uas" {{ old('jenis_nilai') == 'uas' ? 'selected' : '' }}>UAS</option>
                        </select>
                        @error('jenis_nilai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Semester --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="semester">Semester <span class="text-danger">*</span></label>
                        <select name="semester"
                                id="semester"
                                class="form-control @error('semester') is-invalid @enderror"
                                required>
                            <option value="">-- Pilih Semester --</option>
                            @foreach ($semesters ?? ['Ganjil', 'Genap'] as $s)
                                <option value="{{ $s }}" {{ old('semester') == $s ? 'selected' : '' }}>
                                    {{ $s }}
                                </option>
                            @endforeach
                        </select>
                        @error('semester')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Tahun Ajaran --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="tahun_ajaran">Tahun Ajaran <span class="text-danger">*</span></label>
                        <select name="tahun_ajaran"
                                id="tahun_ajaran"
                                class="form-control @error('tahun_ajaran') is-invalid @enderror"
                                required>
                            <option value="">-- Pilih Tahun Ajaran --</option>
                            @foreach ($tahun_ajaran_list ?? [] as $ta)
                                <option value="{{ $ta }}" {{ old('tahun_ajaran') == $ta ? 'selected' : '' }}>
                                    {{ $ta }}
                                </option>
                            @endforeach
                        </select>
                        @error('tahun_ajaran')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                {{-- Nilai Angka --}}
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nilai_angka">Nilai Angka <span class="text-danger">*</span></label>
                        <input type="number"
                               name="nilai_angka"
                               id="nilai_angka"
                               class="form-control @error('nilai_angka') is-invalid @enderror"
                               value="{{ old('nilai_angka') }}"
                               min="0"
                               max="100"
                               step="any"
                               placeholder="0 - 100"
                               required>
                        @error('nilai_angka')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Nilai Huruf --}}
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nilai_huruf">Nilai Huruf <span class="text-danger">*</span></label>
                        <input type="text"
                               name="nilai_huruf"
                               id="nilai_huruf"
                               class="form-control @error('nilai_huruf') is-invalid @enderror"
                               value="{{ old('nilai_huruf') }}"
                               maxlength="5"
                               placeholder="Otomatis terisi (A / B / C / D)"
                               required>
                        @error('nilai_huruf')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Terisi otomatis dari nilai angka, tetap dapat diubah manual.</small>
                    </div>
                </div>
            </div>

            {{-- Keterangan --}}
            <div class="form-group">
                <label for="keterangan">Keterangan</label>
                <textarea name="keterangan"
                          id="keterangan"
                          class="form-control @error('keterangan') is-invalid @enderror"
                          rows="3"
                          placeholder="Catatan tambahan (opsional)">{{ old('keterangan') }}</textarea>
                @error('keterangan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- ACTION --}}
            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('admin.nilai.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times mr-1"></i> Batal
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Simpan Nilai
                </button>
            </div>

        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const nilaiAngka = document.getElementById('nilai_angka');
    const nilaiHuruf = document.getElementById('nilai_huruf');

    if (nilaiAngka && nilaiHuruf) {
        nilaiAngka.addEventListener('input', function () {
            const skor = parseFloat(this.value);
            if (isNaN(skor)) {
                nilaiHuruf.value = '';
                return;
            }

            if (skor >= 90) {
                nilaiHuruf.value = 'A';
            } else if (skor >= 80) {
                nilaiHuruf.value = 'B';
            } else if (skor >= 75) {
                nilaiHuruf.value = 'C';
            } else {
                nilaiHuruf.value = 'D';
            }
        });
    }
});
</script>
@endpush