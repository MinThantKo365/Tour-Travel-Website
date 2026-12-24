@extends('users.layout')
@section('content')
    <section class="container-fluid pt-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center shadow-sm" role="alert"
                style="border-left: 6px solid #28a745;">
                <i class="bi bi-check-circle-fill me-2 fs-4 text-success"></i>
                <div class="flex-grow-1">
                    {{ session('success') }}
                    {{-- Test --}}
                </div>
                <button type="button" class="btn-close ms-2" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="d-flex align-items-center justify-content-end">
            <div class="">
                <div class="">
                    <a href="{{ route('user_hotel') }}" class="btn_clicker" role="button">
                        <i class="fa-solid fa-hotel me-1"></i> Hotels
                    </a>
                </div>
            </div>
        </div>
    </section>
    {{-- Section card --}}
    <section class="container-fluid py-2">
        <div class="align-items-center mb-2">
            <div class="row p-2 ms-3 me-3 text-center">
                @foreach ($tours as $h)
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm border-1 border-dark" style="overflow: hidden;" id="card-ti">
                            <!-- Image wrapper -->
                            <div class="card-img-top-wrapper">
                                <img src="{{ asset('images/tour_cover_images/' . $h->cover_img) }}" alt="Hotel_IMG"
                                    class="card-img-top">
                            </div>
                            <!-- Card body -->
                            <div class="card-body p-2">
                                <h6 class="card-title text-uppercase truncate-title mb-1">{{ $h->title }}</h6>
                                <p class="card-text text-start mb-1 truncate-text">{{ $h->description }}</p>
                            </div>
                            <div class="px-2 pb-2">
                                <a href="{{ route('tour_detail', $h->id) }}" class="btn btn-primary w-100"
                                    id="a-read">Read Detail</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <div class="h3 homie p-0 m-0">
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
    </div>
@endsection
