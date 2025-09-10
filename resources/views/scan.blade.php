@extends('layouts.template-dashboard')

@section('title', 'Check In Scan')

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

        split = id.split('/');

        console.log(split);


        let session = '{{ $session->id }}';
        let user = '';


        if (split[0] != session) {
            showAlert('danger', 'Tiket tidak valid!');
            return;
        }

        session = split[0];
        user = split[1];

        fetch(`/check-in/${session}/${user}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error("Check-in gagal");
                }
                return response.json();
            })
            .then(data => {
                showAlert('success', data.message ?? 'Check-in berhasil!');
            })
            .catch(err => {
                showAlert('danger', err.message ?? 'Check-in gagal!');
            });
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

    function showAlert(type, message) {
        let alertBox = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
          ${message}
          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
      `;
        document.getElementById('alert-container').innerHTML = alertBox;
    }
</script>
@endsection