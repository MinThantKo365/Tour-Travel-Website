@extends('users.layout')
@section('content')
    <div class="container py-4" style="min-height: 90vh">

        <h3 class="mb-4 fw-bold">Your Booking History</h3>

        @forelse ($bookings as $booking)
            <div class="ticket shadow-sm mb-4 p-4 rounded-3" style="border-left: 5px solid #0d6efd; background: #f8f9fa;">

                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-primary">Booking History</h5>
                    <span class="badge bg-success p-2">{{ ucfirst($booking->status) }}</span>
                </div>

                <hr>

                {{-- USER INFO --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Name:</strong> {{ $booking->user->name }}</p>
                        <p class="mb-1"><strong>Email:</strong> {{ $booking->user->email }}</p>
                        <p class="mb-1"><strong>Phone:</strong> {{ $booking->user->phone_number ?? '-' }}</p>
                    </div>
                </div>

                {{-- BOOKING INFO --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Booking ID:</strong> {{ $booking->id }}</p>
                        <p class="mb-1"><strong>Booking Date:</strong> {{ $booking->created_at->format('d M Y') }}</p>
                    </div>

                    <div class="col-md-6">
                        <p class="mb-1"><strong>Total Rooms:</strong> {{ $booking->room->sum('total_room') }}</p>

                        @php
                            $amount = $booking->payments->first()->amount ?? 0;
                        @endphp

                        <p class="mb-1">
                            <strong>Amount:</strong>
                            {{ number_format($amount, 2) }}
                        </p>
                    </div>
                </div>

                <hr>

                {{-- FOOTER --}}
                <div class="d-flex justify-content-between">
                    <small class="text-muted">Thank you for booking with us.</small>
                    <small class="text-muted">Generated: {{ now()->format('d M Y') }}</small>
                </div>

            </div>
        @empty

            <div class="alert alert-warning text-center">
                No booking history found.
            </div>
        @endforelse

    </div>
@endsection
