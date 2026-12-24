<header class="head">
    <nav class="navUser">
        <a href="{{ route('home') }}" class="nav__logo" style="color: white"><img src="{{ asset('images/logo.png') }}"
                alt="Logo"></a>
        <div class="nav__menu" id="nav-menu">
            <ul class="nav__list">
                <li>
                    <a href="{{ route('home') }}" class="nav__link">Home</a>
                </li>

                <li>
                    <a href="{{ route('tour') }}" class="nav__link">Tours</a>
                </li>

                <li>
                    <a href="{{ route('blog') }}" class="nav__link">Blogs</a>
                </li>

                <li>
                    <a href="{{ route('travelInformation') }}" class="nav__link">Travel Info</a>
                </li>

                {{-- <li>
                    <a href="{{ route('rent') }}" class="nav__link">Rents</a>
                </li> --}}
                {{-- <li>
                     <a href="#" class="nav__link">Contact</a>
                  </li> --}}
                <li>
                    <a href="{{ route('contactUs') }}" class="nav__link">Contact Us</a>
                </li>
            </ul>


            <div class="nav__close" id="nav-close">
                <i class="ri-close-large-line"></i>
            </div>
        </div>
        @if (Auth::user())
            <div class="nav__actions">
            <div class="dropdown__nav" id="dropdown">
                <div class="dropdown__profile">
                <div class="dropdown__names">
                    <h3>{{ Auth::user()->name }}</h3>
                </div>

                <div class="dropdown__image">
                    <img src="{{ asset(Auth::user()->profile_img == null ? 'images/default.jpg' : 'profile_images/'. Auth::user()->profile_img)}}" alt="image">
                </div>
                </div>

                <div class="dropdown__list">
                <a href="{{ route('userProfile') }}" class="dropdown__link">
                    <i class="ri-user-line"></i>
                    <span>Profile</span>
                </a>

                <a href="{{ route('history') }}" class="dropdown__link">
                    <i class="ri-time-line"></i>
                    <span>History</span>
                </a>

                <a href="{{ route('saved_tours') }}" class="dropdown__link">
                    <i class="fa-solid fa-bell"></i>
                    <span>Notification</span>
                </a>

                {{-- <a href="#" class="dropdown__link">
                    <i class="fa-solid fa-bell"></i>
                    <span>Notification</span>
                </a> --}}

                <a href="{{ route('logout') }}" class="dropdown__link">
                    <i class="ri-logout-box-r-line"></i>
                    <span>Logout</span>
                </a>
                </div>
            </div>

            <div class="nav__toggle" id="nav-toggle">
                <i class="fa-solid fa-bars"></i>
            </div>
            </div>
        @else
            <div class="nav__actions">
            <a href="{{ route('login') }}" class="btn btn-outline-primary">Sign In</a> |
            <a href="{{ route('register') }}" class="btn btn-outline-primary">Sign Up</a>

            <div class="nav__toggle" id="nav-toggle">
                <i class="fa-solid fa-bars"></i>
            </div>
            </div>
        @endif
    </nav>

</header>
