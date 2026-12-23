<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lazy Cosrent</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">

    <!-- Mobile & PWA Optimization -->
    <meta name="theme-color" content="#ff4d88">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="Lazy Cosrent">
    <meta name="format-detection" content="telephone=no">

    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('icons/icon-192x192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('icons/icon-192x192.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('icons/apple-touch-icon.png') }}">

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

        /* Mobile App-like Enhancements */
        * {
            -webkit-tap-highlight-color: transparent;
            touch-action: manipulation;
        }

        .mobile-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-top: 1px solid #f0f0f0;
            box-shadow: 0 -3px 15px rgba(0,0,0,0.06);
            z-index: 1040;
            padding-bottom: env(safe-area-inset-bottom, 0px);
        }

        .nav-link-mobile {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #8e8e93;
            text-decoration: none;
            padding: 6px 0;
            font-size: 0.72rem;
            transition: all 0.2s ease;
        }

        .nav-link-mobile i {
            font-size: 1.35rem;
            margin-bottom: 2px;
            transition: transform 0.15s ease;
        }

        .nav-link-mobile:active i {
            transform: scale(0.85);
        }

        .nav-link-mobile.active {
            color: #ff4d88;
            font-weight: 600;
        }

        /* Spacing for mobile so bottom nav doesn't overlap footer or contents */
        @media (max-width: 767.98px) {
            body {
                padding-top: 72px;
                padding-bottom: 76px;
            }
            footer {
                margin-bottom: 60px;
            }
        }

        @media (min-width: 768px) {
            body {
                padding-top: 72px;
            }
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
    alert(@json(session('success')));
</script>
@endif
    {{-- Footer --}}
    @include('partials.footer')

    {{-- Mobile Bottom Navigation & Install Banner --}}
    @include('partials.mobile-nav')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<!-- PWA Service Worker & Install Script -->
<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js')
                .then(reg => {
                    console.log('LazyCosrent Service Worker active:', reg.scope);
                })
                .catch(err => {
                    console.warn('Service Worker registration failed:', err);
                });
        });
    }

    let deferredPrompt = null;
    const installBanner = document.getElementById('pwa-install-banner');
    const btnInstall = document.getElementById('pwa-btn-install');
    const btnDismiss = document.getElementById('pwa-btn-dismiss');

    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        deferredPrompt = e;
        if (!sessionStorage.getItem('pwa_dismissed') && installBanner) {
            installBanner.style.display = 'block';
        }
    });

    if (btnInstall) {
        btnInstall.addEventListener('click', async () => {
            if (deferredPrompt) {
                deferredPrompt.prompt();
                const { outcome } = await deferredPrompt.userChoice;
                if (outcome === 'accepted') {
                    console.log('Pengguna menginstall Lazy Cosrent App');
                }
                deferredPrompt = null;
                if (installBanner) installBanner.style.display = 'none';
            }
        });
    }

    if (btnDismiss) {
        btnDismiss.addEventListener('click', () => {
            if (installBanner) {
                installBanner.style.display = 'none';
                sessionStorage.setItem('pwa_dismissed', '1');
            }
        });
    }

    window.addEventListener('appinstalled', () => {
        if (installBanner) installBanner.style.display = 'none';
        deferredPrompt = null;
    });
</script>
</body>
</html>