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
                                <h4 class="mb-0">Hotel</h4>
                            </div>

                            <div class="card-body">
                                <form action="{{ route('create_hotel') }}" method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <div class="mb-3 row">
                                        <label for="name" class="col-sm-2 col-form-label">Hotel Name</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" id="name" name="name"
                                                placeholder="Insert name here">
                                        </div>
                                    </div>

                                    <div class="mb-3 row">
                                        <label for="description" class="col-sm-2 col-form-label">Description</label>
                                        <div class="col-sm-10">
                                            <textarea class="form-control" id="description" name="description" rows="4"
                                                placeholder="Add some description here"></textarea>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="phone" class="col-sm-2 col-form-label">Phone</label>
                                        <div class="col-sm-10">
                                            <input class="form-control" id="phone" name="phone" rows="4"
                                                placeholder="Add phone number here"></input>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="email" class="col-sm-2 col-form-label">Email</label>
                                        <div class="col-sm-10">
                                            <input type="email" class="form-control" id="email" name="email"
                                                rows="4" placeholder="Add email here"></input>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="location" class="col-sm-2 col-form-label">Address</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" id="location" name="address"
                                                placeholder="Insert location here">
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <div id="map" style="height: 400px;" class=""></div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="latitude" class="col-sm-2 col-form-label">Latitude</label>
                                        <div class="col-sm-10">
                                            <input type="text"name="latitude" class="form-control" id="latitude"
                                                placeholder="Latitude" readonly>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="longitude" class="col-sm-2 col-form-label">Longitude</label>
                                        <div class="col-sm-10">
                                            <input type="text" name="longitude" class="form-control" id="longitude"
                                                placeholder="Longitude" readonly>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="img-files" class="col-sm-2 col-form-label">Images</label>
                                        <div class="col-sm-10 position-relative">
                                            <!-- File input with hidden text -->
                                            <input type="file" class="form-control" id="img-files" name="h_image"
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
        // Initialize map
        // Initialize map at Bagan
        var map = L.map('map').setView([21.1717, 94.8585], 13);

        // Add OpenStreetMap layer
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            // attribution: '© OpenStreetMap'
        }).addTo(map);

        var marker;

        // Function to set marker and update inputs
        function setMarker(lat, lng) {
            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;

            if (marker) {
                map.removeLayer(marker);
            }
            marker = L.marker([lat, lng]).addTo(map);
            map.setView([lat, lng], 14); // zoom to location
        }

        // Click on map to pick location
        map.on('click', function(e) {
            setMarker(e.latlng.lat, e.latlng.lng);
        });

        // Search when user presses Enter in the location input
        document.getElementById('location').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault(); // stop form submit
                var location = this.value;

                // Call Nominatim API
                fetch("https://nominatim.openstreetmap.org/search?format=json&q=" + location)
                    .then(response => response.json())
                    .then(data => {
                        if (data && data.length > 0) {
                            var lat = data[0].lat;
                            var lon = data[0].lon;
                            setMarker(lat, lon);
                        } else {
                            alert("Location not found!");
                        }
                    });
            }
        });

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
