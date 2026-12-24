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
                <h2 class="text-light mb-0 fw-bold">All Bookings</h2>
            </div>
            <hr class="border-light opacity-50 mb-2 mt-0">
            @if ($booking_count == 0)
                <table class="table table-dark table-hover rounded" style="border-radius: 15px; overflow: hidden;">
                    <thead>
                        <tr>
                            <th scope="col">No.</th>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Amount</th>
                            <th scope="col">Booking Status</th>
                            <th scope="col">Status</th>
                            <th scope="col">Detail</th>
                        </tr>
                    </thead>
                    <tr>
                        <td colspan="7" class="text-center text-muted">Booking data not found.</td>
                    </tr>
                </table>
            @else
                <table class="table table-dark table-hover rounded" style="border-radius: 15px; overflow: hidden;">
                    <thead>
                        <tr>
                            <th scope="col">No.</th>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Amount</th>
                            <th scope="col">Booking Status</th>
                            <th scope="col">Status</th>
                            <th scope="col">Detail</th>
                        </tr>
                    </thead>
                    @foreach ($booking as $key => $u)
                        <tr>
                            <th scope="row" class="ms-1">{{ $key + 1 }}</th>
                            <td>{{ $u->user->name }}</td>
                            <td>{{ $u->user->email }}</td>
                            <td>{{ $u->payments->first()->amount ?? 'Failed' }}</td>
                            <td>{{ ucwords($u->status) }}</td>
                            <td>{{ $u->payments->first()?->status ? ucwords($u->payments->first()->status) : 'Failed' }}
                            </td>

                            <td><a href="{{ route('admin_booking_detail',$u->id) }}" class="btn btn-outline-primary">View</a>
                            </td>
                        </tr>
                    @endforeach
                </table>
            @endif
        </section>
        @if ($booking->lastPage() > 1)
            <div class="d-flex justify-content-center my-4">
                <div style="background: none;">
                    <ul class="pagination" style="background-color: transparent;">
                        {{-- Previous Button --}}
                        <li class="page-item {{ $booking->onFirstPage() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $booking->previousPageUrl() ?? '#' }}" tabindex="-1"> <i
                                    class="fa-solid fa-angle-left"></i>
                            </a>
                        </li>
                        @for ($i = 1; $i <= $booking->lastPage(); $i++)
                            <li class="page-item {{ $i == $booking->currentPage() ? 'active' : '' }}">
                                <a class="page-link" href="{{ $booking->url($i) }}"
                                    @if ($i == $booking->currentPage()) style="background-color: #14213D; border-color: #14213D; color: #fff;" @endif>{{ $i }}</a>
                            </li>
                        @endfor
                        {{-- Next Button --}}
                        <li class="page-item {{ $booking->currentPage() == $booking->lastPage() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $booking->nextPageUrl() ?? '#' }}"><i
                                    class="fa-solid fa-angle-right"></i></a>
                        </li>
                    </ul>
                </div>
            </div>
        @endif
    </div>
@endsection
