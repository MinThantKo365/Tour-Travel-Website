@extends('admin.layout')
@section('content')

<div class="m-2">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center shadow-sm" role="alert"
            style="border-left: 6px solid #28a745;">
            <i class="bi bi-check-circle-fill me-2 fs-4 text-success"></i>
            <div class="flex-grow-1">
                {{ session('success') }}
            </div>
            <button type="button" class="btn-close ms-2" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center shadow-sm" role="alert"
            style="border-left: 6px solid #dc3545;">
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

<div class="py-2">
    <section class="container-fluid">
        <div class="container-lg pb-5 mb-5">
            <div class="row justify-content-center">
                <div class="col-md">
                    <div class="card shadow-sm border-2 border-dark">
                        <div class="card-header text-light text-center" style="background: #14213D">
                            <h4 class="mb-0">Edit Hotel</h4>
                        </div>

                        <div class="card-body">

                            <form action="{{ route('editTi', $travel_info->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                {{-- Hotel Name --}}
                                <div class="mb-3 row">
                                    <label class="col-sm-2 col-form-label">Title</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control"
                                            name="title" placeholder="Insert travel info title"
                                            value="{{ old('title', $travel_info->title) }}">
                                    </div>
                                </div>

                                {{-- Description --}}
                                <div class="mb-3 row">
                                    <label class="col-sm-2 col-form-label">Description</label>
                                    <div class="col-sm-10">
                                        <textarea class="form-control" name="description" rows="4"
                                            placeholder="Add some description">{{ old('description', $travel_info->description) }}</textarea>
                                    </div>
                                </div>

                        

                              

                                <div class="text-center mt-4">
                                    <button type="submit" class="btn btn-primary px-4">Update</button>
                                    <a href="{{ url()->previous() }}" class="btn btn-outline-danger px-4">Cancel</a>
                                </div>
                            </form>

                        </div> {{-- card-body --}}
                    </div> {{-- card --}}
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
