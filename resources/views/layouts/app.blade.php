<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LensCraft Studio - Capture Your Moment')</title>

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Custom Style --}}
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
        }

        /* Gradasi khas studio foto */
        .photo-gradient-text {
            background: linear-gradient(135deg, #ffb347 0%, #ffcc33 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .photo-gradient-bg {
            background: linear-gradient(135deg, #1f1c2c 0%, #928dab 100%);
        }

        .hover-lift {
            transition: all 0.3s ease;
        }

        .hover-lift:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }

        /* Scrollbar halus */
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body class="bg-[#0f0f0f] text-gray-100">
    {{-- Header --}}
    @include('layouts.partials.header')

    {{-- Konten Halaman --}}
    <main class="min-h-screen">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('layouts.partials.footer')

    {{-- Script tambahan --}}
    <script>
        // Smooth scroll tambahan untuk anchor link
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });
    </script>
</body>
</html>
