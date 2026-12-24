@extends('users.layout')
@section('content')

    @if (Session::has('message'))
        <div class="alert alert-success text-success alert-dismissible fade show" role="alert">
            {{ Session::get('message') }}
             <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <section class="login-wr">
        <div class="container h-100">
            <div class="row justify-content-sm-center h-100">
                <div class="col-xxl-4 col-xl-5 col-lg-5 col-md-7 col-sm-9">
                    <div class="card shadow-lg" style="border: 2px solid rgb(0, 0, 0);">
                        <div class="card-body p-3 pb-3">
                            <h1 class="fs-4 card-title fw-bold mb-1">Forget password</h1>

                            @if (session('error'))
                                <div class="alert alert-danger text-danger bg-dark alert-dismissible fade show mt-1 mb-1" role="alert">
                                    {{ session('error') }}
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            @endif
                                @if (session('success'))
                                <div class="alert alert-success text-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            @endif
                            <form method="POST" class="needs-validation" action="{{ route('forgotPwdPost') }}">
                                @csrf
                                <div class="mb-2">
                                    <label class="mb-2 text-muted" for="email">E-Mail Address</label>
                                    <input id="email" type="email" class="form-control" name="email"
                                        value="{{ old('email') }}" autofocus>
                                    @error('email')
                                        <small class="p-0 m-0 text-danger">
                                            {{ $message }}
                                        </small>
                                    @enderror
                                </div>

                                <div class="d-flex align-items-center  justify-content-sm-center">
                                    <button type="submit" class="btn btn-outline-primary text-center w-50">
                                        Sent
                                    </button>
                                    <input type="reset" class="btn btn-outline-danger ms-2 w-50" value="Cancel">
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
