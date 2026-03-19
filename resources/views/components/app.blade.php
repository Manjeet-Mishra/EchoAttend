<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'EchoAttend') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">

    <!-- Compiled CSS & JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- PWA -->
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#0d6efd">
    <link rel="apple-touch-icon" sizes="192x192" href="{{ asset('icons/icon-192.png') }}">
    <link rel="apple-touch-icon" sizes="512x512" href="{{ asset('icons/icon-512.png') }}">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">

    {{-- Page specific CSS --}}
    @stack('styles')
</head>

<body class="font-sans antialiased">

    {{-- Common Navigation (if needed globally) --}}
    @include('layouts.navigation')

    {{-- Page Content --}}
    <main class="min-h-screen pt-16">
        {{ $slot }}
    </main>

    {{-- Page specific JS --}}
    @stack('scripts')

    <!-- Global Theme Script -->
    <script>
        const body = document.body;

        const bgDefault = "url('{{ asset('images/ramesh_image4.jpg') }}') no-repeat center center fixed";
        const bgLight = "#f8fafc";
        const bgDark = "#0f172a";

        function applySavedTheme() {
            const mode = localStorage.getItem('themeMode') || 'default';

            if (mode === 'light') {
                body.style.background = bgLight;
                body.style.backgroundImage = 'none';
                body.style.color = '#0f172a';
            } else if (mode === 'dark') {
                body.style.background = bgDark;
                body.style.backgroundImage = 'none';
                body.style.color = '#f8fafc';
            } else {
                body.style.background = bgDefault;
                body.style.backgroundSize = 'cover';
                body.style.color = '#0f172a';
            }
        }

        applySavedTheme();
    </script>
    <!-- Service Worker -->
<script>
if ('serviceWorker' in navigator) {
    window.addEventListener('load', function() {
        navigator.serviceWorker.register('{{ asset("service-worker.js") }}')
            .then(reg => console.log('Service Worker registered', reg))
            .catch(err => console.log('SW registration failed', err));
    });
}
</script>


</body>
</html>
