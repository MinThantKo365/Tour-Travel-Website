@extends('users.layout')
@section('content')
    <div class="p-3">
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center shadow-sm" role="alert"
                style="border-left: 6px solid #dc3545;">
                <i class="bi bi-exclamation-triangle-fill me-2 fs-4 text-danger"></i>
                <div class="flex-grow-1">
                    <ul class="mb-0 ps-3" style="list-style-type: disc;">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" class="btn-close ms-2" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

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
        <div class="row m-2 mt-1 mb-3">
            <h3 class="text-center fw-bold mb-2">Step 1 - Check Your Info</h3>

            <div class="card shadow-sm border-1 border-dark p-3">
                <!-- Title -->
                <div class="mb-3">
                    <h6 class="text-uppercase fw-bold mb-1">Your Info</h6>
                </div>

                <!-- Username -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Username</label>
                    <input type="text" name="username" class="form-control shadow-sm" placeholder="Enter username"
                        value="{{ $user->name }}" readonly>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control shadow-sm" placeholder="Enter email"
                        value="{{ $user->email }}" readonly>
                </div>

                <!-- Phone -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Phone</label>
                    <input type="text" name="phone" class="form-control shadow-sm" value="{{ $user->phone_number }}"
                        placeholder="Enter phone number" readonly>
                </div>

                <!-- Address -->
                <div class="mb-2">
                    <label class="form-label fw-semibold">Address</label>
                    {{-- <textarea name="address" class="form-control shadow-sm" rows="2" value=""
                        placeholder="Enter your address" readonly>{{ $user->address }}</textarea> --}}
                         <input name="text" class="form-control shadow-sm" rows="2" value="{{ $user->address }}"
                        placeholder="Enter your address" readonly>
                </div>
                <a href="{{ route('userProfile') }}" class="btn btn-info">Change Your Info</a>
            </div>
        </div>
        <form action="{{ route('booking_post', $data->id) }}" method="post">
            @csrf
            <div class="row m-2 mt-3 mb-2">
                <h3 class="text-center fw-bold mb-2">Step 2 - Select a room</h3>
                @foreach ($data->hotel->rooms as $rm)
                    <div class="col-md-6 mb-3">
                        <div class="card shadow-sm border-1 border-dark d-flex flex-row align-items-center p-2">
                            <!-- Image -->
                            <div class="me-3" style="width: 250px; height: 120px; overflow: hidden; border-radius: 8px;">
                                <img src="{{ asset('images/room_images/' . $rm->image_path) }}" alt="Room_Image"
                                    class="img-fluid h-100 w-100" style="object-fit: cover;">
                            </div>
                            <!-- Room Type + Price -->
                            <div class="flex-grow-1">
                                <h6 class="text-uppercase fw-bold mb-1">{{ $rm->room_type }}</h6>
                                <p class="mb-0 text-muted fw-semibold">Price: {{ $rm->price_per_night }} MMK</p>
                            </div>

                            <!-- Input Field -->
                            <div style="width: 160px;">
                                <label class="form-label fw-semibold mb-1">Select Room</label>
                                <input type="number" name="rooms[{{ $rm->id }}]" class="form-control shadow-sm"
                                    min="0" placeholder="Rooms">

                            </div>

                        </div>
                    </div>
                @endforeach
            </div>
            <div class="row m-2 mt-1 mb-2">
                <h3 class="text-center fw-bold mb-2">Step 3 - Booking Form</h3>
                <div class="card shadow-sm border-1 border-dark p-3">
                    <!-- Title -->
                    <div class="mb-3">
                        <h6 class="text-uppercase fw-bold mb-1">Booking Form</h6>
                    </div>

                    <!-- BD  -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Booking Date (Booking date should be before
                            {{ date('d-m-Y', strtotime($data->start_time)) }})</label>
                        <input type="date" name="booking_date" class="form-control shadow-sm" min="{{ date('Y-m-d') }}"
                            max="{{ date('Y-m-d', strtotime($data->start_time)) }}">

                    </div>

                    <!-- NOP -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Number of People</label>
                        <input type="number" name="number_of_people" class="form-control shadow-sm"
                            placeholder="Enter number of people">
                    </div>

                </div>
            </div>
            <div class="row m-2 mt-1 mb-2 w-25 m-auto p-2">
                <!-- Button -->
                <div class="btn" id="a-read" data-bs-toggle="modal" data-bs-target="#tiModal">
                    Booking Confirm
                </div>

                <!-- Modal -->
                <div class="modal fade" id="tiModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content" style="background: #14213D;">

                            <!-- Header -->
                            <div class="modal-header">
                                <h5 class="modal-title text-light" id="exampleModalLabel">Confirmation</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                                    style="filter: brightness(0) invert(1);"></button>
                            </div>

                            <!-- Body -->
                            <div class="modal-body text-light">
                                Are you sure you want to confirm this booking?
                            </div>

                            <!-- Footer -->
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success">Confirm</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>

                        </div>
                    </div>
                </div>


            </div>
        </form>
    </div>
@endsection
