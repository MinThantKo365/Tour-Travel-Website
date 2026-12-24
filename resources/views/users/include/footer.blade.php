<!-- Remove the container if you want to extend the Footer to full width. -->

  <footer class=" text-center text-lg-start text-white">
    <!-- Grid container -->
    <div class="container p-4">
      <!--Grid row-->
      <div class="row my-4">
        <!--Grid column-->
        <div class="col-lg-3 col-md-6 mb-4 mb-md-0">

          <div class="rounded-circle shadow-1-strong d-flex align-items-center justify-content-center mb-4 mx-auto" style="width: 150px; height: 150px;">
            <img src="{{ asset('images/logo.png') }}" height="50" alt=""
                 loading="lazy" />
          </div>

          {{-- <p class="text-center">Homless animal shelter The budgetary unit of the Capital City of Warsaw</p> --}}

          <ul class="list-unstyled d-flex flex-row justify-content-center">
            <li>
              <a class="text-white px-2 fs-2" href="#!">
                <i class="fab fa-facebook-square"></i>
              </a>
            </li>
            <li>
              <a class="text-white px-2 fs-2" href="#!">
                <i class="fab fa-instagram"></i>
              </a>
            </li>
            <li>
              <a class="text-white ps-2 fs-2" href="#!">
                <i class="fab fa-youtube"></i>
              </a>
            </li>
          </ul>

        </div>
        <!--Grid column-->

        <!--Grid column-->
        <div class="col-lg-2 col-md-6 mb-4 mb-md-0">
          <h5 class="text-uppercase mb-4">Site map</h5>

          <ul class="list-unstyled">
            <li class="mb-2">
              <a href="{{ route('home') }}" class="">Home</a>
            </li>
            <li class="mb-2">
              <a href="{{ route('tour') }}" class="">Tours</a>
            </li>
            <li class="mb-2">
              <a href="{{ route('blog') }}" class="">Blogs</a>
            </li>
            <li class="mb-2">
              <a href="{{ route('travelInformation') }}" class="">
                Travel Info</a>
            </li>
            
            {{-- <li class="mb-2">
              <a href="#!" class="text-white">Help with walks</a>
            </li>
            <li class="mb-2">
              <a href="#!" class="text-white">Volunteer activities</a>
            </li> --}}
          </ul>
        </div>
        <!--Grid column-->

        <!--Grid column-->
        <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
          <h5 class="text-uppercase mb-4">Supports</h5>
          <ul class="list-unstyled">
            <li class="mb-2">
              <a href="#!" class="">Help</a>

            </li>
            <li class="mb-2">
              <a href="#!" class="">Term & conditions</a>
            </li>
            <li class="mb-2">
              <a href="{{ route('contactUs') }}" class="">Contact Us</a>
            </li>
            <li class="mb-2">
              <a href="#!" class="">About Us</a>
            </li>
             {{-- <li class="mb-2">
              <a href="#!" class="">Jobs</a>
            </li> --}}
            {{-- <li class="mb-2">
              <a href="#!" class="text-white">Tenders</a>
            </li>
            <li class="mb-2">
              <a href="#!" class="text-white">Contact</a>
            </li> --}}
          </ul>
        </div>
        <!--Grid column-->

        <!--Grid column-->
        <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
          <h5 class="text-uppercase mb-4">Contact</h5>

          <ul class="list-unstyled">
            <li>
              <p><i class="fas fa-map-marker-alt pe-2"></i>No.56, Sanchaung Street, Sanchaung Township, Yangon</p>
            </li>
            <li>
              <p><i class="fas fa-phone pe-2"></i>+95 9265660312</p>
            </li>
            <li>
              <p><i class="fas fa-envelope pe-2 mb-0"></i>mysticnaturemm@gmail.com</p>
            </li>
          </ul>
        </div>
        <!--Grid column-->
      </div>
      <!--Grid row-->
    </div>
    <!-- Grid container -->

    <!-- Copyright -->
    <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.2)">
   2025 Mystic Nature MM &copy; All rights reserved
    </div>
    <!-- Copyright -->
  </footer>
<!-- End of .container -->
