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
        <section>
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="d-flex align-items-center ms-2">
                    <i class="fa-regular fa-user fs-2 text-light me-2"></i>
                    <h2 class="text-light mb-0 fw-bold">Admins</h2>
                </div>
                <div class="text-center">
                    <a href="{{ route('add_new_admin') }}" class="btn btn-outline-light mx-2">
                        <i class="fa fa-plus me-1"></i>Add new account
                    </a>
                </div>
            </div>
            <hr class="border-light opacity-50 mb-2 mt-0">
            <table class="table table-dark table-hover rounded" style="border-radius: 15px; overflow: hidden;">
                <thead>
                    <tr>
                        <th scope="col">Number</th>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Roles</th>
                        <th scope="col">Verified_at</th>
                        <th scope="col">Status</th>
                        <th scope="col">Suspend</th>
                        <th scope="col">Remove</th>
                    </tr>
                </thead>
                @foreach ($admin as $key => $a)
                    <tr>
                        <th scope="row" class="ms-1">{{ $key + 1 }}</th>
                        <td>{{ $a->name }}</td>
                        <td>{{ $a->email }}</td>
                        <td>{{ ucwords(str_replace('_', ' ', $a->role)) }}</td>
                        <td>{{ $a->email_verified_at == null ? 'Not Verified' : $a->email_verified_at->format('d-m-Y H:i') }}
                        </td>
                        <td>{{ $a->account_status == null ? 'Active' : ($a->account_status == 'active' ? 'Active' : ucfirst($a->account_status)) }}
                        </td>
                        <td>
                            @if ($a->role == 'super_admin' || $a->id == Auth::user()->id)
                                <a class="btn btn-outline-light btn-md disabled" tabindex="-1"
                                    aria-disabled="true">Disabled</a>
                            @elseif ($a->account_status == 'suspended')
                                <div>
                                    {{-- {{ $u->id }} --}}
                                    <form action="{{ route('unsuspendUser', $a->id) }}" method="get">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-success btn-md">Unsuspend</button>
                                    </form>
                                </div>
                            @else
                                <div>
                                    {{-- {{ $u->id }} --}}
                                    <form action="{{ route('suspendUser', $a->id) }}" method="get">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger btn-md">Suspend</button>
                                    </form>
                                </div>
                            @endif
                        </td>
                        <td>
                            @if ($a->role == 'super_admin' || $a->id == Auth::user()->id)
                                <a class="btn btn-outline-light btn-md disabled" tabindex="-1"
                                    aria-disabled="true">Disabled</a>
                            @else
                                <!-- Button trigger modal -->
                                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal"
                                    data-bs-target="#exampleModal{{ $a->id }}">
                                    Remove
                                </button>

                                <!-- Modal -->

                                <form action="{{ route('deleteUser', $a->id) }}" class="modal fade"
                                    id="exampleModal{{ $a->id }}" tabindex="-1" aria-labelledby="exampleModalLabel"
                                    method="get" aria-hidden="true">\

                                    <div class="modal-dialog">
                                        <div class="modal-content" style="background: #14213D">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Are you sure to remove
                                                    this user?</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close" style="filter: brightness(0) invert(1);"></button>
                                            </div>
                                            <div class="modal-body row ms-1">
                                                Username: {{ $a->name }}
                                                <br>
                                                Email: {{ $a->email }}
                                                <br>
                                                Role: {{ ucwords(str_replace('_', ' ', $a->role)) }}
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-danger">Save changes</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </table>
        </section>
        @if ($admin->lastPage() > 1)
            <div class="d-flex justify-content-center my-4">
                <div style="background: none;">
                    <ul class="pagination" style="background-color: transparent;">
                        {{-- Previous Button --}}
                        <li class="page-item {{ $admin->onFirstPage() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $admin->previousPageUrl() ?? '#' }}" tabindex="-1">
                                << /a>
                        </li>
                        @for ($i = 1; $i <= $admin->lastPage(); $i++)
                            <li class="page-item {{ $i == $admin->currentPage() ? 'active' : '' }}">
                                <a class="page-link" href="{{ $admin->url($i) }}"
                                    @if ($i == $admin->currentPage()) style="background-color: #14213D; border-color: #14213D; color: #fff;" @endif>{{ $i }}</a>
                            </li>
                        @endfor
                        {{-- Next Button --}}
                        <li class="page-item {{ $admin->currentPage() == $admin->lastPage() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $admin->nextPageUrl() ?? '#' }}">></a>
                        </li>
                    </ul>
                </div>
            </div>
        @endif
    </div>
@endsection
