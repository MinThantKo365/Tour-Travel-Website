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
                <div class="row justify-content-center ">
                    <div class="col-md">
                        <div class="card shadow-sm border-2 border-dark">
                            <div class="card-header text-light text-center" style="background: #14213D">
                                <h4 class="mb-0">{{ $hotel->name }}</h4>
                            </div>

                            <div class="card-body">
                                {{-- {{ route('add_rooms') }} --}}
                                <form action="{{ route('add_room_post',$hotel->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <div class="mb-3 row">
                                        <label for="name" class="col-sm-2 col-form-label">Room Code</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" id="name" name="name"
                                                placeholder="Insert room code here">
                                        </div>
                                    </div>

                                    <div class="mb-3 row">
                                        <label for="room_type" class="col-sm-2 col-form-label">Room Type</label>
                                        <div class="col-sm-10">
                                            <input class="form-control"  type="text" id="room_type" name="room_type" rows="4"
                                                placeholder="Add some room type like (Single, Double, Suite) here">
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="capacity" class="col-sm-2 col-form-label">Available Rooms</label>
                                        <div class="col-sm-10">
                                            <input class="form-control" id="capacity" name="capacity" rows="4"
                                                placeholder="Add available rooms here"></input>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="price_per_night" class="col-sm-2 col-form-label">Price</label>
                                        <div class="col-sm-10">
                                            <input class="form-control" id="price_per_night" name="price_per_night" rows="4"
                                                placeholder="Add Price Per Night here"></input>
                                        </div>
                                    </div>
                                    {{-- <div class="mb-3 row">
                                        <label for="location" class="col-sm-2 col-form-label">Address</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" id="location" name="address"
                                                placeholder="Insert location here">
                                        </div>
                                    </div> --}}
                                    <div class="mb-3 row">
                                        <label for="img-files" class="col-sm-2 col-form-label">Images</label>
                                        <div class="col-sm-10 position-relative">
                                            <!-- File input with hidden text -->
                                            <input type="file" class="form-control" id="img-files" name="image_path"
                                                accept="image/*"> 
                                            <!-- Image previews -->
                                            <div id="preview-container" class="d-flex flex-wrap gap-2 mt-3"></div>
                                        </div>
                                    </div>

                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                        <button type="reset" class="btn btn-outline-danger">Cancel</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <script>
        // Image preview
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('img-files');
            const previewContainer = document.getElementById('preview-container');

            input.addEventListener('change', function() {
                const file = input.files[0]; // only the first selected file
                previewContainer.innerHTML = ''; // clear previous preview

                if (file && file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.classList.add('img-thumbnail');
                        img.style.width = '150px';
                        img.style.height = '150px';
                        img.style.objectFit = 'cover';
                        previewContainer.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Optional: clear preview on form reset
            const form = input.closest('form');
            if (form) {
                form.addEventListener('reset', () => {
                    previewContainer.innerHTML = '';
                });
            }
        });
    </script>
@endsection
