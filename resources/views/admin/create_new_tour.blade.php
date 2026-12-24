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

        {{-- @if ($err->any())
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center shadow-sm" role="alert"
                style="border-left: 6px solid #dc3545;">
                <i class="bi bi-exclamation-triangle-fill me-2 fs-4 text-danger"></i>
                <div class="flex-grow-1">
                    <ul class="mb-0 ps-3" style="list-style-type: square;">
                        @foreach ($err->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" class="btn-close ms-2" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif --}}
    </div>
    <div class="py-2">
        <section class="container-fluid">
            <div class="container-lg pb-5 mb-5">
                <div class="row justify-content-center ">
                    <div class="col-md">
                        <div class="card shadow-sm border-2 border-dark">
                            <div class="card-header text-light text-center" style="background: #14213D">
                                <h4 class="mb-0">Crate New Tour</h4>
                            </div>

                            <div class="card-body">
                                <form action="{{ route('create_tour_post') }}" method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <div class="mb-3 row">
                                        <label for="name" class="col-sm-2 col-form-label">Title Name</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" id="name" name="title"
                                                placeholder="Insert title here">
                                            @error('title')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="mb-3 row">
                                        <label for="description" class="col-sm-2 col-form-label">Description</label>
                                        <div class="col-sm-10">
                                            <textarea class="form-control" id="description" name="description" rows="4"
                                                placeholder="Add some description here"></textarea>
                                            @error('description')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="guide" class="col-sm-2 col-form-label">Guide</label>
                                        <div class="col-sm-10">
                                            <select class="form-select" id="guide" name="guide">
                                                <option value="">Select a guide</option>
                                                @foreach ($guide as $g)
                                                    <option value="{{ $g->id }}">{{ $g->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('guide')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="driver" class="col-sm-2 col-form-label">Driver</label>
                                        <div class="col-sm-10">
                                            <select class="form-select" id="driver" name="driver">
                                                <option value="">Select a driver</option>
                                                @foreach ($driver as $d)
                                                    <option value="{{ $d->id }}">{{ $d->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('driver')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="hotel" class="col-sm-2 col-form-label">Hotel</label>
                                        <div class="col-sm-10">
                                            <select class="form-select" id="hotel" name="hotel">
                                                <option value="">Select a hotel</option>
                                                @foreach ($hotel as $h)
                                                    <option value="{{ $h->id }}">{{ $h->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('hotel')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="duration" class="col-sm-2 col-form-label">Duration</label>
                                        <div class="col-sm-10">
                                            <input type="number" class="form-control" id="duration" name="duration"
                                                placeholder="Insert duration here">
                                            @error('duration')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="price" class="col-sm-2 col-form-label">Price</label>
                                        <div class="col-sm-10">
                                            <input type="number" class="form-control" id="price" name="price"
                                                placeholder="Insert price here">
                                                @error('price')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="cover_img" class="col-sm-2 col-form-label">Cover Image</label>
                                        <div class="col-sm-10 position-relative">
                                            <!-- File input with hidden text -->
                                            <input type="file" class="form-control" id="cover_img" name="cover_img"
                                                accept="image/*">
                                            @error('cover_img')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                            <!-- Image previews -->
                                            <div id="preview-container" class="d-flex flex-wrap gap-2 mt-3"></div>
                                        </div>

                                    </div>
                                    <div class="mb-3 row">
                                        <label for="tour_img" class="col-sm-2 col-form-label">Tours Image</label>
                                        <div class="col-sm-10 position-relative">
                                            <!-- File input with hidden text -->
                                            <input type="file" class="form-control" id="tour_img" name="tour_img[]"
                                                accept="image/*" multiple>
                                            @error('tour_img')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                            <!-- Image previews -->
                                            <div id="preview-container-2" class="d-flex flex-wrap gap-2 mt-3"></div>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="tot" class="col-sm-2 col-form-label">Type of tours</label>
                                        <div class="col-sm-10">
                                            <select class="form-select" id="tot" name="tot">
                                                <option value="">Select a type of tour</option>
                                                <option value="family_tour">Family Tour</option>
                                                <option value="group_tour">Group Tour</option>
                                                <option value="private_tour">Private Tour</option>
                                                <option value="corporate_tour">Corporate Tour</option>
                                            </select>
                                            @error('tot')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="a_seat" class="col-sm-2 col-form-label">Available Seats</label>
                                        <div class="col-sm-10">
                                            <input type="number" class="form-control" id="a_seat"
                                                name="available_seats" placeholder="Insert available seat here">
                                            @error('available_seats')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="start_date" class="col-sm-2 col-form-label">Start Date</label>
                                        <div class="col-sm-10">
                                            <input type="date" name="start_date" class="form-control" id="start_date"
                                                placeholder="Start date">
                                            @error('start_date')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="end_date" class="col-sm-2 col-form-label">End Date</label>
                                        <div class="col-sm-10">
                                            <input type="date" name="end_date" class="form-control" id="end_date"
                                                placeholder="End date">
                                            @error('end_date')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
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
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('cover_img');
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


        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('tour_img');
            const previewContainer = document.getElementById('preview-container-2');

            let imageFiles = [];
            let fileIdCounter = 0;

            // Function to update the real input.files using DataTransfer
            function updateInputFiles() {
                const dataTransfer = new DataTransfer();
                imageFiles.forEach(f => dataTransfer.items.add(f.file));
                input.files = dataTransfer.files;
            }

            // Function to render previews
            function renderPreviews() {
                previewContainer.innerHTML = ''; // clear all previews

                imageFiles.forEach(({
                    id,
                    file
                }) => {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const previewBox = document.createElement('div');
                        previewBox.classList.add('position-relative');
                        previewBox.style.width = '150px';
                        previewBox.style.marginRight = '10px';
                        previewBox.style.marginBottom = '10px';
                        previewBox.dataset.id = id;

                        previewBox.innerHTML = `
                    <img src="${e.target.result}" class="img-thumbnail" style="width: 100%; height: 150px; object-fit: cover;">
                    <button type="button" class="btn-close position-absolute top-0 end-0 bg-secondary" aria-label="Remove"></button>
                `;

                        previewContainer.appendChild(previewBox);

                        // Remove button click handler
                        previewBox.querySelector('button').addEventListener('click', () => {
                            imageFiles = imageFiles.filter(f => f.id !== id);
                            renderPreviews();
                            updateInputFiles();
                        });
                    };
                    reader.readAsDataURL(file);
                });
            }

            // On file input change, add new files to imageFiles and update previews + input.files
            input.addEventListener('change', function() {
                const files = Array.from(input.files).filter(file => file.type.startsWith('image/'));

                files.forEach(file => {
                    // Avoid duplicates by name and size
                    const exists = imageFiles.some(f => f.file.name === file.name && f.file.size ===
                        file.size);
                    if (!exists) {
                        imageFiles.push({
                            id: fileIdCounter++,
                            file
                        });
                    }
                });

                renderPreviews();
                updateInputFiles();

            });

            // Optional: Clear previews and files on form reset
            const form = input.closest('form');
            form.addEventListener('reset', () => {
                imageFiles = [];
                renderPreviews();
                updateInputFiles();
            });
        });
    </script>
@endsection
