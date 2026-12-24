@extends('admin.layout')

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center shadow-sm" role="alert"
            style="border-left: 6px solid #28a745;">
            <i class="bi bi-check-circle-fill me-2 fs-4 text-success"></i>
            <div class="flex-grow-1">
                {{ session('success') }}
            </div>
            <button type="button" class="btn-close ms-2" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="container pt-3 pb-5">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white">
                <h3 class="mb-0">Booking Details (ID: {{ $booking->id }})</h3>
            </div>
            <div class="card-body">

                {{-- User Information --}}
                <h5 class="fw-bold mb-3">User Information</h5>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p><strong>Name:</strong> {{ $booking->user->name }}</p>
                        <p><strong>Email:</strong> {{ $booking->user->email }}</p>
                        <p><strong>Phone:</strong> {{ $booking->user->phone_number ?? '-' }}</p>
                        <p><strong>Address:</strong> {{ $booking->user->address ?? '-' }}</p>
                    </div>
                </div>

                {{-- Tour Information --}}
                <h5 class="fw-bold mb-3">Tour Information</h5>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p><strong>Title:</strong> {{ $booking->tour->title }}</p>
                        <p><strong>Description:</strong> {{ Str::limit($booking->tour->description, 100) }}</p>
                        <p><strong>Duration:</strong> {{ $booking->tour->duration }} hours</p>
                        <p><strong>Price:</strong> {{ number_format($booking->tour->price, 2) }} USD</p>
                        <p><strong>Type:</strong> {{ ucwords(str_replace('_', ' ', $booking->tour->type_of_tour)) }}</p>
                        <p><strong>Dates:</strong> {{ $booking->tour->start_time }} - {{ $booking->tour->end_time }}</p>
                    </div>
                    <div class="col-md-6">
                        <img src="{{ asset('images/tour_cover_images/' . $booking->tour->cover_img) }}" alt="Tour Image"
                            class="img-fluid rounded">
                    </div>
                </div>

                {{-- Booking Information --}}
                <h5 class="fw-bold mb-3">Booking Information</h5>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p><strong>Booking Date:</strong> {{ $booking->booking_date }}</p>
                        <p><strong>Number of People:</strong> {{ $booking->number_of_people }}</p>
                        <p><strong>Total Price:</strong> {{ number_format($booking->total_price, 2) }}</p>
                        <p><strong>Status:</strong>
                            @if ($booking->status === 'paid')
                                <span class="badge bg-warm">Paid</span>
                            @elseif($booking->status === 'confirmed')
                                <span class="badge bg-success">Confirmed</span>
                            @else
                                <span class="badge bg-danger">{{ ucwords($booking->status) }}</span>
                            @endif
                        </p>
                    </div>
                </div>

                {{-- Rooms --}}
                <h5 class="fw-bold mb-3">Rooms</h5>
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Room ID</th>
                            <th>Total Rooms</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($booking->room as $key => $room)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $room->room_id }}</td>
                                <td>{{ $room->total_room }}</td>
                            </tr>
                        @endforeach
                        <tr class="fw-bold">
                            <td colspan="2">Total Rooms</td>
                            <td>{{ $booking->room->sum('total_room') }}</td>
                        </tr>
                    </tbody>
                </table>

                {{-- Payments --}}
                <h5 class="fw-bold mb-3">Payments</h5>
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Status</th>
                            <th>Transaction ID</th>
                            <th>Currency</th>
                            <th>Payment Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($booking->payments as $key => $payment)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                @if ($payment->currency == 'usd')
                                    <td>{{ number_format($payment->amount * 0.00047615209, 2) }}</td>
                                @elseif ($payment->currency == 'eur')
                                    <td>{{ number_format($payment->amount * 0.00041144392, 2) }}</td>
                                @else
                                    <td>{{ number_format($payment->amount, 0) }}</td>
                                @endif

                                <td>{{ ucfirst($payment->payment_method) }}</td>
                                <td>
                                    @if ($payment->status === 'succeeded')
                                        <span class="badge bg-success">{{ ucwords($payment->status) }}</span>
                                    @else
                                        <span class="badge bg-danger">{{ ucwords($payment->status) }}</span>
                                    @endif
                                </td>
                                <td>{{ $payment->transaction_id }}</td>
                                <td>{{ strtoupper($payment->currency) }}</td>
                                <td>{{ $payment->payment_date }}</td>
                            </tr>
                        @endforeach
                        @if ($booking->payments->isEmpty())
                            <tr>
                                <td colspan="7" class="text-center text-danger">No Payments Found</td>
                            </tr>
                        @endif
                    </tbody>
                </table>

            </div>
            <div class="d-flex justify-content-center pb-3">
                <div class="d-flex gap-3">
                    <a href="{{ route('booking_confirm', $booking->id) }}"
                        class="btn btn-success btn-sm shadow-sm px-4 py-2 fw-bold rounded-3 d-flex align-items-center">
                        <i class="bi bi-check-circle-fill me-2"></i> Confirm Booking
                    </a>

                    <!-- Button trigger modal -->
                    <button type="button"
                        class="btn btn-danger btn-sm shadow-sm px-4 py-2 fw-bold rounded-3 d-flex align-items-center"
                        data-bs-toggle="modal" data-bs-target="#declineModal">
                        <i class="bi bi-x-circle-fill me-2"></i> Decline Booking
                    </button>

                    <!-- Modal -->
                    <div class="modal fade" id="declineModal" tabindex="-1" aria-labelledby="declineModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header bg-danger text-white">
                                    <h5 class="modal-title" id="declineModalLabel">Decline Booking</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <form action="{{ route('booking_decline', $booking->id) }}" method="POST">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label for="declineReason" class="form-label">Reason for declining</label>
                                            <textarea name="reason" id="declineReason" class="form-control" rows="4" placeholder="Enter reason here..."
                                                required></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-danger">Decline Booking</button>
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Cancel</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>


        </div>
    </div>
@endsection
