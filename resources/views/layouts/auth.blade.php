<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Login') - Sistem Pengaduan</title>

    {{-- LOAD CSS & JS DARI VITE --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        /* Fallback jika Vite belum load */
        body {
            background: linear-gradient(135deg, #f3f4f6 0%, #eef2ff 100%);
        }

        .fallback-primary {
            background: linear-gradient(90deg, #4f46e5, #2563eb);
            color: #fff;
        }

        .fallback-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(16, 24, 40, 0.08);
        }

        button[type=submit] {
            border: 0;
        }
    </style>
</head>

<body class="antialiased bg-gray-100 text-gray-900">

    {{-- Semua halaman auth akan muncul di sini --}}
    @yield('content')

    {{-- Stack script --}}
    @stack('scripts')

</body>
</html>
