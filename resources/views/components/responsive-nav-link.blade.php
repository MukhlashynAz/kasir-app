@props(['active'])

@php
    $classes = ($active ?? false)
        ? 'block w-full rounded-xl bg-green-50 px-4 py-3 text-left text-sm font-semibold text-green-700 transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2'
        : 'block w-full rounded-xl px-4 py-3 text-left text-sm font-medium text-gray-600 transition duration-150 ease-in-out hover:bg-green-50 hover:text-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>