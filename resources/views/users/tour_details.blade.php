@extends('users.layout')
@section('content')
    <div class="p-0 m-0">
        <section class="container px-3 pb-3 pt-3">
            <div class="row w-100">
                <div class="col-md-12 text-center fw-bold h3">
                    {{ $tours->title }}
                    {{-- <a href="#" class="text-dark fs-5"><i class="fa-solid fa-pen-to-square"></i></a> --}}
                </div>
                <hr>
            </div>
            <div class="row p-1 w-90">
                {{-- @foreach ($recipes as $r)
                    <div class="col-lg-12">
                        {{ $r['recipe'] }}
                    </div>
                @endforeach --}}
            </div>
            <div class="container" style="overflow-x: hidden;">
                <div class="row align-items-center">
                    {{-- {{ dd($r->id) }} --}}
                    <div class="col-lg-12">
                        <div class="text-center">
                            <div id="carouselExampleAutoplaying{{ $tours->id }}" class="carousel slide m-auto"
                                data-bs-ride="carousel" style="width: 80%">

                                <!-- Indicators -->
                                @if ($tours->images->count() > 1)
                                    <div class="carousel-indicators">
                                        @foreach ($tours->images as $index => $image)
                                            <button type="button"
                                                data-bs-target="#carouselExampleAutoplaying{{ $tours->id }}"
                                                data-bs-slide-to="{{ $index }}"
                                                class="{{ $index == 0 ? 'active' : '' }}"
                                                aria-current="{{ $index == 0 ? 'true' : 'false' }}"
                                                aria-label="Slide {{ $index + 1 }}"></button>
                                        @endforeach
                                    </div>
                                @endif

                                <!-- Carousel slides -->
                                <div class="carousel-inner">
                                    @foreach ($tours->images as $index => $image)
                                        <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                            <img src="{{ asset('images/tour_images/' . $image->image_url) }}"
                                                class="img-thumbnail" alt="toursrmation_IMG" id="caro_img">
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Controls -->
                                @if ($tours->images->count() > 1)
                                    <button class="carousel-control-prev" type="button"
                                        data-bs-target="#carouselExampleAutoplaying{{ $tours->id }}"
                                        data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Previous</span>
                                    </button>
                                    <button class="carousel-control-next" type="button"
                                        data-bs-target="#carouselExampleAutoplaying{{ $tours->id }}"
                                        data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Next</span>
                                    </button>
                                @endif

                            </div>


                        </div>
                    </div>
                </div>
                <div class="row mt-2 pb-1">
                    <div class="w-100 mt-3 p-2">
                        <h5 class="fw-bold mb-2 border-start ps-3">Description</h5>
                        <p id="t-de" class="text-dark text-start lh-lg" style="font-size: 15px;">
                            {{ $tours->description }}
                        </p>
                    </div>

                    <div class="row d-flex align-items-center justify-content-center flex-column text-center">
                        <section class="w-100" style=" border-radius: .5rem .5rem 0 0;">
                            <div class="card mb-2" style="border-radius: 15px;">
                                <div class="card-body p-4">
                                    <h3 class="mb-3">Detail Info</h3>
                                    <p class="small mb-0">Price: {{ number_format($tours->price, 0) }} MMK<span
                                            class="mx-2">|</span>
                                        Duration
                                        <strong>{{ $tours->duration }}</strong> Start on
                                        {{ date('d-m-Y', strtotime($tours->start_time)) }}
                                        to {{ date('d-m-Y', strtotime($tours->end_time)) }}
                                        <hr class="my-4">
                                    <div class="d-flex justify-content-start align-items-center">
                                        <p class="mb-0 text-uppercase bold me-4">{{ $tours->available_seats }}<span
                                                class="text-muted small"> Available Seats</span></p>
                                        <p class="mb-0 text-uppercase">Type of Tour: <span
                                                class="text-muted small">{{ ucwords(str_replace('_', ' ', $tours->type_of_tour)) }}</span>
                                        </p>
                                        {{-- <p class="mb-0 text-uppercase"><span
                                                class="text-muted small">program link</span>
                                            </p> --}}
                                        <span class="ms-3 me-4">|</span>
                                        <p class="mb-0 ">Hotel:
                                            <a
                                                href="{{ route('user_hotel_detail', $tours->hotel_id) }}">{{ $tours->hotel->name }}</a>
                                        </p>
                                        <span class="ms-3 me-4">|</span>
                                        <p class="mb-0 ">Guide:
                                            <span class="text-muted small"> {{ $tours->guide->name }}</span>
                                        </p>
                                        </p>
                                        <span class="ms-3 me-4">|</span>
                                        <p class="mb-0 ">Hotel:
                                            <span class="text-muted small"> {{ $tours->driver->name }}</span>
                                        </p>
                                        </p>
                                        {{-- <button type="button" data-mdb-button-init data-mdb-ripple-init
                                            class="btn btn-outline-dark btn-sm btn-floating">
                                            <i class="fas fa-plus text-body"></i>
                                        </button> --}}
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
                <hr>
                <div class="text-center">
                    <a href="{{ route('booking_page', $tours->id) }}" id="a-read" class="btn btn-primary w-25">Book Now</a>
                </div>
            </div>
        </section>


    @endsection
