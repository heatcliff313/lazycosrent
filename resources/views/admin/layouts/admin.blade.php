<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
{{-- Untuk Icon Bootsrap --}}
     <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f6fa;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: linear-gradient(180deg, #e91e63, #d81b60);
            color: white;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
        }

        .sidebar .nav-link {
            padding: 10px 15px;
            border-radius: 8px;
        }

        .sidebar .nav-link:hover,
        .sidebar .active {
            background-color: rgba(255,255,255,0.2);
        }

        .content-area {
            flex: 1;
            padding: 30px;
        }

        .card {
            border: none;
            border-radius: 15px;
        }

        .btn-pink {
            background-color: #e91e63;
            color: white;
            border-radius: 10px;
        }

        .btn-pink:hover {
            background-color: #d81b60;
        }
    </style>
</head>
<body>

<div class="d-flex">

    <!-- Sidebar -->
    <div class="sidebar p-4">

        <h4 class="fw-bold mb-4">❤️ Lazy Cosrent</h4>
        <small class="text-white-50">Admin Panel</small>
        <hr class="text-white">

        <ul class="nav flex-column mt-4">

            <li class="nav-item mb-2">
                <a href="{{ route('admin.dashboard') }}" class="nav-link">
                    📊 Dashboard
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="{{ route('admin.katalog.index') }}" class="nav-link active">
                    📦 Kelola Kostum
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="{{ route('admin.penyewaan.index') }}" class="nav-link">
                    📅 Kelola Penyewaan
                </a>
            </li>

            <li class="nav-item mt-4">
                <a href="{{ route('home') }}" class="nav-link">
                    🏠 Ke Beranda
                </a>
            </li>

        </ul>
    </div>

    <!-- Content -->
    <div class="content-area">
        @yield('content')
    </div>

</div>

</body>
</html>