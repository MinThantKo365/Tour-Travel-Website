@extends('dg.layout')

@section('content')
<div class="container py-4">
    <h3 class="mb-4">DG Dashboard - Your Tours</h3>

    @forelse($tours as $tour)
        <div class="card mb-3 shadow-sm p-3">
            <div class="row">
                <div class="col-md-4">
                    <img src="{{ asset('images/tour_cover_images/' . $tour->cover_img) }}" 
                         class="img-fluid rounded" alt="Tour Image">
                </div>
                <div class="col-md-8">
                    <h5>{{ $tour->title }}</h5>
                    <p>{{ Str::limit($tour->description, 100) }}</p>
                    <p><strong>Hotel:</strong> {{ $tour->hotel->name ?? '-' }}</p>
                    <p><strong>Duration:</strong> {{ $tour->duration }} hours</p>
                    <p><strong>Price:</strong> {{ number_format($tour->price, 2) }} USD</p>
                    <p><strong>Bookings:</strong> {{ $tour->bookings->count() }}</p>
                    {{-- <p><strong>Locations:</strong> 
                        {{ $tour->locations->pluck('name')->join(', ') }}</p> --}}
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-info">
            You have no tours assigned yet.
        </div>
    @endforelse
</div>
@endsection
