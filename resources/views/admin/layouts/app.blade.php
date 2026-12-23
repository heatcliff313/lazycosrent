<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Lazy Cosrent</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="#d81b60">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('icons/icon-192x192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('icons/icon-192x192.png') }}">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Untuk Icon Bootsrap --}}
     <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f6fa;
        }

        .sidebar {
            width: 240px;
            min-height: 100vh;
            background: linear-gradient(180deg,#e91e63,#d81b60);
            color: white;
            position: fixed;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            border-radius: 8px;
            margin: 5px 10px;
        }

        .sidebar a.active,
        .sidebar a:hover {
            background-color: white;
            color: #e91e63;
        }

        .content {
            margin-left: 240px;
            padding: 30px;
        }

        .card-stat {
            color: white;
            border-radius: 15px;
        }

        .card-pink { background: linear-gradient(45deg,#ff416c,#ff4b2b); }
        .card-blue { background: linear-gradient(45deg,#2193b0,#6dd5ed); }
        .card-purple { background: linear-gradient(45deg,#cc2b5e,#753a88); }
        .card-green { background: linear-gradient(45deg,#11998e,#38ef7d); }

        @media (max-width: 768px) {
            .sidebar {
                position: static;
                width: 100%;
                min-height: auto;
            }
            .content {
                margin-left: 0;
                padding: 15px;
            }
        }
    </style>
</head>
<body>

<div class="sidebar p-3">
    <h4 class="mb-4"><i class="fa fa-heart"></i> Lazy Cosrent</h4>

    <small>Admin Panel</small>

    <a href="{{ route('admin.dashboard') }}" class="">
        <i class="fa fa-chart-line"></i> Dashboard
    </a>

    <a class="nav-link {{ request()->routeIs('admin.katalog.*') ? 'active text-pink fw-semibold' : '' }}"
       href="{{ route('admin.katalog.index') }}">
        <i class="fa fa-calendar"></i> Katalog
    </a>

    <a class="nav-link {{ request()->routeIs('admin.penyewaan.*') ? 'active text-pink fw-semibold' : '' }}"
       href="{{ route('admin.penyewaan.index') }}">
        <i class="fa fa-calendar"></i> Kelola Penyewaan
    </a>
    <form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit" class="btn btn-danger ">
        Logout
    </button>
</form>
</div>

<div class="content">
    @yield('content')
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>