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


        <section class="mb-4">
            <div class="flex-grow-1 d-flex align-items-center mb-3">
                <i class="fa-solid fa-users fs-2 text-light me-2"></i>
                <h2 class="text-light mb-0 fw-bold">All Users</h2>
            </div>
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="col-md d-flex align-items-center ms-2">
                    <span class="text-light me-2 fw-semibold">Filter:</span>
                    <a href="{{ route('adminUserPage') }}" class="btn btn-outline-light mx-1">
                        All
                    </a>
                    <a href="{{ route('filter_user') }}" class="btn btn-outline-light mx-1">
                        Users
                    </a>
                    <a href="{{ route('filter_driver') }}" class="btn btn-outline-light mx-1">
                        Drivers
                    </a>
                    <a href="{{ route('filter_guide') }}" class="btn btn-outline-light ms-1">
                        Guides
                    </a>
                </div>
                <div class="col-md d-flex align-items-center justify-content-end">
                    <a href="{{ route('add_new_user') }}" class="btn btn-outline-light mx-1">
                        <i class="fa fa-plus me-1"></i>Add new account
                    </a>
                </div>
                <form class="input-group" style="max-width: 300px;" action="{{ route('search_user_email') }}"
                    method="get">
                    <input type="search" class="form-control" placeholder="Search with user email" aria-label="Search"
                        aria-describedby="button-search" name="user_search_btn" />
                    <button class="btn btn-secondary border-1" type="submit" id="button-search">
                        {{-- <i class="fa fa-search me-1"></i> --}}
                        Search
                    </button>
                </form>

            </div>
            <hr class="border-light opacity-50 mb-2 mt-0">
            @if ($user_count == 0)
                <table class="table table-dark table-hover rounded" style="border-radius: 15px; overflow: hidden;">
                    <thead>
                        <tr>
                            <th scope="col">Number</th>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Roles</th>
                            <th scope="col">Verified_at</th>
                            <th scope="col">Status</th>
                            <th scope="col">Change Status</th>
                        </tr>
                    </thead>
                    <tr>
                        <td colspan="7" class="text-center text-muted">User not found.</td>
                    </tr>
                </table>
            @else

            <table class="table table-dark table-hover rounded" style="border-radius: 15px; overflow: hidden;">
                <thead>
                    <tr>
                        <th scope="col">Number</th>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Roles</th>
                        <th scope="col">Verified_at</th>
                        <th scope="col">Status</th>
                        <th scope="col">Change Status</th>
                    </tr>
                </thead>
                @foreach ($users as $key => $u)
                    <tr>
                        <th scope="row" class="ms-1">{{ $key + 1 }}</th>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td>{{ ucfirst($u->role) }}</td>
                        <td>{{ $u->email_verified_at == null ? 'Not Verified' : $u->email_verified_at }}</td>
                        <td>{{ $u->account_status == null ? 'Active' : ($u->account_status == 'active' ? 'Active' : ucfirst($u->account_status)) }}
                        </td>
                        <td>
                            {{-- onsubmit="return confirm('Are you sure you want to delete this user?'); --}}
                            @if ($u->account_status == 'suspended')
                                <div>
                                    {{-- {{ $u->id }} --}}
                                    <form action="{{ route('unsuspendUser', $u->id) }}" method="get">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-success btn-md">Unsuspend</button>
                                    </form>
                                </div>
                            @else
                                <div>
                                    {{-- {{ $u->id }} --}}
                                    <form action="{{ route('suspendUser', $u->id) }}" method="get">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger btn-md">Suspend</button>
                                    </form>
                                </div>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </table>
             @endif
        </section>
        @if ($users->lastPage() > 1)
            <div class="d-flex justify-content-center my-4">
                <div style="background: none;">
                    <ul class="pagination" style="background-color: transparent;">
                        {{-- Previous Button --}}
                        <li class="page-item {{ $users->onFirstPage() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $users->previousPageUrl() ?? '#' }}" tabindex="-1"> <i class="fa-solid fa-angle-left"></i>
                            </a>
                        </li>
                        @for ($i = 1; $i <= $users->lastPage(); $i++)
                            <li class="page-item {{ $i == $users->currentPage() ? 'active' : '' }}">
                                <a class="page-link" href="{{ $users->url($i) }}"
                                    @if ($i == $users->currentPage()) style="background-color: #14213D; border-color: #14213D; color: #fff;" @endif>{{ $i }}</a>
                            </li>
                        @endfor
                        {{-- Next Button --}}
                        <li class="page-item {{ $users->currentPage() == $users->lastPage() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $users->nextPageUrl() ?? '#' }}"><i class="fa-solid fa-angle-right"></i></a>
                        </li>
                    </ul>
                </div>
            </div>
        @endif
    </div>
@endsection
