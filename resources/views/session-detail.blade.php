<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>GRIFF Tickets & Voting</title>

    <link rel="shortcut icon" type="image/ico" href="/img/yuhlezlogo.png">
    <meta name="keywords"
        content="software house tegal, software provider, spasi, creative space, spasi creative space, spasi tegal, sinema pantura, bikin aplikasi tegal, bikin aplikasi, aplikasi tegal, industri kreatif, digital content, software custom, erp, kasir, website tegal, website brbebes, software tegal, tegal, jasa pembuatan website, website murah, custom website, website, web app, yuhlez, solusi bisnis anda">
    <meta name="description" content="The Best Solution For Custom Websites & Web App, Software House Tegal" />
    <meta name="author" content="YUHLEZ" />
    <link href="/vendor/bootstrap-5.3.7/css/bootstrap.min.css" rel="stylesheet">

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
            border-radius: 0.5rem;
            margin-left: 12px;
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
            border: none;
            font-weight: 700;
            padding: .8rem 1.25rem;
            border-radius: .5rem;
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

        /* SECTION 1: Banner sesi */
        .session-hero {
            background:
                radial-gradient(16px 16px at 10% 15%, rgba(255, 255, 255, .30) 1px, transparent 1px) 0 0/22px 22px,
                linear-gradient(135deg, #74C4F0 0%, var(--griff-blue) 55%, #9EDCFB 100%);
            padding: 2rem 0 2.5rem;
        }

        /* Card list film */
        .film-card {
            border: 1px solid rgba(15, 27, 45, .08);
            border-radius: 1rem;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 .75rem 1.5rem rgba(11, 39, 68, .08);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .film-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 1rem 1.75rem rgba(11, 39, 68, .13);
        }

        .film-poster {
            width: 100%;
            /* height: 100%; */
            aspect-ratio: 2/3;
            object-fit: cover;
            border-radius: .25rem;
        }

        .meta-pill {
            background: rgba(85, 178, 233, .12);
            color: var(--griff-blue-600);
            font-weight: 600;
            border-radius: 999px;
            padding: .35rem .6rem;
            font-size: .85rem;
        }

        /* Sticky CTA (kanan) */
        .sticky-cta.sticky-lg-top {
            top: 84px;
            z-index: 5;
        }

        /* offset dari navbar */
        .cta-card {
            border: 1px solid rgba(15, 27, 45, .08);
            border-radius: 1rem;
            background: #fff;
            box-shadow: 0 .9rem 1.8rem rgba(11, 39, 68, .12);
        }

        .price-free {
            background: var(--griff-ink);
            font-weight: 900;
            display: inline-block;
            padding: .35rem .65rem;
            border-radius: .5rem;
        }
    </style>
</head>

<body>
    @if (session('error'))
    <div class="modal fade show" id="ErrorBuyTicketModal" tabindex="-1" role="dialog" aria-labelledby="ErrorBuyTicketModal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="d-flex align-items-center justify-content-between modal-header">
                    <h5 class="modal-title text-danger" id="ErrorBuyTicketModal">Gagal Pesan Tiket</h5>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <p>{{ session('error') }}</p>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var myModal = new bootstrap.Modal(document.getElementById('ErrorBuyTicketModal'));
            myModal.show();
        });
    </script>
    @endif

    <div class="modal fade" id="BuyTicketModal" tabindex="-1" role="dialog" aria-labelledby="BuyTicketModal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="d-flex align-items-center justify-content-between modal-header">
                    <h5 class="modal-title" id="BuyTicketModal">Pesan Tiket</h5>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <p>Apakah kamu yakin ingin membeli tiket ini?</p>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
                    <form action="{{ route('buy.ticket') }}" method="post">
                        @csrf
                        <input type="hidden" name="id" id="id" value="{{ $session->id }}">
                        <button class="btn btn-primary text-white" type="submit">Pesan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="/img/logo.png" style="width: 100px;" alt="" loading="lazy">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div id="nav" class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="{{ url('/#beranda') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/#jadwal') }}">Jadwal</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/#kontak') }}">Kontak</a></li>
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

    <!-- ================== SECTION 1: Banner/Image Sesi ================== -->
    <section class="session-hero">
        <div class="container">
            <div class="ratio ratio-21x9 rounded-4 overflow-hidden shadow">
                <img src="{{ $session->poster_url }}" alt="Banner Sesi" class="w-100 h-100 object-fit-cover" loading="lazy">
            </div>
        </div>
    </section>

    <!-- ================== SECTION 2: Konten 2 Kolom ================== -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <!-- ===== KIRI: List Film (col-lg-8) ===== -->
                <div class="col-lg-8">
                    <div class="vstack gap-4">
                        <!-- Film Item 1 -->
                        @foreach($films as $film)
                        <article class="film-card p-3 p-md-4">
                            <div class="row g-3 g-md-4">
                                <div class="col-md-4 col-lg-3">
                                    <img src="{{ $film->poster_url }}" class="film-poster" alt="{{ $film->title }}" loading="lazy">
                                </div>
                                <div class="col-md-8 col-lg-9">
                                    <h4 class="mb-2 fw-bold" style="color:var(--griff-blue-600)">{{ $film->title }}</h4>
                                    <div class="mb-2">
                                        {!! $film->description !!}
                                    </div>
                                    <a href="{{ $film->trailer_url }}" target="_blank" class="btn btn-outline-primary">
                                        <i class="bi bi-play-circle"></i> Tonton Trailer
                                    </a>
                                </div>
                            </div>
                        </article>
                        @endforeach
                    </div>
                </div>

                <!-- ===== KANAN: Sticky Rightbar CTA (col-lg-4) ===== -->
                <div class="col-lg-4">
                    <aside class="sticky-lg-top sticky-cta">
                        <div class="cta-card p-4">
                            <h5 class="fw-bold mb-2" style="color:var(--griff-blue-600)">Pesan Tiket {{ $session->name }}</h5>
                            <p class="mb-3 text-secondary">
                                <b>GRIFF - {{ $session->name }}: Pemutaran & Voting</b> <br>
                                Location: {{ $session->location }} <br>
                                Date: {{ $session->date }}<br>
                                Time: {{ $session->time }} WIB<br>
                                Cinema: {{ $session->room }}
                            </p>


                            <form>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-start">
                                        <label class="form-label">Total Tickets</label>
                                        <h5 class="mt-0">{{ $jumlahKursi }}</h5>
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-start">
                                        <label class="form-label">Tickets Available</label>
                                        <h5 class="mt-0">{{ $available }}</h5>
                                    </span>
                                    <span class="price-free text-white">GRATIS</span>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Jumlah Tiket</label>
                                    <input type="number" class="form-control" value="1" min="1" max="1" readonly="true">
                                    <div class="form-text">Maksimal 1 tiket per akun. <br>
                                        Voting dibuka setelah check-in di gate.</div>
                                </div>

                                @if($ready)
                                <button type="button" class="btn btn-accent text-white w-100" data-bs-toggle="modal" data-bs-target="#BuyTicketModal">
                                    Pesan Tiket
                                </button>
                                @else
                                <button type="button" class="btn btn-secondary text-white w-100" disabled>
                                    Tiket Habis
                                </button>
                                @endif
                            </form>

                            <div class="d-grid gap-2 mt-2">
                                <a href="#aturan" class="btn btn-outline-secondary btn-sm"><i
                                        class="bi bi-info-circle"></i> Aturan Tiket</a>
                                <a href="#faq" class="btn btn-outline-secondary btn-sm"><i
                                        class="bi bi-question-circle"></i> FAQ</a>
                            </div>
                        </div>
                    </aside>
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

    <script src="/vendor/bootstrap-5.3.7/js/bootstrap.bundle.min.js"></script>
</body>

</html>