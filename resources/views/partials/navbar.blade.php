<nav class="navbar navbar-expand-lg bg-white shadow-sm fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-danger" href="{{ route('home') }}">
            <img src="{{ asset('gambar/logo.png') }}" alt="Logo" width="65" class="me-2">
            
        </a>

        <!-- BUTTON HAMBURGER -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarContent">
            <ul class="navbar-nav align-items-lg-center">

                <!-- Beranda -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active text-pink fw-semibold' : '' }}"
                       href="{{ route('home') }}">
                        Beranda
                    </a>
                </li>

                <!-- Katalog -->
                <li class="nav-item">
                     <a class="nav-link {{ request()->routeIs('katalog.public') ? 'active text-pink fw-semibold' : '' }}"
       href="{{ route('katalog.public') }}">
        Katalog
    </a>
                </li>


                <!-- ===================== -->
                <!-- JIKA SUDAH LOGIN -->
                <!-- ===================== -->
                @auth

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active text-pink fw-semibold' : '' }}"
                           href="{{ route('dashboard') }}">
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('profile.*') ? 'active text-pink fw-semibold' : '' }}" href="{{ route('profile.index') }}">
                            Profile
                        </a>
                    </li>
                    <li class="nav-item mt-2 mt-lg-0 ms-lg-3">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-pink">
                                Logout
                            </button>
                        </form>
                    </li>

                @endauth


                <!-- ===================== -->
                <!-- JIKA BELUM LOGIN -->
                <!-- ===================== -->
                @guest

                    <li class="nav-item mt-2 mt-lg-0 ms-lg-3">
                        <a href="{{ route('login') }}" class="btn btn-outline-pink">
                            Masuk
                        </a>
                    </li>

                    <li class="nav-item mt-2 mt-lg-0 ms-lg-2">
                        <a href="{{ route('register') }}" class="nav-link">
                            Daftar
                        </a>
                    </li>
    
                @endguest

            </ul>
        </div>
    </div>
</nav>