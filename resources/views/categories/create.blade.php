<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Kategori
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h1 class="text-2xl font-bold">
                        Tambah Kategori
                    </h1>

                    @if ($errors->any())
                        <div class="mt-6 p-4 bg-red-100 text-red-800 rounded-md">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form
                        method="POST"
                        action="{{ route('categories.store') }}"
                        enctype="multipart/form-data"
                        class="mt-6"
                    >
                        @csrf

                        {{-- Nama Kategori --}}
                        <div>
                            <label
                                for="name"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Nama Kategori
                            </label>

                            <input
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                autofocus
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            >
                        </div>

                        {{-- Gambar Kategori --}}
                        <div class="mt-6">
                            <label
                                for="image"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Gambar Kategori
                            </label>

                            <input
                                id="image"
                                type="file"
                                name="image"
                                accept=".jpg,.jpeg,.png,.webp"
                                class="mt-1 block w-full text-sm text-gray-700"
                            >

                            <p class="mt-1 text-sm text-gray-500">
                                JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                            </p>
                        </div>

                        {{-- Tombol --}}
                        <div class="mt-6 flex gap-3">

                            <a
                                href="{{ route('categories.index') }}"
                                class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md"
                            >
                                Batal
                            </a>

                            <button
                                type="submit"
                                class="px-4 py-2 bg-gray-800 text-white rounded-md"
                            >
                                Simpan
                            </button>

                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>