@extends('users.layout')
@section('content')
    <div class="p-0 m-0">
        <section class="container px-3 pb-3">
            <div class="row w-100">
            <div class="row p-1 w-90">
                <div class="col-md-12 text-center fw-bold h3">
                    {{ $travel_info->title }}
                </div>
            </div>
            <div class="container-fluid" style="overflow-x: hidden;">
                <div class="row align-items-center">
                    {{-- {{ dd($r->id) }} --}}
                    <div class="col-lg-12">
                        <div class="text-center">
                            <div id="carouselExampleAutoplaying{{ $travel_info->id }}" class="carousel slide m-auto"
                                data-bs-ride="carousel" style="width: 80%">

                                <!-- Indicators -->
                                @if ($travel_info->images->count() > 1)
                                    <div class="carousel-indicators">
                                        @foreach ($travel_info->images as $index => $image)
                                            <button type="button"
                                                data-bs-target="#carouselExampleAutoplaying{{ $travel_info->id }}"
                                                data-bs-slide-to="{{ $index }}"
                                                class="{{ $index == 0 ? 'active' : '' }}"
                                                aria-current="{{ $index == 0 ? 'true' : 'false' }}"
                                                aria-label="Slide {{ $index + 1 }}"></button>
                                        @endforeach
                                    </div>
                                @endif

                                <!-- Carousel slides -->
                                <div class="carousel-inner">
                                    @foreach ($travel_info->images as $index => $image)
                                        <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                            <img src="{{ asset($image->image_path) }}" class="img-thumbnail"
                                                alt="Travel_Information_IMG" id="caro_img">
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Controls -->
                                @if ($travel_info->images->count() > 1)
                                    <button class="carousel-control-prev" type="button"
                                        data-bs-target="#carouselExampleAutoplaying{{ $travel_info->id }}"
                                        data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Previous</span>
                                    </button>
                                    <button class="carousel-control-next" type="button"
                                        data-bs-target="#carouselExampleAutoplaying{{ $travel_info->id }}"
                                        data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Next</span>
                                    </button>
                                @endif

                            </div>


                        </div>
                    </div>
                </div>
                <div class="row mt-2 pb-2">
                    <div class="d-flex align-items-center justify-content-center flex-column text-center">
                        <h5 class="fw-bold mb-2">About</h5>
                        <p id="t-de" class="ms-1 text-capitalize text-start">{{ $travel_info->description }}</p>
                    </div>
                    <div class="row mb-3 d-flex align-items-center justify-content-center flex-column text-center">
                        <h5 class="fw-bold mb-2">Location</h5>
                        <div id="map" style="height: 400px; border: 2px solid #14213D;" class=""></div>
                    </div>
                    <div class="row d-none">
                        <input type="text" name="longitude" class="form-control" id="longitude" placeholder="Longitude"
                            value="{{ $travel_info->longitude }}" readonly>
                        <input type="text" name="latitude" class="form-control" id="latitude" placeholder="Latitude"
                            value="{{ $travel_info->latitude }}" readonly>
                    </div>

                </div>
                
            </div>
        </section>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                // Get lati & longi from Laravel
                let latitude = {{ $travel_info->latitude }};
                let longitude = {{ $travel_info->longitude }};

                // Initialize map
                var map = L.map('map').setView([latitude, longitude], 13);

                // Load tiles
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {}).addTo(map);

                // Add marker
                L.marker([latitude, longitude]).addTo(map)
                    .bindPopup("{{ $travel_info->location }}")
                    .openPopup();
            });
        </script>
    @endsection
