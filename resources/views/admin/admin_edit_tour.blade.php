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
    </div>

    <section class="container-fluid py-2">
        <div class="container-lg pb-5 mb-5">
            <div class="row justify-content-center">
                <div class="col-md">
                    <div class="card shadow-sm border-2 border-dark">
                        <div class="card-header text-light text-center" style="background: #14213D">
                            <h4 class="mb-0">Edit Tour</h4>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('admin_edit_tour_post', $tour->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf

                                {{-- Title --}}
                                <div class="mb-3 row">
                                    <label for="title" class="col-sm-2 col-form-label">Title Name</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="title" name="title"
                                            value="{{ old('title', $tour->title) }}">
                                        @error('title')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Description --}}
                                <div class="mb-3 row">
                                    <label for="description" class="col-sm-2 col-form-label">Description</label>
                                    <div class="col-sm-10">
                                        <textarea class="form-control" id="description" name="description" rows="4">{{ old('description', $tour->description) }}</textarea>
                                        @error('description')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Guide --}}
                                <div class="mb-3 row">
                                    <label for="guide" class="col-sm-2 col-form-label">Guide</label>
                                    <div class="col-sm-10">
                                        <select class="form-select" id="guide" name="guide_id">
                                            <option value="">Select a guide</option>
                                            @foreach ($guides as $g)
                                                <option value="{{ $g->id }}"
                                                    @if ($tour->guide_id == $g->id) selected @endif>{{ $g->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('guide_id')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Driver --}}
                                <div class="mb-3 row">
                                    <label for="driver" class="col-sm-2 col-form-label">Driver</label>
                                    <div class="col-sm-10">
                                        <select class="form-select" id="driver" name="driver_id">
                                            <option value="">Select a driver</option>
                                            @foreach ($drivers as $d)
                                                <option value="{{ $d->id }}"
                                                    @if ($tour->driver_id == $d->id) selected @endif>{{ $d->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('driver_id')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

            

                                {{-- Duration & Price --}}
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="duration" class="form-label">Duration</label>
                                        <input type="text" class="form-control" id="duration" name="duration"
                                            value="{{ old('duration', $tour->duration) }}">
                                        @error('duration')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="price" class="form-label">Price</label>
                                        <input type="number" class="form-control" id="price" name="price"
                                            value="{{ old('price', $tour->price) }}">
                                        @error('price')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Start & End Dates --}}
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="start_date" class="form-label">Start Date</label>
                                        <input type="date" class="form-control" id="start_date" name="start_time"
                                            value="{{ old('start_time', substr($tour->start_time, 0, 10)) }}" ္>
                                        @error('start_time')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="end_date" class="form-label">End Date</label>
                                        <input type="date" class="form-control" id="end_date" name="end_time"
                                            value="{{ old('end_time', substr($tour->end_time, 0, 10)) }}">
                                        @error('end_time')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Available Seats --}}
                                <div class="mb-3 row">
                                    <label for="available_seats" class="col-sm-2 col-form-label">Available Seats</label>
                                    <div class="col-sm-10">
                                        <input type="number" class="form-control" id="available_seats"
                                            name="available_seats"
                                            value="{{ old('available_seats', $tour->available_seats) }}">
                                        @error('available_seats')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Type of Tour --}}
                                <div class="mb-3 row">
                                    <label for="tot" class="col-sm-2 col-form-label">Type of Tour</label>
                                    <div class="col-sm-10">
                                        <select class="form-select" id="tot" name="type_of_tour">
                                            <option value="">Select a type of tour</option>
                                            <option value="family_tour" @if ($tour->type_of_tour == 'family_tour') selected @endif>
                                                Family Tour</option>
                                            <option value="group_tour" @if ($tour->type_of_tour == 'group_tour') selected @endif>
                                                Group Tour</option>
                                            <option value="private_tour" @if ($tour->type_of_tour == 'private_tour') selected @endif>
                                                Private Tour</option>
                                            <option value="corporate_tour"
                                                @if ($tour->type_of_tour == 'corporate_tour') selected @endif>Corporate Tour</option>
                                        </select>
                                        @error('type_of_tour')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary">Update Tour</button>
                                    <a href="{{ url()->previous() }}" class="btn btn-outline-danger">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
