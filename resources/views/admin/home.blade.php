@extends('admin.layout')
@section('content')
    <div class="container mt-4" style="wrap: none;">
        <div class="row">
            <div class="col-md-3 mb-2">
                <div class="card bg-dark" style="border: 2px solid #fff;">
                    <div class="row card-body">
                        <div class="col-lg">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="text-light">Total Bookings:</h6>
                                </div>
                                <div>
                                    <h6 class="text-light">{{ $totalBookings }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-2">
                <div class="card bg-dark" style="border: 2px solid #fff;">
                    <div class="row card-body">
                        <div class="col-lg">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="text-light">Confirmed Bookings:</h6>
                                </div>
                                <div>
                                    <h6 class="text-light">{{ $totalConfirmed }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-2">
                <div class="card bg-dark" style="border: 2px solid #fff;">
                    <div class="row card-body">
                        <div class="col-lg">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="text-light">Declined Bookings:</h6>
                                </div>
                                <div>
                                    <h6 class="text-light">{{ $totalDeclined }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-2">
                <div class="card bg-dark" style="border: 2px solid #fff;">
                    <div class="row card-body">
                        <div class="col-lg">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="text-light">Total Revenue:</h6>
                                </div>
                                <div>
                                    <h6 class="text-light">{{ number_format($totalRevenue, 0) }} MMK</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="container mt-1">
        <div class="row-lg">
            <div>
                <h3 class="mt-2 text-center text-uppercase">Post Blogs By Month</h3>
                @if ($blogTotals->count() > 0)
                    <div class="row-md" id="dashboard-resizer">
                        <canvas id="bookingChart"></canvas>
                    </div>
                @else
                    <div class="d-flex justify-content-center align-items-center" style="height: 150px;">
                        <h4 class="text-center text-light">No Data Available</h4>
                    </div>
                @endif

            </div>
            <div class="row-lg pb-3">
                <h3 class="mt-2 text-center text-uppercase">Posting Travel Info By Month</h3>
                @if ($tiTotals->count() > 0)
                    <div class="row-md" id="dashboard-resizer">
                        <canvas id="postingChart"></canvas>
                    </div>
                @else
                    <div class="d-flex justify-content-center align-items-center" style="height: 150px;">
                        <h4 class="text-center text-light">No Data Available</h4>
                    </div>
                @endif
            </div>
        </div>
        <script>
            var ctx = document.getElementById('bookingChart').getContext('2d');

            var registersTotal = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json($blogMonths),
                    datasets: [{
                        label: 'Total Blog Post',
                        data: @json($blogTotals),
                        backgroundColor: ['#1E3A8A',
                            '#3B82F6',
                            '#06B6D4',
                            '#10B981',
                            '#22C55E',
                            '#84CC16',
                            '#EAB308',
                            '#F59E0B',
                            '#EF4444',
                            '#EC4899',
                            '#8B5CF6',
                            '#6366F1',
                        ],
                        maxBarThickness: 35,
                        barPercentage: 0.6,
                        categoryPercentage: 0.7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            enabled: true
                        }
                    },
                }
            });

            var ctx_2 = document.getElementById('postingChart').getContext('2d');

            var postingChart = new Chart(ctx_2, {
                type: 'bar',
                data: {
                    labels: @json($tiMonths),
                    datasets: [{
                        label: 'Total Travel Information Post',
                        data: @json($tiTotals),
                        backgroundColor: ['#1E3A8A',
                            '#3B82F6',
                            '#06B6D4',
                            '#10B981',
                            '#22C55E',
                            '#84CC16',
                            '#EAB308',
                            '#F59E0B',
                            '#EF4444',
                            '#EC4899',
                            '#8B5CF6',
                            '#6366F1',
                        ],
                        maxBarThickness: 35,
                        barPercentage: 0.6,
                        categoryPercentage: 0.7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            enabled: true
                        }
                    },
                }
            });
        </script>

    </div>
@endsection
