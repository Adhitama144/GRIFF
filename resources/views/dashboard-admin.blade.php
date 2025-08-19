@extends('layouts.template-dashboard')

@section('title', 'Dashboard')

@section('content')
<div class="row mb-4 mx-2">
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Users</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalUsers  }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Earnings (Monthly) Card Example -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Films</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalFilms }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-film fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Earnings (Monthly) Card Example -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Session</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalSessions }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-list fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Requests Card Example -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Tickets Sold</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalTickets }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-ticket-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Ticket Presence</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $TicketPresence }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Vote</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $TotalVotes }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-vote-yea fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Pie Chart: Ticket Selling -->
    <div class="col-xl-4 col-lg-5">
        <div class="card shadow mb-4">
            <!-- Card Header -->
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Ticket Selling</h6>
                <div class="dropdown no-arrow">
                    <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown"
                        aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                    </a>
                </div>
            </div>

            <!-- Card Body -->
            <div class="card-body">
                @php
                $sumTickets = collect($ticketChart['data'] ?? [])->sum();
                @endphp

                @if($sumTickets > 0)
                <div class="chart-pie pt-4 pb-2">
                    <canvas id="myPieChart" class="chartjs-render-monitor"></canvas>
                </div>
                <div id="ticketLegend" class="mt-4 text-center small"></div>
                @else
                <div class="text-center text-muted py-5">
                    Belum ada data tiket untuk ditampilkan.
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Voting Progress -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow mb-4 h-100">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Film Voting</h6>
            </div>
            <div class="card-body">
                @php
                $voteData = collect($voteChart['data'] ?? []);
                $voteSum = max($voteData->sum(), 0); // total semua vote
                $voteCount = $voteData->count();
                @endphp

                @if($voteCount === 0)
                <div class="text-center text-muted py-5">
                    Belum ada data voting untuk ditampilkan.
                </div>
                @else
                @foreach($voteChart['labels'] as $i => $film)
                @php
                $votes = $voteChart['data'][$i] ?? 0;
                // Persentase sebagai porsi dari total vote (semua bar share total 100%)
                $percent = $voteSum > 0 ? round(($votes / $voteSum) * 100) : 0;

                // Variasi warna bootstrap bergilir (dinamis, tidak hardcode tetap)
                $bs = ['bg-primary','bg-success','bg-info','bg-warning','bg-danger','bg-secondary','bg-dark'];
                $barClass = $bs[$i % count($bs)];
                @endphp

                <h4 class="small font-weight-bold">
                    {{ $film }}
                    <span class="float-right">{{ $votes }} vote{{ $votes==1?'':'s' }} ({{ $percent }}%)</span>
                </h4>
                <div class="progress mb-4">
                    <div class="progress-bar {{ $barClass }}" role="progressbar"
                        style="width: {{ $percent }}%"
                        aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                @endforeach
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    // ===== Util: Generate palette dinamis (tanpa hardcode) =====
    // Menggunakan golden-angle untuk sebaran hue merata (stabil/deterministik)
    function generatePalette(n) {
        const colors = [];
        const goldenAngle = 137.508;
        for (let i = 0; i < n; i++) {
            const hue = (i * goldenAngle) % 360;
            // HSL → warna cerah, mudah dibedakan
            colors.push(`hsl(${hue}, 65%, 55%)`);
        }
        return colors;
    }

    document.addEventListener("DOMContentLoaded", function() {
        const canvas = document.getElementById('myPieChart');
        if (canvas) {
            const ctx = canvas.getContext('2d');

            const ticketLabels = JSON.parse('{!! $ticketChart["labels"] !!}');
            const ticketData = JSON.parse('{!! $ticketChart["data"] !!}').map(x => Number(x));
            const ticketColors = generatePalette(ticketLabels.length);

            new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: ticketLabels,
                    datasets: [{
                        data: ticketData,
                        backgroundColor: ticketColors
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: (context) => {
                                    const total = ticketData.reduce((a, b) => a + b, 0);
                                    const val = context.parsed || 0;
                                    const pct = total > 0 ? ((val / total) * 100).toFixed(1) : 0;
                                    return `${context.label}: ${val} tiket (${pct}%)`;
                                }
                            }
                        }
                    }
                }
            });

            // custom legend
            const legendContainer = document.getElementById('ticketLegend');
            if (legendContainer) {
                legendContainer.innerHTML = '';
                ticketLabels.forEach((label, i) => {
                    const span = document.createElement('span');
                    span.className = 'mr-2 d-inline-flex align-items-center';
                    span.innerHTML = `
                    <i class="fas fa-circle" style="color:${ticketColors[i]};"></i>
                    <span class="ml-1">${label}</span>
                `;
                    legendContainer.appendChild(span);
                });
            }
        }
    });
</script>
@endsection