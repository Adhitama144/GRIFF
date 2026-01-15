@extends('layouts.template-dashboard')

@section('title', 'Dashboard')

@section('content')
@if (session('success'))
<div class="mb-3 alert alert-success">
    {{ session('success') }}
</div>
@endif
<h1>Hello {{ Auth::user()->name }}</h1>
<div class="row mt-3">
    <div class="col-xl-3 col-md-6 mb-4" onclick="window.location=`{{ route('ticket') }}`" style="cursor: pointer;">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            My Tickets</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $mytotaltickets }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-ticket-alt fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection