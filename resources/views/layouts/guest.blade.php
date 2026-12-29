<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'InkAura Studio') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-100 antialiased bg-black">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-black">
            <div>
                <a href="{{ route('home') }}">
                    <img src="{{ asset('images/logo.jpeg') }}" 
                         alt="InkAura Studio" 
                         style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 2px solid #C9A961; box-shadow: 0 10px 30px rgba(201, 169, 97, 0.3);">
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-gray-900 text-gray-100 shadow-md overflow-hidden sm:rounded-lg border border-gray-800">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>