@extends('users.layout')
@section('content')
<div class="container py-4">

    <div class="ticket shadow-sm p-4 rounded-3 mb-4" 
         style="border-left: 5px solid #0d6efd; background: #f8f9fa;">

        <div class="d-flex justify-content-between align-items-center">
            <h4 class="fw-bold text-primary">Booking Ticket</h4>
            <span class="badge bg-success p-2">{{ ucfirst($booking->status) }}</span>
        </div>

        <hr>

        {{-- USER INFO --}}
        <h5 class="fw-bold mb-2">Passenger Information</h5>
        <div class="row mb-3">
            <div class="col-md-6">
                <p class="mb-1"><strong>Name:</strong> {{ $booking->user->name }}</p>
                <p class="mb-1"><strong>Email:</strong> {{ $booking->user->email }}</p>
                <p class="mb-1"><strong>Phone:</strong> {{ $booking->user->phone_number ?? '-' }}</p>
            </div>
        </div>


        <h5 class="fw-bold mb-2">Booking Information</h5>
        <div class="row mb-3">
            <div class="col-md-6">
                <p class="mb-1"><strong>Booking ID:</strong> {{ $booking->id }}</p>
                <p class="mb-1"><strong>Booking Date:</strong> 
                    {{ $booking->created_at->format('d M Y') }}
                </p>
            </div>
            <div class="col-md-6">
                <p class="mb-1"><strong>Total Rooms:</strong> 
                    {{ $booking->room->sum('total_room') }}
                </p>

                @php
                    $amount = $booking->payments->first()->amount ?? 0;
                @endphp
                <p class="mb-1"><strong>Amount:</strong> 
                    {{ number_format($amount, 2) }}
                </p>
            </div>
        </div>

        {{-- TOUR INFO --}}
        <h5 class="fw-bold mb-2">Tour Information</h5>
        <div class="row">
            <div class="col-md-6">
                <p class="mb-1"><strong>Tour Title:</strong> {{ $booking->tour->title }}</p>
                <p class="mb-1"><strong>Duration:</strong> {{ $booking->tour->duration }} hours</p>
                <p class="mb-1"><strong>Price:</strong> {{ number_format($booking->tour->price, 2) }} USD</p>
                <p class="mb-1"><strong>Type:</strong> 
                    {{ ucwords(str_replace('_', ' ', $booking->tour->type_of_tour)) }}
                </p>
                <p class="mb-1"><strong>Dates:</strong> 
                    {{ $booking->tour->start_time }} - {{ $booking->tour->end_time }}
                </p>
            </div>
            <div class="col-md-6">
                <img src="{{ asset('images/tour_cover_images/' . $booking->tour->cover_img) }}"
                     class="img-fluid rounded" alt="Tour Image">
            </div>
        </div>

        <hr>

        <div class="d-flex justify-content-between">
            <a href="{{ route('saved_tours') }}" class="btn btn-secondary btn-sm">
                Back
            </a>

            <small class="text-muted">Generated: {{ now()->format('d M Y') }}</small>
        </div>

    </div>

</div>
@endsection
