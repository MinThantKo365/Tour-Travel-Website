@extends('users.layout')
@section('content')
    <div class="container py-4" style="min-height: 100vh;">
        <h4 class="fw-bold mb-4">Notifications</h4>
        @forelse ($notifications as $noti)
            <div class="card shadow-sm mb-3 p-3 {{ $noti->is_read ? '' : 'border-primary' }}">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold">{{ $noti->title }}</h5>

                    <span class="badge p-2
                    {{ $noti->is_read ? 'bg-secondary' : 'bg-success' }}">
                        {{ $noti->is_read ? 'Read' : 'New' }}
                    </span>
                </div>

                <p class="mb-2 text-muted">{{ ucfirst($noti->type) }}</p>

                {{-- Show booking info if exists --}}
                @if ($noti->booking)
                    <div class="mb-2">
                        <strong>Booking ID:</strong> {{ $noti->booking->id }} <br>
                        <strong>Booking Date:</strong> {{ $noti->booking->created_at->format('d M Y') }}
                    </div>
                @endif

                <div class="d-flex justify-content-end">
                    <a href="{{ route('user_booking_details', ['id' => $noti->booking_id, 'b_id' => $noti->id]) }}"
                        class="btn btn-primary btn-sm">
                        View Booking
                    </a>
                </div>
            </div>

        @empty
            <div class="alert alert-info text-center">
                No notifications found.
            </div>
        @endforelse

    </div>
@endsection
