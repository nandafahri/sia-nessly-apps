@extends('admin.layouts.app')

@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 font-weight-bold">QR Control Panel</h1>
        <p class="mb-0 text-muted small">Generate kode QR absensi manual berdasarkan mata pelajaran, kelas, dan jam pelajaran.</p>
    </div>
</div>

{{-- CARD FORM GENERATE QR --}}
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-qrcode mr-1"></i> Generate QR Manual
        </h6>
    </div>

    <div class="card-body">
        <div class="row">
            {{-- Mata Pelajaran --}}
            <div class="col-lg-3 col-md-6">
                <div class="form-group mb-lg-0">
                    <label for="mapel_id" class="font-weight-semibold text-gray-700 small">
                        Mata Pelajaran <span class="text-danger">*</span>
                    </label>
                    <select id="mapel_id" class="form-control">
                        <option value="">-- Pilih Mapel --</option>
                        @foreach($mapels as $m)
                            <option value="{{ $m->id }}">{{ $m->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Kelas --}}
            <div class="col-lg-3 col-md-6">
                <div class="form-group mb-lg-0">
                    <label for="kelas_id" class="font-weight-semibold text-gray-700 small">
                        Kelas <span class="text-danger">*</span>
                    </label>
                    <select id="kelas_id" class="form-control">
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Jam Mulai --}}
            <div class="col-lg-2 col-md-4">
                <div class="form-group mb-lg-0">
                    <label for="jam_mulai" class="font-weight-semibold text-gray-700 small">
                        Jam Mulai <span class="text-danger">*</span>
                    </label>
                    <input type="time" id="jam_mulai" class="form-control">
                </div>
            </div>

            {{-- Jam Selesai --}}
            <div class="col-lg-2 col-md-4">
                <div class="form-group mb-lg-0">
                    <label for="jam_selesai" class="font-weight-semibold text-gray-700 small">
                        Jam Selesai <span class="text-danger">*</span>
                    </label>
                    <input type="time" id="jam_selesai" class="form-control">
                </div>
            </div>

            {{-- Tombol Generate --}}
            <div class="col-lg-2 col-md-4 d-flex align-items-end">
                <button type="button" id="btnGenerate" class="btn btn-primary w-100 shadow-sm">
                    <i class="fas fa-magic mr-1"></i> Generate QR
                </button>
            </div>
        </div>
    </div>
</div>

{{-- LOADING SPINNER --}}
<div id="loading" class="card shadow mb-4" style="display: none;">
    <div class="card-body text-center py-5">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
            <span class="sr-only">Loading...</span>
        </div>
        <p class="mt-3 mb-0 text-muted font-weight-semibold">Sedang membuat QR Code...</p>
    </div>
</div>

{{-- HASIL QR CODE --}}
<div id="qrResult" class="card shadow mb-4" style="display: none;">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-check-circle text-success mr-1"></i> Hasil QR Code Absensi
        </h6>
        <span id="qrMetaBadge" class="badge badge-info px-3 py-1"></span>
    </div>

    <div class="card-body text-center py-4">
        <div class="d-inline-block p-3 bg-white border rounded shadow-sm mb-3">
            <img id="qrImage" alt="QR Code" class="img-fluid" style="max-width: 240px;" />
        </div>

        <div class="mb-3">
            <span class="small text-muted d-block mb-1">Tautan Presensi:</span>
            <code id="qrUrl" class="px-3 py-1 bg-light border rounded text-primary d-inline-block" style="word-break: break-all;"></code>
        </div>

        <div class="d-flex justify-content-center flex-wrap" style="gap: 8px;">
            <button type="button" id="btnCopyUrl" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-copy mr-1"></i> Copy URL
            </button>
            <button type="button" id="btnDownloadPng" class="btn btn-success btn-sm">
                <i class="fas fa-download mr-1"></i> Download PNG
            </button>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .fade-in {
        animation: fadeIn 0.45s ease-in-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnGenerate    = document.getElementById('btnGenerate');
    const btnCopyUrl     = document.getElementById('btnCopyUrl');
    const btnDownloadPng = document.getElementById('btnDownloadPng');
    const loadingBox     = document.getElementById('loading');
    const qrResultBox    = document.getElementById('qrResult');
    const qrImage        = document.getElementById('qrImage');
    const qrUrlSpan      = document.getElementById('qrUrl');
    const qrMetaBadge    = document.getElementById('qrMetaBadge');

    // GENERATE QR
    btnGenerate.addEventListener('click', function () {
        const mapelSelect = document.getElementById('mapel_id');
        const kelasSelect = document.getElementById('kelas_id');
        const mapel       = mapelSelect.value;
        const kelas       = kelasSelect.value;
        const mulai       = document.getElementById('jam_mulai').value;
        const selesai     = document.getElementById('jam_selesai').value;

        if (!mapel || !kelas || !mulai || !selesai) {
            Swal.fire({
                icon: 'warning',
                title: 'Data belum lengkap',
                text: 'Semua kolom wajib diisi sebelum membuat QR Code!',
                confirmButtonColor: '#4e73df'
            });
            return;
        }

        if (selesai <= mulai) {
            Swal.fire({
                icon: 'warning',
                title: 'Jam tidak valid',
                text: 'Jam selesai harus lebih akhir dari jam mulai.',
                confirmButtonColor: '#4e73df'
            });
            return;
        }

        btnGenerate.disabled = true;
        btnGenerate.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Generating...';

        const formData = new FormData();
        formData.append('mapel_id', mapel);
        formData.append('kelas_id', kelas);
        formData.append('jam_mulai', mulai);
        formData.append('jam_selesai', selesai);

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

        loadingBox.style.display = 'block';
        qrResultBox.style.display = 'none';
        qrResultBox.classList.remove('fade-in');

        fetch('/admin/generate-qr', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(res => res.json())
        .then(res => {
            loadingBox.style.display = 'none';
            btnGenerate.disabled = false;
            btnGenerate.innerHTML = '<i class="fas fa-magic mr-1"></i> Generate QR';

            if (res.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'QR Berhasil Dibuat!',
                    text: 'QR Code siap dipindai atau diunduh.',
                    timer: 1400,
                    showConfirmButton: false
                });

                const mapelText = mapelSelect.options[mapelSelect.selectedIndex].text;
                const kelasText = kelasSelect.options[kelasSelect.selectedIndex].text;
                qrMetaBadge.textContent = `${kelasText} • ${mapelText} (${mulai} - ${selesai})`;

                qrImage.src = res.qr;
                qrUrlSpan.textContent = res.url;

                qrResultBox.style.display = 'block';
                qrResultBox.classList.add('fade-in');
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Generate QR',
                    text: res.message || 'Periksa kembali data yang dimasukkan.',
                    confirmButtonColor: '#e74a3b'
                });
            }
        })
        .catch(err => {
            loadingBox.style.display = 'none';
            btnGenerate.disabled = false;
            btnGenerate.innerHTML = '<i class="fas fa-magic mr-1"></i> Generate QR';
            console.error(err);

            Swal.fire({
                icon: 'error',
                title: 'Gagal Generate QR',
                text: 'Terjadi masalah koneksi ke server.',
                confirmButtonColor: '#e74a3b'
            });
        });
    });

    // COPY URL
    btnCopyUrl.addEventListener('click', function () {
        const url = qrUrlSpan.textContent;
        if (!url) return;

        navigator.clipboard.writeText(url).then(() => {
            Swal.fire({
                icon: 'success',
                title: 'URL Disalin!',
                text: 'Tautan presensi berhasil disalin ke clipboard.',
                timer: 1300,
                showConfirmButton: false
            });
        });
    });

    // DOWNLOAD PNG
    btnDownloadPng.addEventListener('click', function () {
        if (!qrImage.src) return;

        const kelasSelect = document.getElementById('kelas_id');
        const mapelSelect = document.getElementById('mapel_id');
        const kelasSlug   = (kelasSelect.options[kelasSelect.selectedIndex]?.text || 'kelas').replace(/\s+/g, '_');
        const mapelSlug   = (mapelSelect.options[mapelSelect.selectedIndex]?.text || 'mapel').replace(/\s+/g, '_');
        const fileName    = `QR_${kelasSlug}_${mapelSlug}.png`;

        const canvas = document.createElement('canvas');
        const ctx    = canvas.getContext('2d');
        const img    = new Image();
        img.crossOrigin = 'anonymous';

        img.onload = function () {
            const padding = 24;
            canvas.width  = img.width + padding * 2;
            canvas.height = img.height + padding * 2;

            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            ctx.drawImage(img, padding, padding);

            const link = document.createElement('a');
            link.download = fileName;
            link.href = canvas.toDataURL('image/png');
            link.click();
        };

        img.src = qrImage.src;
    });
});
</script>
@endpush