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

<body class="bg-emerald-50/30 font-sans text-gray-900 antialiased">

<div class="relative min-h-screen overflow-hidden">

    {{-- Emerald Glow --}}
    <div class="pointer-events-none absolute -left-32 -top-32 h-80 w-80 rounded-full bg-emerald-200/30 blur-3xl"></div>

    <div class="pointer-events-none absolute -right-32 -bottom-32 h-80 w-80 rounded-full bg-green-200/30 blur-3xl"></div>

    {{-- Page Content --}}
    <main class="relative min-h-screen">
        {{ $slot }}
    </main>

</div>
</body>

</html>
