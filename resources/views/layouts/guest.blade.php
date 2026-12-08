<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Tailwind CDN agar style selalu aktif -->
        <script src="https://cdn.tailwindcss.com"></script>

        <!-- App CSS -->
        <link rel="stylesheet" href="{{ asset('build/assets/app-ZaCvekh5.css') }}">
        <script src="{{ asset('build/assets/app-Dr67-uCa.js') }}" defer></script>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <!-- Background Kereta Full Screen -->
        <div style="position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; z-index: -999; overflow: hidden;">
            <img src="{{ asset('images/train-bg.jpg') }}" alt="Background Kereta" style="width: 100%; height: 100%; object-fit: cover;">
            <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4);"></div>
        </div>

        <!-- Konten Utama -->
        <div class="min-h-screen flex flex-col sm:justify-center items-center px-4 py-8">
            <div class="w-full max-w-md bg-white/95 backdrop-blur-sm shadow-2xl overflow-hidden rounded-2xl p-6 sm:p-8 border border-white/20">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>