<!-- BOTTOM NAVIGATION BAR (KHUSUS MOBILE APP) -->
<nav class="mobile-bottom-nav d-md-none fixed-bottom bg-white border-top shadow-lg">
    <div class="container-fluid px-2">
        <div class="row text-center py-2 g-0 align-items-center">
            
            <!-- Beranda -->
            <div class="col">
                <a href="{{ route('home') }}" class="nav-link-mobile {{ request()->routeIs('home') ? 'active' : '' }}">
                    <i class="bi {{ request()->routeIs('home') ? 'bi-house-heart-fill' : 'bi-house-heart' }} fs-5"></i>
                    <span class="d-block small">Beranda</span>
                </a>
            </div>

            <!-- Katalog -->
            <div class="col">
                <a href="{{ route('katalog.public') }}" class="nav-link-mobile {{ request()->routeIs('katalog.*') ? 'active' : '' }}">
                    <i class="bi {{ request()->routeIs('katalog.*') ? 'bi-grid-fill' : 'bi-grid' }} fs-5"></i>
                    <span class="d-block small">Katalog</span>
                </a>
            </div>

            <!-- Dashboard Sewa -->
            <div class="col">
                @auth
                    <a href="{{ route('dashboard') }}" class="nav-link-mobile {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi {{ request()->routeIs('dashboard') ? 'bi-bag-check-fill' : 'bi-bag-check' }} fs-5"></i>
                        <span class="d-block small">Pesanan</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="nav-link-mobile">
                        <i class="bi bi-bag-check fs-5"></i>
                        <span class="d-block small">Pesanan</span>
                    </a>
                @endauth
            </div>

            <!-- Profil / Masuk -->
            <div class="col">
                @auth
                    @if(Auth::user()->is_admin ?? (Auth::user()->role === 'admin'))
                        <a href="{{ route('admin.dashboard') }}" class="nav-link-mobile {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                            <i class="bi bi-shield-lock-fill fs-5"></i>
                            <span class="d-block small">Admin</span>
                        </a>
                    @else
                        <a href="{{ route('profile.index') }}" class="nav-link-mobile {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                            <i class="bi {{ request()->routeIs('profile.*') ? 'bi-person-fill' : 'bi-person' }} fs-5"></i>
                            <span class="d-block small">Profil</span>
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="nav-link-mobile {{ request()->routeIs('login') ? 'active' : '' }}">
                        <i class="bi {{ request()->routeIs('login') ? 'bi-person-circle' : 'bi-person' }} fs-5"></i>
                        <span class="d-block small">Masuk</span>
                    </a>
                @endauth
            </div>

        </div>
    </div>
</nav>

<!-- PWA INSTALL PROMPT BANNER -->
<div id="pwa-install-banner" class="pwa-banner card border-0 shadow-lg position-fixed start-50 translate-middle-x" style="display: none; z-index: 1060; width: calc(100% - 24px); max-width: 420px; bottom: 76px; border-radius: 16px;">
    <div class="card-body p-3 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <img src="{{ asset('icons/icon-96x96.png') }}" alt="Lazy Cosrent" width="48" height="48" class="rounded-3 shadow-sm me-3">
            <div>
                <h6 class="mb-0 fw-bold text-dark">Lazy Cosrent App</h6>
                <p class="mb-0 text-muted small">Install aplikasi untuk akses lebih cepat</p>
            </div>
        </div>
        <div class="d-flex align-items-center gap-1 ms-2">
            <button id="pwa-btn-install" class="btn btn-sm btn-pink text-white fw-bold px-3 py-2 rounded-pill">
                Install
            </button>
            <button id="pwa-btn-dismiss" class="btn btn-sm btn-light text-muted rounded-circle p-1" style="width: 32px; height: 32px;" aria-label="Tutup">
                ✕
            </button>
        </div>
    </div>
</div>
