@extends('layouts.template-dashboard')

@section('title', 'Check In')

@section('content')
<div class="row">
    @foreach ($sessions as $session)
    @php
    $date = \Carbon\Carbon::parse($session->start_time);
    @endphp
    <div class="col-xl-4 col-md-8 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2 pr-3" style="border-right: 2px dashed #ccc;">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            {{ $date->format('d M Y') }}
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $session->name }} | {{ $date->format('H:i') }}</div>
                    </div>
                    <div class="col-auto pl-3">
                        <a href="{{ route('checkin.scan', $session->id) }}" class="btn btn-primary">Scan Ticket</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection