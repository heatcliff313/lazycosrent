<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lazy Cosrent</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Untuk Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Untuk Icon -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            padding-top: 30px; /* sesuaikan tinggi navbar */
            margin: 0;
        }

        .hero {
            background: linear-gradient(180deg, #fbd3e9, #ffffff);
            padding: 120px 0;
        }

        .btn-pink {
            background: #ff4d88;
            color: white;
            border-radius: 10px;
            padding: 10px 25px;
        }

        .btn-outline-pink {
            border: 2px solid #ff4d88;
            color: #ff4d88;
            border-radius: 10px;
            padding: 10px 25px;
        }

        .feature-card {
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        .cta-section {
            background: linear-gradient(90deg, #ff4d88, #ff3366);
            padding: 80px 0;
            color: white;
        }

        footer {
            background: #ff3366;
            color: white;
            padding: 60px 0;
        }
                .feature-icon {
            font-size: 45px;
            color: #ff4d88;
            margin-bottom: 20px;
        }

        .feature-card {
            border-radius: 15px;
            padding: 40px 25px;
            background: #fff;
            box-shadow: 0 5px 25px rgba(0,0,0,0.05);
            transition: 0.3s ease-in-out;
        }

        .feature-card:hover {
            transform: translateY(-8px);
        }
           .bg-pink {
        background: linear-gradient(to right, #ff4d88, #ff6699);
    }

    .text-pink {
        color: #ff4d88;
    }

    .btn-pink {
        background-color: #ff4d88;
        color: white;
    }

    .btn-pink:hover {
        background-color: #e63e78;
    }

    .card:hover {
        transform: translateY(-5px);
        transition: 0.3s;
    }
    .dashboard-header {
    background: linear-gradient(135deg, #d63384, #ff4b2b);
     margin-top: -24px; /* jika ada padding dari layout */
}
    </style>
</head>
<body class="d-flex flex-column min-vh-100"> 

  {{-- Navbar --}}
    @include('partials.navbar')

    {{-- Content --}}
    <main class="flex-fill">
        @yield('content')
    </main>
@if(session('success'))
<script>

    alert("{{ session('success') }}");

</script>
@endif
    {{-- Footer --}}
    @include('partials.footer')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
</body>
</html>