@extends('layouts.template-dashboard')

@section('title', 'Vote')

@section('content')

<style>
    #preview {
        width: 300px;
        height: 300px;
        object-fit: cover;
    }
</style>

<div class="d-flex align-items-center flex-column" style="min-height: 80vh;">
    <div id="alert-container" class="mt-3 w-100 px-3"></div>

    <!-- Dropdown untuk pilih kamera -->
    <select id="cameraSelect" class="form-select w-75 mb-3"></select>

    <!-- Video preview -->
    <video id="preview"
        class="border rounded shadow"
        playsinline
        autoplay
        muted>
    </video>

    <!-- Tombol agar iOS bisa start kamera -->
    <button id="startScan" class="btn btn-primary mt-3">
        Mulai Scan
    </button>
</div>

<script>
    let scanner = new Instascan.Scanner({
        video: document.getElementById('preview'),
        mirror: false
    });

    // Listener ketika QR berhasil discan
    scanner.addListener('scan', function(content) {
        let id = content.trim();
        window.location.href = '/vote/' + id;
    });

    let cameras = [];

    // Fungsi untuk inisialisasi kamera
    function initCameras() {
        Instascan.Camera.getCameras().then(function(foundCameras) {
            if (foundCameras.length > 0) {
                cameras = foundCameras;

                let cameraSelect = document.getElementById('cameraSelect');
                cameraSelect.innerHTML = '';

                // Isi dropdown
                cameras.forEach((cam, i) => {
                    let option = document.createElement('option');
                    option.value = i;
                    option.text = cam.name || `Kamera ${i + 1}`;
                    cameraSelect.appendChild(option);
                });

                // Cari kamera belakang kalau ada
                let backCam = cameras.find(cam => cam.name.toLowerCase().includes('back')) || cameras[0];
                scanner.start(backCam);

                // Event kalau user ganti kamera
                cameraSelect.addEventListener('change', function() {
                    let camIndex = parseInt(this.value);
                    if (cameras[camIndex]) {
                        scanner.start(cameras[camIndex]);
                    }
                });
            } else {
                console.error('Tidak ada kamera ditemukan.');
                alert('Kamera tidak ditemukan.');
            }
        }).catch(function(e) {
            console.error(e);
            alert('Gagal mengakses kamera: ' + e);
        });
    }

    // Safari iOS butuh interaksi user dulu sebelum bisa start kamera
    document.getElementById('startScan').addEventListener('click', () => {
        initCameras();
    });
</script>
@endsection