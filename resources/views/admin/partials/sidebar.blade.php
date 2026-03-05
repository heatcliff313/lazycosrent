<div class="bg-pink text-white p-4 vh-100" style="width:250px;">
    
    <h4 class="fw-bold mb-4">❤️ Lazy Cosrent</h4>
    <small class="text-white-50">Admin Panel</small>
    <hr class="text-white">

    <ul class="nav flex-column mt-3">

        <li class="nav-item mb-2">
            <a href="{{ route('admin.dashboard') }}" 
               class="nav-link text-white">
               📊 Dashboard
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="{{ route('admin.katalog.index') }}" 
               class="nav-link text-white">
               📦 Kelola Kostum
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="#" 
               class="nav-link text-white">
               📅 Kelola Penyewaan
            </a>
        </li>

        <li class="nav-item mt-4">
            <a href="{{ route('home') }}" 
               class="nav-link text-white">
               🏠 Ke Beranda
            </a>
        </li>

    </ul>
</div>