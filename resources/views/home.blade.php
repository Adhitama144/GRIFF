<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>GRIFF Tickets & Voting</title>

    <link rel="shortcut icon" type="image/ico" href="https://yuhlez.com/assets/logo/yuhlezlogo.png">
    <meta name="keywords"
        content="software house tegal, software provider, spasi, creative space, spasi creative space, spasi tegal, sinema pantura, bikin aplikasi tegal, bikin aplikasi, aplikasi tegal, industri kreatif, digital content, software custom, erp, kasir, website tegal, website brbebes, software tegal, tegal, jasa pembuatan website, website murah, custom website, website, web app, yuhlez, solusi bisnis anda">
    <meta name="description" content="The Best Solution For Custom Websites & Web App, Software House Tegal" />
    <meta name="author" content="YUHLEZ" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            /* Palet disesuaikan dari banner */
            --griff-blue: #55B2E9;
            /* biru utama */
            --griff-blue-600: #2B78A9;
            /* biru lebih gelap (heading) */
            --griff-sky: #E9F7FF;
            /* latar terang */
            --griff-pink: #FF5FB3;
            /* aksen pink */
            --griff-pink-700: #E24E9C;
            /* hover pink lebih gelap */
            --griff-ink: #0B2744;
            /* navy gelap untuk teks utama */
            --griff-white: #ffffff;
        }

        /* Scroll Bar */

        ::-webkit-scrollbar {
            width: 5px;
            height: 5px;
            background: transparent;
            -webkit-border-radius: 0;
        }

        ::-webkit-scrollbar:hover {
            width: 5px;
        }

        ::-webkit-scrollbar-thumb {
            background: #E24E9C;
            -webkit-border-radius: 0;
        }

        ::-webkit-scrollbar-thumb:hover,
        ::-webkit-scrollbar-thumb:active {
            background: #E24E9C;
            cursor: pointer;
        }

        body {
            background-color: var(--griff-sky);
            color: var(--griff-ink);
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(180deg, rgba(0, 141, 211, 0.95), rgba(18, 156, 242, 0.85));
            border-bottom: 1px solid rgba(15, 27, 45, .05);
            backdrop-filter: blur(6px);
        }

        .navbar-brand {
            color: var(--griff-blue-600) !important;
            padding: 2px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .nav-link {
            color: var(--griff-white) !important;
            margin-left: 12px;
            border-radius: 0.5rem;
            font-size: 20px;
        }

        .nav-link:hover {
            background-color: var(--griff-pink) !important;
        }

        /* Section Hero */
        .hero {
            background:
                radial-gradient(16px 16px at 20% 20%, rgba(255, 255, 255, .35) 1px, transparent 1px) 0 0/22px 22px,
                linear-gradient(135deg, #74C4F0 0%, #55B2E9 65%, #9EDCFB 100%);
            padding: clamp(2rem, 3vw + 2rem, 5rem) 0;
        }

        .hero h1 {
            font-weight: 900;
            line-height: 1.1;
            color: var(--griff-white);
            text-shadow: 0 2px 0 rgba(11, 39, 68, .15);
        }

        .hero p {
            color: #F6FCFF;
            font-size: 1.1rem;
            max-width: 46ch;
        }

        .btn-accent {
            background: var(--griff-pink);
            color: #122033;
            font-weight: 700;
            padding: .8rem 1.25rem;
            border-radius: .8rem;
            box-shadow: 0 .5rem 1.25rem rgba(226, 78, 156, .25);
        }

        .btn-accent:hover {
            background: var(--griff-pink-700);
            color: #0b1b2d;
        }

        .banner-frame {
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 1.25rem 2.5rem rgba(11, 39, 68, .25);
            border: 3px solid rgba(255, 255, 255, .65);
        }

        /* Section Jadwal */
        .section-title {
            color: var(--griff-blue-600);
            font-weight: 900;
        }

        .card-session {
            background: var(--griff-white);
            border: 1px solid rgba(15, 27, 45, .08);
            border-radius: 1rem;
            overflow: hidden;
            transition: transform .25s ease, box-shadow .25s ease;
            box-shadow: 0 .75rem 1.5rem rgba(11, 39, 68, .08);
        }

        .card-session:hover {
            transform: translateY(-4px);
            box-shadow: 0 1.25rem 2rem rgba(11, 39, 68, .15);
        }

        .session-meta {
            font-size: 1rem;
            color: #10283F;
        }

        .badge-date {
            background: var(--griff-pink);
            color: #10283F;
            font-weight: 800;
            border-radius: .5rem;
        }

        .btn-light {
            margin-left: 12px;
            background-color: var(--griff-pink);
            border-color: var(--griff-pink);
            color: #fff;
        }

        @media all and (max-width: 992px) {
            .btn-light {
                margin: 20px 10px;
            }
        }

        /* Bar latar pink */
        .griff-ticker {
            background: var(--griff-blue-600);
            color: #fff;
            font-weight: 700;
            overflow: hidden;
            border-bottom: 1px solid rgba(0, 0, 0, .06);
        }

        /* Viewport & animasi marquee */
        .ticker-viewport {
            max-width: 100%;
            white-space: nowrap;
        }

        .ticker-marquee {
            padding: .6rem 1rem;
            min-width: 200%;
            /* mulai dari kanan, geser ke kiri */
            animation: griffTicker 28s linear infinite;
        }

        .griff-ticker:hover .ticker-marquee {
            animation-play-state: paused;
            /* pause saat hover */
        }

        @keyframes griffTicker {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }

            /* karena konten diduplikasi */
        }

        /*--------------------------------------------------------------
# Sponsor Slider Section
--------------------------------------------------------------*/

        /* Variabel untuk kustomisasi yang mudah */
        :root {
            /* Pengaturan untuk Mobile (Default) */
            --logo-height-mobile: 40px;
            --logo-margin-mobile: 1.25rem;
            /* setara mx-4 di Bootstrap */
            --logo-avg-width-mobile: 100px;
            /* Perkiraan lebar rata-rata logo di mobile */

            /* Pengaturan untuk Desktop */
            --logo-height-desktop: 60px;
            --logo-margin-desktop: 2.5rem;
            /* setara mx-5 di Bootstrap */
            --logo-avg-width-desktop: 150px;
            /* Perkiraan lebar rata-rata logo di desktop */

            /* Durasi animasi */
            --animation-duration: 35s;
        }

        /* Kontainer utama slider */
        .sponsor-slider {
            overflow: hidden;
            position: relative;
            width: 100%;
        }

        /* Animasi scroll tidak berubah */
        @keyframes scroll {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        /* Track yang bergerak */
        .sponsor-track {
            /* Total gambar (asli + duplikat), misal 6 asli + 6 duplikat = 12 */
            /* GANTI ANGKA 12 JIKA JUMLAH LOGO ANDA BERBEDA */
            --total-logos: 12;

            /* Kalkulasi lebar track untuk mobile */
            width: calc((var(--logo-avg-width-mobile) + (var(--logo-margin-mobile) * 2)) * var(--total-logos));

            animation: scroll var(--animation-duration) linear infinite;
        }

        .sponsor-track:hover {
            animation-play-state: paused;
        }

        /* Setiap item di dalam slider */
        .slide-item {
            /* Mengatur jarak antar logo menggunakan padding */
            padding: 0 var(--logo-margin-mobile);
            flex-shrink: 0;
            /* Mencegah item menyusut */
        }

        .slide-item img {
            height: var(--logo-height-mobile);
            width: auto;
            transition: all 0.3s ease;
        }

        .slide-item img:hover {
            transform: scale(1.1);
        }

        /* Penyesuaian untuk layar lebih besar (Desktop) */
        /* Bootstrap breakpoint untuk medium (md) adalah 768px */
        @media (min-width: 768px) {
            .sponsor-track {
                /* Kalkulasi ulang lebar track untuk desktop */
                width: calc((var(--logo-avg-width-desktop) + (var(--logo-margin-desktop) * 2)) * var(--total-logos));
            }

            .slide-item {
                padding: 0 var(--logo-margin-desktop);
            }

            .slide-item img {
                height: var(--logo-height-desktop);
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="img/logo.png" style="width: 100px;" alt="">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div id="nav" class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="#">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#jadwal">Jadwal</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
                    @if(Auth::check())
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-lg btn-light" href="{{ route('dashboard') }}"><B>Dashboard</B></a>
                    </li>
                    @else
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-lg btn-light me-2" href="{{ route('login') }}"><B>Login</B></a>
                        <a class="btn btn-lg btn-outline-light" href="{{ route('register') }}"><b>Register</b></a>
                    </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- RUNNING TEXT / INFO BAR -->
    <div class="griff-ticker" aria-label="Pengumuman GRIFF">
        <div class="ticker-viewport">
            <div class="ticker-marquee d-flex align-items-center">
                <i class="bi bi-megaphone-fill me-2"></i>
                <span>
                    Open Call GRIFF 2025 &ensp; | &ensp; Pendaftaran 29 Juli s/d 25 Agustus 2025 &ensp; | &ensp; Total
                    Hadiah 23 Juta &ensp; | &ensp; Narahubung: Didi 0898-448-4000 &ensp; | &ensp; Formulir:
                    bit.ly/formpendaftaranGRIFF2025
                </span>
                <!-- duplikasi teks supaya pergerakan terasa kontinu -->
                <span class="ms-5">
                    Open Call GRIFF 2025 &ensp;| &ensp; Pendaftaran 29 Juli s/d 25 Agustus 2025 &ensp; | &ensp; Total
                    Hadiah 23 Juta &ensp; | &ensp; Narahubung: Didi 0898-448-4000 &ensp; | &ensp; Formulir:
                    bit.ly/formpendaftaranGRIFF2025
                </span>
            </div>
        </div>
    </div>

    <!-- SECTION 1: Hero 2 kolom -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center g-4 mt-md-3 mb-md-5">
                <!-- Kiri: Judul + Tagline + CTA -->
                <div class="col-lg-5 order-2 order-lg-1">
                    <h1 class="display-3 mb-3">
                        Gempur Rokok Ilegal Film Festival 2025
                    </h1>
                    <a class="btn btn-accent btn-lg text-white" href="#jadwal">Pilih Jadwal &amp; Pilih Sesi</a>
                </div>

                <!-- Kanan: Banner -->
                <div class="col-lg-7 order-1 order-lg-2">
                    <div class="banner-frame">
                        <!-- Ganti src di bawah dengan path file banner kamu -->
                        <img src="img/banner.jpg" class="w-100 d-block" alt="Banner GRIFF">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="sponsor-slider py-4 bg-light">
        <div class="sponsor-track d-flex align-items-center">
            <div class="slide-item">
                <img src="img/sponsor/diskominfo.png" alt="Diskominfo Kota Tegal">
            </div>
            <div class="slide-item">
                <img src="img/sponsor/kota-tegal.png" alt="Kota Tegal">
            </div>
            <div class="slide-item">
                <img src="img/sponsor/bea-cukai.png" alt="Bea Cukai">
            </div>
            <div class="slide-item">
                <img src="img/sponsor/80.png" alt="80Th Merdeka">
            </div>
            <div class="slide-item">
                <img src="img/sponsor/sinema-pantura.png" alt="Sinema Pantura">
            </div>
            <div class="slide-item">
                <img src="img/sponsor/yuhlez.png" alt="Yuhlez Software House">
            </div>
            <div class="slide-item">
                <img src="img/sponsor/spasi.png" alt="Spasi Creative Space">
            </div>
            <div class="slide-item">
                <img src="img/sponsor/diskominfo.png" alt="Diskominfo Kota Tegal">
            </div>
            <div class="slide-item">
                <img src="img/sponsor/kota-tegal.png" alt="Kota Tegal">
            </div>
            <div class="slide-item">
                <img src="img/sponsor/bea-cukai.png" alt="Bea Cukai">
            </div>
            <div class="slide-item">
                <img src="img/sponsor/80.png" alt="80Th Merdeka">
            </div>
            <div class="slide-item">
                <img src="img/sponsor/sinema-pantura.png" alt="Sinema Pantura">
            </div>
            <div class="slide-item">
                <img src="img/sponsor/yuhlez.png" alt="Yuhlez Software House">
            </div>
            <div class="slide-item">
                <img src="img/sponsor/spasi.png" alt="Spasi Creative Space">
            </div>
        </div>
    </div>

    <!-- SECTION 2: Jadwal Sesi -->
    <section id="jadwal" class="py-4">
        <div class="container">
            <div class="d-flex align-items-end justify-content-between mb-4">
                <h2 class="section-title mb-0">Jadwal Sesi Pemutaran Film</h2>
                <!-- opsional filter/sort di masa depan -->
            </div>

            <div class="row g-4">
                @foreach ($session as $item)
                <div class="col-md-6 col-lg-4">
                    <div class="card-session h-100">
                        <img src="{{ $item->poster_url }}" class="w-100" alt="{{ $item->name }}">
                        <div class="p-3 p-md-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h4 class="mb-0 fw-bold">{{ $item->name }}</h4>
                                <span class="badge badge-date px-3 py-2 text-white">{{ $item->date }}</span>
                            </div>
                            <p class="session-meta mt-3">
                                Lokasi: {{ $item->location }} <br>
                                Jam: {{ $item->time }} WIB
                            </p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="text-end">
                                    <h5>Cinema: {{ $item->room }}</h5>
                                </span>
                                <span class="text-end">
                                    <h5>Total Kursi: {{ $item->qty }}</h5>
                                </span>
                            </div>
                            <a href="{{ route('session.detail', ['id' => $item->id]) }}" class="btn btn-accent text-white w-100 mb-2">Pesan Tiket</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- SECTION: Contact Us (Full Width) -->
    <section id="kontak" class="py-5">
        <div class="container">
            <div class="row g-4 align-items-stretch">

                <!-- Info & Peta -->
                <div class="col-lg-12">
                    <div class="h-100 p-4 p-lg-5 rounded-4 shadow-sm"
                        style="background: linear-gradient(135deg, #74C4F0 0%, #55B2E9 65%, #9EDCFB 100%)">
                        <h2 class="section-title text-white mb-3">Informasi Kontak</h2>
                        <ul class="list-unstyled mb-4">
                            <li class="text-white mb-2"><strong>Alamat:</strong> Jl. Waru No.11, Mintaragen, Kecamatan
                                Tegal Timur,
                                Kota Tegal 52121</li>
                        </ul>

                        <div class="ratio ratio-21x9 rounded-3 overflow-hidden border border-1 border-light-subtle">
                            <!-- Ganti src berikut bila punya link peta lokasi -->
                            <iframe src="https://www.google.com/maps?q=Kota%20Tegal&output=embed" allowfullscreen=""
                                loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>

                        <div class="mt-4">
                            <a href="https://wa.me/628984484000" class="btn btn-light btn-md me-2">WhatsApp</a>
                            <a href="#" class="btn btn-outline-light btn-md me-2">Instagram</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer singkat -->
    <footer class="py-4">
        <div class="container text-center small text-muted">
            &copy; 2025 <a target="_blank" href="https://yuhlez.com">YUHLEZ Software House</a>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>