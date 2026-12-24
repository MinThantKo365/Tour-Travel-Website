@extends('users.layout')
@section('content')
    <div class="pt-2 mt-1">
        @if (session('success'))
            <div class="alert alert-success text-success alert-dismissible fade show" role="alert">
                <ul class="mb-0" style="list-style-type: square;">
                    {{ session('success') }}
                </ul>
                <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger text-danger bg-dark alert-dismissible fade show" role="alert">
                <ul class="mb-0" style="list-style-type: square;">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"
                    aria-label="Close"></button>
            </div>
        @endif
    </div>
    <section class="login-wr">
        <div class="container-lg pb-5 mb-5">
            <div class="row justify-content-center ">
                <div class="col-md-8 ">
                    <div class="card shadow-sm border-2 border-dark">
                        <div class="card-header text-light text-center" style="background: #14213D">
                            <h4 class="mb-0">Create Blog</h4>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('createBlogPost') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="mb-3 row">
                                    <label for="title" class="col-sm-2 col-form-label">Title</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="title" name="title"
                                            placeholder="Insert title here">
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label for="content" class="col-sm-2 col-form-label">Content</label>
                                    <div class="col-sm-10">
                                        <textarea class="form-control" id="content" name="content" rows="4" placeholder="Add some content here"></textarea>
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label for="img-files" class="col-sm-2 col-form-label">Images</label>
                                    <div class="col-sm-10 position-relative">
                                        <!-- File input with hidden text -->
                                        <input type="file" class="form-control" id="img-files" name="blog_img[]" multiple
                                         accept="image/*"  style="color: transparent;">

                                        <!-- Custom file count/message shown over the input -->
                                        {{-- <small id="file-count" class="text-muted ms-1 position-absolute"
                                            style="top: 50%; transform: translateY(-50%); left: 12px; pointer-events: none; z-index: 1;">
                                            No file chosen
                                        </small> --}}

                                        <!-- Image previews -->
                                        <div id="preview-container" class="d-flex flex-wrap gap-2 mt-3"></div>
                                    </div>
                                </div>

                                <div class="text-end">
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
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('img-files');
            const previewContainer = document.getElementById('preview-container');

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
