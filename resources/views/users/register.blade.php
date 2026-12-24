@extends('users.layout')
@section('content')

    <section class="login-wr">
		<div class="container h-100">
			<div class="row justify-content-sm-center h-100">
				<div class="col-xxl-4 col-xl-5 col-lg-5 col-md-7 col-sm-9">
					<div class="card shadow-lg" style="border: 2px solid rgb(0, 0, 0);">
						<div class="card-body p-5 pb-3 pt-4">
							<h1 class="fs-4 card-title fw-bold mb-4">Sign Up</h1>
							<form method="post" class="needs-validation" novalidate="" autocomplete="off" action="{{ route('registerPost') }}">
                                @csrf
								<div class="mb-2">
									<label class="mb-2 text-muted" for="email">Username</label>
									<input id="text" type="text" class="form-control" name="name" value="{{ old('name') }}">
									@error('name')
                                        <small class="p-0 m-0 text-danger">
                                            {{ $message }}
                                        </small>
                                        @enderror
								</div>
                                <div class="mb-2">
									<label class="mb-2 text-muted" for="email">Email Address</label>
									<input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}">
                                    @error('email')
                                        <small class="p-0 m-0 text-danger">
                                            {{ $message }}
                                        </small>
                                        @enderror
								</div>
                                <div class="mb-2">
									<label class="mb-2 text-muted" for="password">Password</label>
									<input id="password" type="password" class="form-control" name="password" value="">
									@error('password')
                                        <small class="p-0 m-0 text-danger">
                                            {{ $message }}
                                        </small>
                                        @enderror
								</div>
								<div class="mb-2">
									<div class="mb-2 w-100">
										<label class="text-muted" for="password">Confirmed Password</label>
									</div>
									<input id="password" type="password" class="form-control" name="confirmed_password">
								    @error('confirmed_password')
                                        <small class="p-0 m-0 text-danger">
                                            {{ $message }}
                                        </small>
                                        @enderror
								</div>

								<div class="d-flex align-items-center  justify-content-sm-center">
									<button type="submit" class="btn btn-outline-primary text-center w-50">
										Register
									</button>
                                    <input type="reset" class="btn btn-outline-danger ms-2 w-50" value="Cancel">
								</div>
							</form>
						</div>
						<div class="card-footer py-3 border-0" style="background-color: rgb(198, 198, 198);">
							<div class="text-center">
								Already have an account? <a href="{{ route('login') }}" class="">Login</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
    </section>
@endsection
