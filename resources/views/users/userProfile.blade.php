@extends('users.layout')
@section('content')
@if (session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center shadow-sm mt-3" role="alert">
            <i class="fa-solid fa-circle-check me-2 fs-4"></i> <!-- Bootstrap Icon -->
            <div class="flex-grow-1">
                <strong>Success!</strong> {{ session('success') }}
            </div>
            <button type="button" class="btn-close ms-2" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="container-lg px-2 mt-2 d-flex justify-content-center align-items-center"
        style="min-height: 70vh; max-width: 1200px;">

        <form action="{{ route('edit_profile', Auth::user()->id) }}" class="row w-100" method="post"
            enctype="multipart/form-data">
            @csrf
            <div class="col-lg-4 ">
                <!-- Profile picture card-->
                <div class="card mb-4 mb-xl-0 shadow-sm border-0 ">

                    <div class="card-header text-white text-center fw-semibold" style="background: #14213D">Profile Picture
                    </div>
                    <div class="card-body d-flex flex-column align-items-center">
                        <!-- Profile picture image -->
                        <img class="img-account-profile rounded-circle mb-3 border border-3 border-secondary shadow"
                            src="{{ asset(Auth::user()->profile_img == null ? 'images/default.jpg' : 'profile_images/' . Auth::user()->profile_img) }}"
                            alt="Profile Picture" id="admin_preview"
                            style="width: 180px; height: 180px; object-fit: cover;">

                        <!-- Profile picture help block -->
                        <div class="small text-muted mb-3 text-center">{{ Auth::user()->name }}</div>
                        @error('profile_img')
                            <small class="p-0 m-0 text-danger">
                                {{ $message }}
                            </small>
                        @enderror
                        <!-- Upload button -->
                        <button class="btn btn-outline-primary btn-md px-4 mb-2" type="button" id="adminUploadBtn"
                            onclick="document.getElementById('adminFileInput').click()">
                            <i class="bi bi-upload me-2"></i> Upload New Image
                        </button>
                        <!-- Hidden file input -->
                        <input type="file" id="adminFileInput" accept="image/*" class="d-none" name="profile_img">
                    </div>

                </div>
                <div>
                    <button type="button" class="btn btn-primary text-light w-100 p-2 border-1 border-dark" style="margin-top: 5px;" data-bs-toggle="modal"
                        data-bs-target="#staticBackdropUS">Change Password</button>
                </div>

            </div>
            <div class="col-lg-8">
                <!-- Account details card-->
                <div class="card mb-4">
                    <div class="card-header">Account Details</div>
                    <div class="card-body pb-3">
                        <div>
                            <!-- Form Group (username)-->
                            <div class="mb-1">
                                <label class="small mb-1" for="inputUsername">Username</label>
                                <input class="form-control" id="inputUsername" type="text" name="name"
                                    placeholder="Enter your username" value="{{ Auth::user()->name }}">
                                @error('name')
                                    <small class="p-0 m-0 text-danger">
                                        {{ $message }}
                                    </small>
                                @enderror
                            </div>
                            <div class="mb-1">
                                <label class="small mb-1" for="inputEmailAddress">Email address</label>
                                <input class="form-control disabled" id="inputEmailAddress" type="email" name="email"
                                    placeholder="Enter your email address" value="{{ Auth::user()->email }}" readonly>
                            </div>
                            <!-- Form Row -->
                            <div class="row gx-3 mb-1">
                                <div class="col-md-12">
                                    <label class="small mb-1" for="inputLocation">Address</label>
                                    <input class="form-control" id="inputLocation" type="text" name="address"
                                        placeholder="{{ Auth::user()->address == null ? 'Enter your address' : 'Enter your new location' }}"
                                        value="{{ Auth::user()->address }}">
                                    @error('address')
                                        <small class="p-0 m-0 text-danger">
                                            {{ $message }}
                                        </small>
                                    @enderror
                                </div>
                            </div>
                            <div class="row gx-3 mb-3">
                                <!-- Form Group (phone number)-->
                                <div class="col-md-12">
                                    <label class="small mb-1" for="inputPhone">Phone number</label>
                                    <input class="form-control" id="inputPhone" type="tel" name="phone_number"
                                        placeholder="{{ Auth::user()->phone_number == null ? 'Enter your phone number' : 'Enter your new phone number' }}"
                                        value="{{ Auth::user()->phone_number }}">
                                    @error('phone_number')
                                        <small class="p-0 m-0 text-danger">
                                            {{ $message }}
                                        </small>
                                    @enderror
                                </div>
                            </div>
                            <div>
                                <button class="btn btn-primary" type="submit">Save changes</button>
                                <button class="btn btn-danger" type="reset" id="profile-cancel">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>


{{-- Modal --}}

    <form action="{{ 'change_password' }}" method="post" class="modal fade" id="staticBackdropUS" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropUS" aria-hidden="true">
        @csrf
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="staticBackdropUS">Change Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-1">
                                    <div class="mb-2 w-100">
                                        <label class="text-muted" for="password">Password</label>
                                    </div>
                                    <input id="password" type="password" class="form-control" name="password">
                                    @error('password')
                                        <small class="p-0 m-0 text-danger">
                                             {{ $message }}
                                        </small>
                                    @enderror
                                </div>
                                <div class="mb-1">
                                    <div class="mb-2 w-100">
                                        <label class="text-muted" for="password">Confirm Password</label>
                                    </div>
                                    <input id="password" type="password" class="form-control" name="password_confirmation">
                                    @error('password_confirmation')
                                        <small class="p-0 m-0 text-danger">
                                            {{ $message }}
                                        </small>
                                    @enderror
                                </div>
                </div>
                <div class="modal-footer bg-secondary p-1">
                    <button type="reset" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    <button type="summit" class="btn btn-primary">Save Changes</button>
                </div>
            </div>
        </div>
    </form>

@endsection
