@extends('admin.layout')
@section('content')
    <div class="p-2 py-1" style="background-color: #">
        <div class="my-0 p-0">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center shadow-sm"
                    role="alert" style="border-left: 6px solid #28a745;">
                    <i class="bi bi-check-circle-fill me-2 fs-4 text-success"></i>
                    <div class="flex-grow-1">
                        {{ session('success') }}
                    </div>
                    <button type="button" class="btn-close ms-2" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center shadow-sm"
                    role="alert" style="border-left: 6px solid #dc3545;">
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
        </div>
        <section class="container py-2">
            <div class="d-flex align-items-center justify-content-end mb-2">
                <div class="text-center">
                    <a href="{{ route('admin_create_travelInformationPage') }}" class="btn btn-dark ms-5">
                        <i class="fa fa-plus me-1"></i>Create new post
                    </a>
                </div>
            </div>
            <div class="row p-2 ms-3 me-3 text-center">
                @foreach ($travel_info as $ti)
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm border-1 border-dark" style="overflow: hidden;" id="card-ti">
                            <!-- Image wrapper -->
                            <div class="card-img-top-wrapper">
                                @if($ti->images->count() > 0)
                                <img src="{{ asset($ti->images->first()->image_path ) }}"
                                    alt="Travel_Information_IMG" class="card-img-top">
                                    @endif
                            </div>
                            <!-- Card body -->
                            <div class="card-body p-2">
                                <h6 class="card-title text-uppercase truncate-title mb-1">{{ $ti->title }}</h6>
                                <p class="card-text text-start mb-1 truncate-text">{{ $ti->description }}</p>
                            </div>
                            <div class="px-2 pb-2">
                                <a href="{{ route('travel_info_details',$ti->id) }}" class="btn btn-primary w-100" id="a-read">Read Info</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

@endsection
