@extends('layouts.template-dashboard')

@section('title', 'Check In')

@section('content')
<div class="row">
    @foreach ($sessions as $session)
    <div class="col-xl-4 col-md-8 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2 pr-3" style="border-right: 2px dashed #ccc;">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            {{ $session->status }}
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $session->name }}</div>
                    </div>
                    <div class="col-auto pl-3">
                        <a class="btn btn-primary" href="{{ route('vote_qr', $session->id) }}">Donwload QR</a>
                        <a class="btn btn-primary" onclick="copy('{{ $session->id }}')"><span class="fa fa-copy"></span></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
<script>
    function copy(text) {
        navigator.clipboard.writeText("{{ route('vote') }}" + '/' + text);
        alert('Link Copied');
    }
</script>
@endsection