@extends('admin.layout')
@section('content')

    <div class="container-fluid">
        @if ($msg_count == 0)
            <div class="h3 p-0 m-0">
                <div class="alert alert-danger text-center">
                    No contact messages was found!
                </div>
            </div>
            @else
            <div class="row">
                <div>
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center shadow-sm"
                            role="alert">
                            <i class="fa-solid fa-circle-check me-2 fs-4"></i> <!-- Bootstrap Icon -->
                            <div class="flex-grow-1">
                                <strong>Success!</strong> {{ session('success') }}
                            </div>
                            <button type="button" class="btn-close ms-2" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                </div>
        <h3 class="text-center text-light">Contact Messages</h3>
        <div class="row px-4 mb-4 mt-2">
            @foreach ($message as $msg)
                <div class="col-12 mb-3">
                    <div class="card border-0 w-100" id="card-msg">
                        <div class="card-body d-flex">
                            <!-- Profile image -->
                            <img src="{{ asset($msg->user->profile_img == null ? 'images/default.jpg' : 'profile_images/' . $msg->user->profile_img) }}"
                                alt="Profile Image" class="rounded-circle me-3"
                                style="width: 50px; height: 50px; object-fit: cover;">

                            <!-- Message content -->
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center mb-1">
                                    <h6 class="mb-0 me-2">{{ $msg->user->name }}</h6>
                                    <span class="text-muted small">({{ $msg->user->email }})</span>
                                </div>

                                <p class="mb-1 text-dark" style="font-size: 14px;">
                                    {{ $msg->contact_message }}
                                </p>

                                <small class="text-muted" style="font-size: 11px;">
                                    {{ $msg->created_at->format('M d, Y h:i A') }}
                                </small>

                                <div class="mt-2">
                                    <form action="{{ route('deleteContactMsg', $msg->id) }}" method="get" class="d-inline">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-danger">Remove Message</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif
      @if ($message->lastPage() > 1)
            <div class="d-flex justify-content-center my-4">
                <div style="background: none;">
                    <ul class="pagination" style="background-color: transparent;">
                        {{-- Previous Button --}}
                        <li class="page-item {{ $message->onFirstPage() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $message->previousPageUrl() ?? '#' }}" tabindex="-1"> <i class="fa-solid fa-angle-left"></i>
                            </a>
                        </li>
                        @for ($i = 1; $i <= $message->lastPage(); $i++)
                            <li class="page-item {{ $i == $message->currentPage() ? 'active' : '' }}">
                                <a class="page-link" href="{{ $message->url($i) }}"
                                    @if ($i == $message->currentPage()) style="background-color: #14213D; border-color: #14213D; color: #fff;" @endif>{{ $i }}</a>
                            </li>
                        @endfor
                        {{-- Next Button --}}
                        <li class="page-item {{ $message->currentPage() == $message->lastPage() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $message->nextPageUrl() ?? '#' }}"><i class="fa-solid fa-angle-right"></i></a>
                        </li>
                    </ul>
                </div>
            </div>
        @endif
        </div>
@endsection
