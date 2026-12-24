<div class="Adminsidebar">
    <div class="logo-details ms-1">
        <img src="{{ asset('images/logo.png') }}" alt="" class="mb-1" style="width: 50px;" height="40px;">
        <span class="logo_name"
            style="font-family:'Times New Roman', Times, serif ; font-size: 20px;">MysticNatureBagan</span>
    </div>
    <ul class="ad">
        <li>
            <a href="{{ route('dg_index') }}" class="active">
                <i class="fa-solid fa-table-columns"></i>
                <span class="links_name">Dashboard</span>
            </a>
        </li>
        {{-- <li>
            <a href="{{ route('dg_booking') }}">
                <i class="fa-solid fa-book-open-reader"></i>
                <span class="links_name">Bookings</span>
            </a>
        </li> --}}
        

        {{-- <li>
            <a href="#">
                <i class="fa-solid fa-bell"></i>
                <span class="links_name">Notification</span>
            </a>
        </li> --}}
        <li>
            <a href="{{ route('dg_profile_page',Auth::user()->id) }}">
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
      
        </div>

     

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
