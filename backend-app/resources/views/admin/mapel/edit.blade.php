@extends('admin.layouts.app')

@section('content')

<h1 class="h3 mb-4 text-gray-800">Edit Mata Pelajaran</h1>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Form Edit Mata Pelajaran</h6>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.mapel.update', $mapel->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- NAMA MAPEL --}}
            <div class="form-group">
                <label for="nama">Nama Mata Pelajaran <span class="text-danger">*</span></label>
                <input
                    type="text"
                    name="nama"
                    id="nama"
                    class="form-control @error('nama') is-invalid @enderror"
                    placeholder="Contoh: Matematika"
                    value="{{ old('nama', $mapel->nama) }}"
                    required
                >
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- GURU PENGAJAR --}}
            <div class="form-group">
                <label for="guru_id">Guru Pengajar</label>
                <select
                    name="guru_id"
                    id="guru_id"
                    class="form-control @error('guru_id') is-invalid @enderror"
                >
                    <option value="">-- Pilih Guru Pengajar --</option>
                    @foreach ($gurus as $guru)
                        <option value="{{ $guru->id }}" {{ old('guru_id', $mapel->guru_id) == $guru->id ? 'selected' : '' }}>
                            {{ $guru->nama }} {{ $guru->nip ? '(' . $guru->nip . ')' : '' }}
                        </option>
                    @endforeach
                </select>
                @error('guru_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Update
                </button>
                <a href="{{ route('admin.mapel.index') }}" class="btn btn-secondary ml-1">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection