<a
    {{ $attributes->merge([
        'class' => 'block w-full rounded-lg px-4 py-2.5 text-start text-sm font-medium text-gray-700 transition duration-150 ease-in-out hover:bg-green-50 hover:text-green-700 focus:bg-green-50 focus:text-green-700 focus:outline-none'
    ]) }}
>
    {{ $slot }}
</a>