<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="shortcut icon" type="image/ico" href="https://yuhlez.com/assets/logo/yuhlezlogo.png">
    <meta name="keywords"
        content="software house tegal, software provider, spasi, creative space, spasi creative space, spasi tegal, sinema pantura, bikin aplikasi tegal, bikin aplikasi, aplikasi tegal, industri kreatif, digital content, software custom, erp, kasir, website tegal, website brbebes, software tegal, tegal, jasa pembuatan website, website murah, custom website, website, web app, yuhlez, solusi bisnis anda">
    <meta name="description" content="The Best Solution For Custom Websites & Web App, Software House Tegal" />
    <meta name="author" content="YUHLEZ" />
    <title>GRIFF - Vote Film</title>
    @include('layouts.script_js_css')
</head>

<body id="page-top">
    <!-- Page Wrapper -->
    <div id="wrapper">
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
                <!-- Begin Page Content -->
                <div class="container-fluid mt-4" style="margin-bottom: 6rem;">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h1>Vote Film</h1>
                        <a href="{{ route('vote') }}" class="btn btn-primary"><i class="fas fa-arrow-left"></i> Back</a>
                    </div>
                    @if (session('success'))
                    <div class="mb-3 alert alert-success">
                        {{ session('success') }}
                    </div>
                    @endif

                    @if (session('error'))
                    <div class="mb-3 alert alert-danger">
                        {{ session('error') }}
                    </div>
                    @endif

                    @if (!session('success') && !session('error'))
                    <form action="{{ route('vote.handle') }}" method="post" id="voteForm">
                        @csrf
                        <!-- input hidden untuk simpan pilihan -->
                        <input type="hidden" name="session_id" value="{{ $id }}">
                        <input type="hidden" name="film_id" id="filmInput">

                        <div class="row g-3 g-md-4">
                            @foreach ($films as $film)
                            <div class="col-12 col-sm-6 col-lg-3 mb-4">
                                <div class="card h-100 film-card"
                                    data-id="{{ $film->id }}"
                                    style="cursor: pointer;">
                                    <img class="card-img-top poster-img"
                                        src="{{ $film->poster_url }}"
                                        alt="Poster {{ $film->title }}"
                                        loading="lazy">
                                    <div class="card-body text-center">
                                        <h5 class="card-title mb-1">{{ $film->title }}</h5>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <div class="fixed-bottom d-flex bg-light p-4" style="box-shadow: 0 -5px 10px rgba(0, 0, 0, 0.2);">
                            <button type="submit" class="btn btn-primary w-100" style="font-size: 24px;"><strong>VOTE</strong></button>
                        </div>
                    </form>

                    <style>
                        .poster-img {
                            width: 100%;
                            height: auto;
                            object-fit: cover;
                        }

                        .film-card {
                            transition: transform .15s ease, box-shadow .15s ease, border-color .15s ease;
                        }

                        .film-card:hover {
                            transform: translateY(-2px);
                            box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15);
                        }

                        .film-card.selected {
                            border: .25rem solid #55B2E9;
                        }
                    </style>

                    <script>
                        document.addEventListener('DOMContentLoaded', () => {
                            const cards = document.querySelectorAll('.film-card');
                            const input = document.getElementById('filmInput');

                            cards.forEach(card => {
                                card.addEventListener('click', () => {
                                    // hapus selected di semua
                                    cards.forEach(c => c.classList.remove('selected'));
                                    // kasih selected ke yg diklik
                                    card.classList.add('selected');
                                    // set value input hidden
                                    input.value = card.dataset.id;
                                });
                            });

                            // validasi: harus pilih film dulu sebelum submit
                            document.getElementById('voteForm').addEventListener('submit', (e) => {
                                if (!input.value) {
                                    e.preventDefault();
                                    alert('Silakan pilih film dulu!');
                                }
                            });
                        });
                    </script>
                    @endif
                </div>
                <!-- /.container-fluid -->
            </div>
            <!-- End of Main Content -->
        </div>
        <!-- End of Content Wrapper -->
    </div>
    <!-- End of Page Wrapper -->
</body>