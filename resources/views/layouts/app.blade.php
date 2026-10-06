<!DOCTYPE html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

<title>{{ config('app.name', 'KasirApp') }}</title>

{{-- Fonts --}}
<link rel="preconnect" href="https://fonts.bunny.net">
<link
    href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap"
    rel="stylesheet"
/>

{{-- Scripts --}}
@vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-gray-50 font-sans text-gray-900 antialiased">

<div class="min-h-screen bg-gray-50">

    {{-- Navigation --}}
    @include('layouts.navigation')

    {{-- Page Heading --}}
    @isset($header)
        <header class="relative overflow-hidden border-b border-gray-100 bg-white">
            <div class="pointer-events-none absolute -left-20 -top-24 h-48 w-48 rounded-full bg-emerald-100/40 blur-3xl"></div>
            <div class="pointer-events-none absolute -right-20 -top-24 h-48 w-48 rounded-full bg-green-100/40 blur-3xl"></div>

            <div class="relative mx-auto max-w-7xl px-4 py-7 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        </header>
    @endisset

    {{-- Page Content --}}
    <main class="relative">
        {{ $slot }}
    </main>

</div>

</body>

</html>