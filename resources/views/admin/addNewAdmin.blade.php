@extends('admin.layout')
@section('content')
   <section class=" mt-5">
		<div class="container h-100">
			<div class="row justify-content-sm-center h-100">
				<div class="col-xxl-4 col-xl-5 col-lg-5 col-md-7 col-sm-9">
					<div class="card shadow-lg" style="border: 2px solid rgb(0, 0, 0);">
						<div class="card-body p-5 pb-3 pt-4">
							<h1 class="fs-4 card-title fw-bold mb-4 text-center">Create Account</h1>
                            @if (session('error'))
                                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert" style="background: #2d2d2d; border-left: 6px solid #dc3545;">
                                    <i class="bi bi-exclamation-triangle-fill me-2" style="font-size: 1.5rem; color: #dc3545;"></i>
                                    <div class="flex-grow-1 text-white">
                                        {{ session('error') }}
                                    </div>
                                    <button type="button" class="btn-close btn-close-white ms-2" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert" style="background: #e9fbe5; border-left: 6px solid #198754;">
                                    <i class="bi bi-check-circle-fill me-2" style="font-size: 1.5rem; color: #198754;"></i>
                                    <div class="flex-grow-1 text-success">
                                        {{ session('success') }}
                                    </div>
                                    <button type="button" class="btn-close ms-2" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif
							<form method="post" class="needs-validation" novalidate="" autocomplete="off" action="{{ route('add_new_admin_post') }}">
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
										<label class="text-muted" for="role">Role</label>
									</div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="role" id="admin" value="admin" checked>
                                        <label class="form-check-label" for="admin">Admin</label>
                                    </div>
                                    @if (Auth::user()->role == 'super_admin')
                                        <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="role" id="super_admin" value="super_admin">
                                        <label class="form-check-label" for="super_admin">Super Admin</label>
                                    </div>
                                    @else
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="role" id="super_admin" value="super_admin" disabled>
                                        <label class="form-check-label" for="super_admin">Super Admin</label>
                                    </div>
                                    @endif
								    @error('role')
                                        <small class="p-0 m-0 text-danger">
                                            {{ $message }}
                                        </small>
                                        @enderror
								</div>

								<div class="d-flex align-items-center  justify-content-sm-center">
									<button type="submit" class="btn btn-outline-primary text-center w-50">
										Create
									</button>
                                    <input type="reset" class="btn btn-outline-danger ms-2 w-50" value="Cancel">
								</div>
							</form>
						</div>
						{{-- <div class="card-footer py-3 border-0" style="background-color: rgb(198, 198, 198);">
							<div class="text-center">
								Already have an account? <a href="{{ route(name: 'login') }}" class="">Login</a>
							</div>
						</div> --}}
					</div>
				</div>
			</div>
		</div>
    </section>
@endsection
