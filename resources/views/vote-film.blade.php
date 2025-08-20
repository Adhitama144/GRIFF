@extends('layouts.template-dashboard')

@section('title', 'Vote Film')

@section('content')
<h1 class="mb-4">The Best Film</h1>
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

@if (!session('success'))
<form action="{{ route('vote.handle') }}" method="post" id="voteForm">
    @csrf
    <!-- input hidden untuk simpan pilihan -->
    <input type="hidden" name="session_id" value="{{ $id }}">
    <input type="hidden" name="film_id" id="filmInput">

    <div class="row g-3 g-md-4">
        @foreach ($films as $film)
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card h-100 film-card"
                data-id="{{ $film->id }}"
                style="cursor: pointer;">
                <img class="card-img-top poster-img"
                    src="{{ $film->poster_url ?? 'https://via.placeholder.com/500x750?text=Poster+Film' }}"
                    alt="Poster {{ $film->title }}">
                <div class="card-body text-center">
                    <h5 class="card-title mb-1">{{ $film->title }}</h5>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <button type="submit" class="btn btn-primary mt-4">Vote</button>
</form>

<style>
    .poster-img {
        height: 260px;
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
@endsection