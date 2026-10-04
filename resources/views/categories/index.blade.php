<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Kategori
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Kelola kategori produk bisnis kamu.
                </p>
            </div>

            <a
                href="{{ route('categories.create') }}"
                class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
            >
                + Tambah Kategori
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Success Message --}}
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error Message --}}
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-100 text-red-800 rounded-md">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-2xl font-bold">
                                Daftar Kategori
                            </h1>

                            <p class="mt-1 text-sm text-gray-500">
                                {{ $categories->count() }} kategori
                            </p>
                        </div>
                    </div>

                    <div class="mt-6">

                        @if ($categories->isEmpty())

                            <div class="p-6 bg-gray-50 rounded-md text-gray-600 text-center">
                                <p class="font-medium">
                                    Belum ada kategori.
                                </p>

                                <p class="mt-1 text-sm text-gray-500">
                                    Tambahkan kategori pertama untuk bisnis kamu.
                                </p>

                                <a
                                    href="{{ route('categories.create') }}"
                                    class="inline-block mt-4 px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                                >
                                    + Tambah Kategori
                                </a>
                            </div>

                        @else

                            <div class="overflow-x-auto">
                                <table class="min-w-full border border-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                                Gambar
                                            </th>

                                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                                Nama Kategori
                                            </th>

                                            <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700">
                                                Aksi
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($categories as $category)
                                            <tr class="border-t border-gray-200">

                                                {{-- Gambar --}}
                                                <td class="px-4 py-3">
                                                    @if ($category->image)
                                                        <img
                                                            src="{{ asset('storage/' . $category->image) }}"
                                                            alt="{{ $category->name }}"
                                                            class="w-14 h-14 object-cover rounded-lg border border-gray-200"
                                                        >
                                                    @else
                                                        <div
                                                            class="w-14 h-14 bg-gray-100 rounded-lg flex items-center justify-center text-xs text-gray-400"
                                                        >
                                                            No Image
                                                        </div>
                                                    @endif
                                                </td>

                                                {{-- Nama --}}
                                                <td class="px-4 py-3">
                                                    <span class="font-medium text-gray-900">
                                                        {{ $category->name }}
                                                    </span>
                                                </td>

                                                {{-- Aksi --}}
                                                <td class="px-4 py-3">
                                                    <div class="flex justify-end gap-2">

                                                        <a
                                                            href="{{ route('categories.edit', $category) }}"
                                                            class="px-3 py-1 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300"
                                                        >
                                                            Edit
                                                        </a>

                                                        <form
                                                            method="POST"
                                                            action="{{ route('categories.destroy', $category) }}"
                                                        >
                                                            @csrf
                                                            @method('DELETE')

                                                            <button
                                                                type="submit"
                                                                onclick="return confirm('Hapus kategori ini?')"
                                                                class="px-3 py-1 bg-red-600 text-white rounded-md hover:bg-red-700"
                                                            >
                                                                Hapus
                                                            </button>
                                                        </form>

                                                    </div>
                                                </td>

                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                        @endif

                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>