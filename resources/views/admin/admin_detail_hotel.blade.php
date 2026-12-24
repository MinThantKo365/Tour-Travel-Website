@extends('admin.layout')
@section('content')
    <section class="container px-3 pb-3">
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

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center shadow-sm" role="alert"
                style="border-left: 6px solid #dc3545;">
                <i class="bi bi-exclamation-triangle-fill me-2 fs-4 text-danger"></i>
                <div class="flex-grow-1">
                    <ul class="mb-0 ps-3" style="list-style-type: square;">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" class="btn-close ms-2" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="container-fluid">
            <div class="row align-items-center">
                @foreach ($items as $r)
                    <div class="col-lg-6 mt-5">
                        <div class="text-center">
                            <img src="/images/hotel_images/{{ $r['image'] }}" alt="Hotel Image"
                                class="img-thumbnail shadow-sm"
                                style="border-color: orange; border-radius: 10px; width: 100%; height: auto;">
                        </div>
                    </div>

                    <div class="col-lg-6 mt-3">
                        <h2 class="mb-3 text-center fw-bold text-uppercase text-dark">{{ $r['name'] }}</h2>

                        <div class="px-4">
                            <div class="d-flex align-items-start mb-2">
                                <label class="fw-bold me-2" style="min-width: 80px;">Address:</label>
                                <p class="mb-0 text-capitalize">{{ $r['address'] }}</p>
                            </div>
                            @if ($r['email'])
                                <div class="d-flex align-items-start mb-2">
                                    <label class="fw-bold me-2" style="min-width: 80px;">Email:</label>
                                    <p class="mb-0 text-lowercase">{{ $r['email'] }}</p>
                                </div>
                            @endif
                            @if ($r['phone'])
                                <div class="d-flex align-items-start">
                                    <label class="fw-bold me-2" style="min-width: 80px;">Phone:</label>
                                    <p class="mb-0">{{ $r['phone'] }}</p>
                                </div>
                            @endif
                        </div>

                        <div class="d-flex mx-2 align-items-start mt-4">
                            <a href="{{ route('editHotel', $r->id) }}"
                                class="btn btn-outline-dark d-flex align-items-center" id="a-read">
                                Edit <i class="fa-regular fa-edit ms-2"></i>
                            </a>
                            <a href="{{ route('addRoom', $r->id) }}"
                                class="btn btn-outline-dark d-flex align-items-center mx-2" id="a-read">
                                Add Rooms <i class="fa-regular fa-plus ms-2"></i>
                            </a>
                            {{-- <a href="{{ route('editRoom', $r->id) }}" class="btn btn-outline-dark d-flex align-items-center"
                                id="a-read">
                                Edit Rooms <i class="fa-regular fa-plus ms-2"></i>
                            </a> --}}
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="row m-2 mt-3 mb-1">
                <h3 class="text-center fw-bold mb-2">Description</h3>
                @foreach ($items as $r)
                    <div class="text-tab">
                        {{ $r['description'] }}
                    </div>
                @endforeach
            </div>
            <div class="row m-2 mt-3 mb-1">
                <h3 class="text-center fw-bold mb-2">Rooms</h3>
                @foreach ($rooms as $rm)
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm border-1 border-dark" style="overflow: hidden;" id="card-ti">
                            <!-- Image wrapper -->
                            <div class="card-img-top-wrapper">
                                <img src="{{ asset('images/room_images/' . $rm->image_path) }}" alt="Hotel_IMG"
                                    class="card-img-top">
                            </div>
                            <!-- Card body -->
                            <div class="card-body p-1 text-center">
                                <h6 class="card-title text-uppercase truncate-title mb-1">{{ $rm->room_type }}</h6>
                                {{-- <p class="card-text text-start mb-1 truncate-text">{{ $r->room_number }}</p> --}}
                            </div>
                            <div class="px-2 pb-2">
                                <a href="{{ route('deleteRoom', $rm->id) }}" class="btn btn-danger w-100">Delete Room</a>
                            </div>
                            <div class="card-footer p-1 text-center">
                                <div class="text-capitalize">{{ $rm->status }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="row mb-4 d-flex align-items-center justify-content-center flex-column text-center">
                <h4 class="fw-bold mb-2">Location</h4>
                <div id="map-{{ $r->id }}"
                    style="height: 400px; border: 2px solid #14213D; border-radius: 10px; width: 90%;" class="shadow-sm">
                </div>
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-danger w-25" data-bs-toggle="modal"
                    data-bs-target="#tiModal">Delete</button>
            </div>
            <form action="{{ route('deleteHotel', $items->first()->id) }}" class="modal fade text-light" id="tiModal"
                tabindex="-1" aria-labelledby="exampleModalLabel" method="get" aria-hidden="true">

                <div class="modal-dialog">
                    <div class="modal-content" style="background: #14213D">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Confirmation</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                                style="filter: brightness(0) invert(1);"></button>
                        </div>
                        <div class="modal-body row ms-1">
                            Are you sure to delete this travel information post?
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-danger">Delete</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    {{-- Inline map script for this hotel --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var latitude = {{ $r->hotel_latitude }};
            var longitude = {{ $r->hotel_longitude }};
            var mapId = "map-{{ $r->id }}";

            var map = L.map(mapId).setView([latitude, longitude], 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
            }).addTo(map);

            L.marker([latitude, longitude]).addTo(map)
                .bindPopup("{{ $r->address }}")
                .openPopup();
        });
    </script>
@endsection
