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

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
    /*    @keyframes spin-slow {*/
    /*        0% {*/
    /*            transform: rotate(0deg);*/
    /*        }*/

    /*        100% {*/
    /*            transform: rotate(360deg);*/
    /*        }*/
    /*    }*/

    /*    .animate-spin-slow {*/
    /*        animation: spin-slow 10s linear infinite;*/
    /*    }*/
    /*</style>
     @stack('styles')
</head>

<body class="font-sans text-gray-900 antialiased"
    style="background: url('{{ asset('images/12979914_5079702.jpg') }}') no-repeat center center fixed; background-size: cover;">

    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">

        <!-- 🔹 Smaller Stylish Logo -->
        <div class="relative group">
            <div
                class="p-0.5 rounded-full bg-gradient-to-r from-indigo-500 via-pink-500 to-purple-500 animate-spin-slow">
                <div class="bg-white rounded-full p-1.5 shadow-lg">
                    <a href="/">
                        <x-application-logo
                            class="w-10 h-10 text-indigo-600 group-hover:scale-110 transition-transform duration-300" />
                    </a>
                </div>
            </div>
        </div>

        <!-- 🔹 Glassmorphic Card -->
        <div class="w-full sm:max-w-lg mt-6 px-8 py-6 bg-white shadow-lg overflow-hidden sm:rounded-xl border border-gray-200">
    {{ $slot }}
</div>

    </div>
</body>

</html>
