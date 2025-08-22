@extends('layouts.template-dashboard')

@section('title', 'Ticket')

@section('content')
<style>
    .timeline {
        position: relative;
        margin-left: 20px;
        padding-left: 20px;
        border-left: 2px solid #dee2e6;
        /* garis vertikal */
    }

    .timeline-item {
        position: relative;
        margin-bottom: 40px;
    }

    .timeline-item::before {
        content: "";
        position: absolute;
        left: -11px;
        /* sesuaikan dengan border */
        top: 0;
        width: 12px;
        height: 12px;
        background-color: #6c757d;
        /* warna titik */
        border-radius: 50%;
        border: 2px solid white;
    }
</style>
<!-- Modal Ticket -->
<div class="modal fade" id="TicketModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ticket Details</h5> <button class="close" type="button" data-dismiss="modal"> <span>&times;</span> </button>
            </div>
            <div class="modal-body">
                <div class="loading-spinner text-center py-4" style="display:none;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mt-2 mb-0">Memuat data...</p>
                </div>

                <form>
                    <div class="form-group">
                        <h3 id="SessionName" class="font-weight-bold text-dark"></h3>

                        <div class="d-flex align-items-center">
                            <i class="fas fa-calendar-alt mr-2 text-dark"></i>
                            <span id="SessionTime" class="text-dark"></span>
                        </div>

                        <hr style="border: none; border-top: 2px dashed #5c5c5cff; width: 100%;">

                        <p id="Name" class="text-dark">{{ Auth::user()->name }}</p>
                        <p id="TicketID" class="text-dark"></p>
                        <p id="SessionLocation" class="text-dark"></p>
                        <div class="d-flex">
                            <p id="SessionRoom" class="text-dark"></p>
                            <span class="mx-2 text-dark">|</span>
                            <p id="TicketSeat" class="text-dark"></p>
                        </div>
                        <div class="d-flex align-items-center justify-content-center">
                            <img src="" alt="qr" id="QrCode" loading="lazy" class="img-fluid">
                        </div>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button class="btn btn-primary" type="button" data-dismiss="modal">Ok</button>
                    </div>
                </form>
            </div>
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
                            data-target="#TicketModal"
                            data-id="{{ $ticket->id }}">
                            Details
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<script>
    $(document).on('click', '[data-target="#TicketModal"]', function() {
        let id = $(this).data('id');

        $('#TicketModal form').hide();
        $('.loading-spinner').show();

        $('#TicketModal').modal('show');

        $.get(`/ticket/${id}`, function(data) {
            $('#SessionName').text(data.ticket.session.name);

            const startTime = new Date(data.ticket.session.start_time);

            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            ];

            const dayName = days[startTime.getUTCDay()];
            const date = startTime.getUTCDate();
            const monthName = months[startTime.getUTCMonth()];
            const year = startTime.getUTCFullYear();

            const hours = String(startTime.getUTCHours()).padStart(2, '0');
            const minutes = String(startTime.getUTCMinutes()).padStart(2, '0');

            const formattedTime = `${dayName}, ${date} ${monthName} ${year} | ${hours}:${minutes}`;
            $('#SessionTime').text(formattedTime);
            $('#TicketID').text(data.ticket.id);
            $('#SessionLocation').text(data.ticket.session.location);
            $('#SessionRoom').text('Cinema ' + data.ticket.session.room);
            $('#TicketSeat').text('Kursi ' + data.ticket.seat);
            $('#QrCode').attr('src', '/ticket-qr/' + data.ticket.id);
            $('.loading-spinner').hide();
            $('#TicketModal form').fadeIn();
        });
    });
</script>
@endsection