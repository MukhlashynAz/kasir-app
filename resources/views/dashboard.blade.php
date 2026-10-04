<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Ringkasan bisnis kamu.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Welcome --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <p class="text-sm text-gray-500">
                        Selamat datang,
                    </p>

                    <h1 class="mt-1 text-2xl font-bold text-gray-900">
                        {{ auth()->user()->name }}
                    </h1>

                    <p class="mt-2 text-gray-600">
                        {{ auth()->user()->business->name }}
                    </p>

                </div>
            </div>

            {{-- Business Information --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <h2 class="text-lg font-semibold text-gray-900">
                        Informasi Bisnis
                    </h2>

                    <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <div class="p-4 bg-gray-50 rounded-lg">
                            <p class="text-sm text-gray-500">
                                Nama Bisnis
                            </p>

                            <p class="mt-1 font-medium text-gray-900">
                                {{ auth()->user()->business->name }}
                            </p>
                        </div>

                        <div class="p-4 bg-gray-50 rounded-lg">
                            <p class="text-sm text-gray-500">
                                Jenis Bisnis
                            </p>

                            <p class="mt-1 font-medium text-gray-900">
                                {{ auth()->user()->business->business_type ?? '-' }}
                            </p>
                        </div>

                    </div>

                </div>
            </div>

            {{-- Quick Access --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">
                            Akses Cepat
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Kelola data bisnis kamu.
                        </p>
                    </div>

                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">

                        {{-- Kategori --}}
                        <a
                            href="{{ route('categories.index') }}"
                            class="group block p-5 border border-gray-200 rounded-lg
                                   hover:border-gray-400 hover:shadow-sm transition"
                        >
                            <div class="flex items-center justify-between">

                                <h3 class="font-semibold text-gray-900">
                                    Kategori
                                </h3>

                                <span class="text-gray-400 group-hover:text-gray-900">
                                    →
                                </span>

                            </div>

                            <p class="mt-2 text-sm text-gray-500">
                                Lihat dan kelola kategori produk.
                            </p>
                        </a>

                        {{-- Tambah Kategori --}}
                        <a
                            href="{{ route('categories.create') }}"
                            class="group block p-5 border border-gray-200 rounded-lg
                                   hover:border-gray-400 hover:shadow-sm transition"
                        >
                            <div class="flex items-center justify-between">

                                <h3 class="font-semibold text-gray-900">
                                    Tambah Kategori
                                </h3>

                                <span class="text-gray-400 group-hover:text-gray-900">
                                    +
                                </span>

                            </div>

                            <p class="mt-2 text-sm text-gray-500">
                                Tambahkan kategori baru untuk bisnis kamu.
                            </p>
                        </a>

                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>