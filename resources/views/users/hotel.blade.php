@extends('users.layout')
@section('content')
    {{-- hotel_index --}}
    <section class="container-fluid pt-2">
        <div class="d-flex align-items-center justify-content-end mb-2">
            <div class="text-center">
                <a href="{{ route('create_admin_hotel') }}" class="btn_clicker ms-5">
                    <i class="fa fa-plus me-1"></i>Add Hotels
                </a>
            </div>
        </div>
    </section>
    <section class="container-fluid py-2">
        <div class="d-flex align-items-center mb-2">
        <div class="row p-2 ms-3 me-3 text-center">
            @foreach ($hotel as $h)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm border-1 border-dark" style="overflow: hidden;" id="card-ti">
                        <!-- Image wrapper -->
                        <div class="card-img-top-wrapper">
                                <img src="{{ asset('images/hotel_images/'.$h->image) }}" alt="Hotel_IMG" class="card-img-top">
                        </div>
                        <!-- Card body -->
                        <div class="card-body p-2">
                            <h6 class="card-title text-uppercase truncate-title mb-1">{{ $h->name }}</h6>
                            <p class="card-text text-start mb-1 truncate-text">{{ $h->description }}</p>
                        </div>
                        <div class="px-2 pb-2">
                            <a href="{{ route('user_hotel_detail', $h->id) }}" class="btn btn-primary w-100"
                                id="a-read">Read Detail</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        </div>
    </section>
@endsection
