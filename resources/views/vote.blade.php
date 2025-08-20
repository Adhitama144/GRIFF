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
    <video id="preview" class="border rounded shadow"></video>
</div>

<script>
    let scanner = new Instascan.Scanner({
        video: document.getElementById('preview'),
        mirror: false
    });

    scanner.addListener('scan', function(content) {
        let id = content.trim();

        // reedirect ke halaman vote
        window.location.href = '/vote/' + id;
    });

    Instascan.Camera.getCameras().then(function(cameras) {
        if (cameras.length > 0) {
            // Cari kamera belakang
            let backCamera = cameras.find(cam => cam.name.toLowerCase().includes('back'));

            if (backCamera) {
                // Jika ada kamera belakang, pakai itu
                scanner.start(backCamera);
            } else {
                // Kalau tidak ada, pakai kamera pertama (biasanya depan)
                scanner.start(cameras[0]);
            }
        } else {
            console.error('Tidak ada kamera ditemukan.');
        }
    }).catch(function(e) {
        console.error(e);
    });
</script>
@endsection