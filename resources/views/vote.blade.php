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

    // Saat QR berhasil discan
    scanner.addListener('scan', function(content) {
        let id = content.trim();
        window.location.href = '/vote/' + id;
    });

    let cameras = [];

    async function initCameras() {
        try {
            cameras = await Instascan.Camera.getCameras();

            let cameraSelect = document.getElementById('cameraSelect');
            cameraSelect.innerHTML = '';

            // isi dropdown
            cameras.forEach((cam, i) => {
                let option = document.createElement('option');
                option.value = i;
                option.text = cam.name || `Kamera ${i + 1}`;
                cameraSelect.appendChild(option);
            });

            // default pilih kamera belakang kalau ada
            let backCam = cameras.find(cam => cam.name.toLowerCase().includes('back')) || cameras[0];
            await startCamera(backCam);

            // event ganti kamera
            cameraSelect.addEventListener('change', function() {
                let camIndex = parseInt(this.value);
                if (cameras[camIndex]) {
                    startCamera(cameras[camIndex]);
                }
            });

        } catch (e) {
            console.error(e);
            alert('Gagal mengakses kamera: ' + e);
        }
    }

    async function startCamera(camera) {
        try {
            // Deteksi iPhone Safari
            let isiOS = /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;

            if (isiOS) {
                // Paksa kamera belakang di iOS Safari
                let facingMode = camera.name.toLowerCase().includes('back') ? "environment" : "user";

                let stream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: facingMode
                    }
                });

                scanner.stop(); // stop dulu kalau ada yang jalan
                scanner.video.srcObject = stream;
                scanner.start(); // restart scanner
            } else {
                // selain iOS bisa langsung
                await scanner.start(camera);
            }
        } catch (e) {
            console.error("Gagal start kamera:", e);
            alert("Tidak bisa menyalakan kamera: " + e);
        }
    }

    // Safari iOS butuh interaksi user dulu
    document.getElementById('startScan').addEventListener('click', () => {
        initCameras();
    });
</script>
@endsection