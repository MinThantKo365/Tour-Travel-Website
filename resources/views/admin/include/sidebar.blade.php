<div class="Adminsidebar">
    <div class="logo-details ms-1">
        <img src="{{ asset('images/logo.png') }}" alt="" class="mb-1" style="width: 50px;" height="40px;">
        <span class="logo_name"
            style="font-family:'Times New Roman', Times, serif ; font-size: 20px;">MysticNatureBagan</span>
    </div>
    <ul class="ad">
        <li>
            <a href="{{ route('admin_home') }}" class="active">
                <i class="fa-solid fa-table-columns"></i>
                <span class="links_name">Dashboard</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin_tour') }}">
                <i class="fa-solid fa-map-location-dot"></i>
                <span class="links_name">Tours</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin_blog') }}">
                <i class="fa-solid fa-image-portrait"></i>
                <span class="links_name">Blogs</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin_travelInformation') }}">
                <i class="fa-solid fa-passport"></i>
                <span class="links_name">Travel Information</span>
            </a>
        </li>


        {{-- <li>
            <a href="#">
                <i class="fa-solid fa-retweet"></i>
                <span class="links_name">Rents</span>
            </a>
        </li> --}}
        <li>
            <a href="{{ route('admin_booking') }}">
                <i class="fa-solid fa-book-open-reader"></i>
                <span class="links_name">Bookings</span>
            </a>
        </li>
        <li>
            <a href="{{ route('adminContactMsg') }}">
                <i class="fa-regular fa-envelope"></i>
                <span class="links_name">Contact Messages</span>
            </a>
        </li>
         <li>
            <a href="{{ route('adminUserPage') }}">
                <i class="fa-solid fa-users"></i>
                <span class="links_name">Users</span>
            </a>
        </li>
        <li>
            <a href="{{ route('all_admin') }}">
                <i class="fa-solid fa-user"></i>
                <span class="links_name">Admin Team</span>
            </a>
        </li>

        {{-- <li>
            <a href="#">
                <i class="fa-solid fa-bell"></i>
                <span class="links_name">Notification</span>
            </a>
        </li> --}}
        <li>
            <a href="{{ route('admin_profile_page',Auth::user()->id) }}">
                <i class="bx bx-cog"></i>
                <span class="links_name">Account Setting</span>
            </a>
        </li>

        {{-- <li>
            <a href="#">
                <i class='bx '></i>
                <span class="links_name">Setting</span>
            </a>
        </li> --}}
        <li class="log_out">
            <a href="{{ route('logout') }}">
                <i class='bx bx-log-out'></i>
                <span class="links_name">Logout</span>
            </a>
        </li>
    </ul>
</div>
<section class="home-sectionAdmin">
    <nav>
        <div class="sidebar-button">
            <i class='bx bx-menu sidebarBtn'></i>
            {{-- <span class="dashboard">Dashboard</span> --}}
        </div>

        {{-- <form class="search-box-ad input-group" action="">
            <input type="search" class="form-control rounded" placeholder="Search" aria-label="Search"
                aria-describedby="search-addon" />
            <button type="button" class="btn btn-outline-primary">search</button>
        </form> --}}


        <div class="profile-details">
            <img src="{{ asset(Auth::user()->profile_img == null ? 'images/default.jpg' : 'profile_images/'.Auth::user()->profile_img ) }}"
                alt="">
            <span class="admin_name">{{ Auth::user()->name }}</span>
            {{-- <i class='bx bx-chevron-down' ></i> --}}
        </div>

    </nav>
    <div class="home-content">
        {{-- <div class="overview-boxes"> --}}

        @yield('content')
        {{-- </div> --}}
    </div>
</section>
