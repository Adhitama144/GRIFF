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

    <video id="preview" class="border rounded shadow"></video>
</div>

<script>
    let scanner = new Instascan.Scanner({
        video: document.getElementById('preview'),
        mirror: false
    });

    scanner.addListener('scan', function(content) {
        let id = content.trim();
        window.location.href = '/vote/' + id;
    });

    Instascan.Camera.getCameras().then(function(cameras) {
        if (cameras.length > 0) {
            let cameraSelect = document.getElementById('cameraSelect');

            // isi dropdown dengan daftar kamera
            cameras.forEach((cam, i) => {
                let option = document.createElement('option');
                option.value = i;
                option.text = cam.name || `Kamera ${i + 1}`;
                cameraSelect.appendChild(option);
            });

            // start kamera default (pertama)
            scanner.start(cameras[0]);

            // kalau user ganti kamera
            cameraSelect.addEventListener('change', function() {
                let camIndex = parseInt(this.value);
                if (cameras[camIndex]) {
                    scanner.start(cameras[camIndex]);
                }
            });
        } else {
            console.error('Tidak ada kamera ditemukan.');
        }
    }).catch(function(e) {
        console.error(e);
    });
</script>
@endsection