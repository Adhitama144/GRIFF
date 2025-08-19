@extends('layouts.template-dashboard')

@section('title', 'Ticket')

@section('content')
<!-- Modal qr -->
<div class="modal fade" id="QRModal" tabindex="-1" role="dialog" aria-labelledby="QRModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="QRModalLabel">Ticket QR</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body d-flex justify-content-center align-items-center" id="QRModalBody"></div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end">
    <a href="{{ url('/#jadwal') }}" class="btn btn-primary">Buy Ticket</a>
</div>

<div class="row mt-4">
    @foreach ($tickets as $ticket)
    @php
    $date = \Carbon\Carbon::parse($ticket->session->start_time);

    $qr = QrCode::size(400)->generate($ticket->qr_code);
    $qrBase64 = base64_encode($qr);
    @endphp
    <div class="col-xl-4 col-md-8 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2 pr-3" style="border-right: 2px dashed #ccc;">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            {{ $date->format('d F Y') }} | {{ $date->format('H:i') }}
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $ticket->session->name }}</div>
                    </div>
                    <div class="col-auto pl-3">
                        <button
                            class="btn btn-primary"
                            data-toggle="modal"
                            data-target="#QRModal"
                            data-qr="{{ $qrBase64 }}">
                            Show QR
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<script>
    $(document).on('click', '[data-target="#QRModal"]', function() {
        let qrBase64 = $(this).data('qr');
        let qrSvg = atob(qrBase64);
        $('#QRModalBody').html(qrSvg);
    });
</script>
@endsection