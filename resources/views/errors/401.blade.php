@extends('errors.layout')
@section('content')
   <div style="background: #000; height: 100vh; display: flex; justify-content: center; align-items: center;">
    <div style="text-align: center; display: flex; flex-direction: column; align-items: center;">
        <img src="{{ asset('images/401.jpg') }}" alt="Error 401"
             style="max-width: 80%; height: auto; display: block; margin: 0 auto;">
        <a class="btn btn-outline-light mt-0" href="{{ route('home') }}">
            Go Back To Home Page <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>
</div>


@endsection