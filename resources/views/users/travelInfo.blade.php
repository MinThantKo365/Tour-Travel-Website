@extends('users.layout')
@section('content')
    <section class="container-fluid py-2">
        <div class="d-flex align-items-center justify-content-end mb-2">

        </div>
        <div class="row p-2 ms-3 me-3 text-center">
            @foreach ($travel_info as $ti)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm border-1 border-dark" style="overflow: hidden;" id="card-ti">
                        <!-- Image wrapper -->
                        <div class="card-img-top-wrapper">
                            @if ($ti->images->count() > 0)
                                <img src="{{ asset($ti->images->first()->image_path) }}" alt="Travel_Information_IMG"
                                    class="card-img-top">
                            @endif
                        </div>
                        <!-- Card body -->
                        <div class="card-body p-2">
                            <h6 class="card-title text-uppercase truncate-title mb-1">{{ $ti->title }}</h6>
                            <p class="card-text text-start mb-1 truncate-text">{{ $ti->description }}</p>
                        </div>
                        <div class="px-2 pb-2">
                            <a href="{{ route('user_travel_info_details', $ti->id) }}" class="btn btn-primary w-100"
                                id="a-read">Read Info</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    </div>
@endsection
