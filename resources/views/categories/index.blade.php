<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold tracking-tight text-gray-900">
                    Kategori
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Kelola kategori produk bisnis kamu.
                </p>
            </div>

            <a
                href="{{ route('categories.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-green-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-green-600/20 transition hover:-translate-y-0.5 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Kategori
            </a>
        </div>
    </x-slot>

    <div class="relative min-h-full overflow-hidden bg-gray-50 py-8">

        {{-- Background Glow --}}
        <div class="pointer-events-none absolute -left-40 -top-40 h-80 w-80 rounded-full bg-green-100/50 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-40 -right-40 h-96 w-96 rounded-full bg-emerald-100/40 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Success Message --}}
            @if (session('success'))
                <div class="mb-6 rounded-2xl border border-green-200 bg-green-50 p-4">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-green-100 text-green-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>

                        <p class="text-sm font-medium text-green-700">
                            {{ session('success') }}
                        </p>
                    </div>
                </div>
            @endif

            {{-- Error Message --}}
            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-5">
                    <div class="flex items-start gap-3">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-red-100 text-red-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>

                        <div>
                            <p class="font-semibold text-red-800">
                                Ada data yang perlu diperbaiki.
                            </p>

                            <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-700">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Main Card --}}
            <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-xl shadow-gray-200/40">

                {{-- Card Header --}}
                <div class="border-b border-gray-100 px-6 py-6 sm:px-8">
                    <div class="flex items-start gap-4">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-green-50 text-green-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                            </svg>
                        </div>

                        <div>
                            <h1 class="text-lg font-semibold text-gray-900">
                                Daftar Kategori
                            </h1>

                            <p class="mt-1 text-sm text-gray-500">
                                {{ $categories->count() }} kategori terdaftar dalam bisnis kamu.
                            </p>
                        </div>
                    </div>
                </div>

                <div>

                    @if ($categories->isEmpty())

                        {{-- Empty State --}}
                        <div class="px-6 py-16 text-center sm:px-8">
                            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-green-50 text-green-600">
                                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                                </svg>
                            </div>

                            <p class="mt-5 text-sm font-semibold text-gray-900">
                                Belum ada kategori
                            </p>

                            <p class="mx-auto mt-1 max-w-md text-sm leading-6 text-gray-500">
                                Tambahkan kategori pertama untuk membantu mengelompokkan produk bisnis kamu.
                            </p>

                            <a
                                href="{{ route('categories.create') }}"
                                class="mt-6 inline-flex items-center gap-2 rounded-xl bg-green-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-green-600/20 transition hover:-translate-y-0.5 hover:bg-green-700"
                            >
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4"/>
                                </svg>
                                Tambah Kategori
                            </a>
                        </div>

                    @else

                        {{-- Category Table --}}
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-100">

                                <thead class="bg-gray-50/80">
                                    <tr>
                                        <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-gray-400">
                                            Gambar
                                        </th>

                                        <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-gray-400">
                                            Nama Kategori
                                        </th>

                                        <th class="px-6 py-3.5 text-right text-xs font-semibold uppercase tracking-wide text-gray-400">
                                            Aksi
                                        </th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-100 bg-white">

                                    @foreach ($categories as $category)

                                        <tr class="transition hover:bg-green-50/30">

                                            {{-- Gambar --}}
                                            <td class="whitespace-nowrap px-6 py-4">
                                                @if ($category->image)

                                                    <img
                                                        src="{{ asset('storage/' . $category->image) }}"
                                                        alt="{{ $category->name }}"
                                                        class="h-14 w-14 rounded-xl border border-gray-100 object-cover shadow-sm"
                                                    >

                                                @else

                                                    <div class="flex h-14 w-14 items-center justify-center rounded-xl border border-gray-100 bg-gray-50 text-gray-400">
                                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                        </svg>
                                                    </div>

                                                @endif
                                            </td>

                                            {{-- Nama --}}
                                            <td class="px-6 py-4">
                                                <div class="flex items-center gap-3">
                                                    @if (!$category->image)
                                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-green-50 text-sm font-bold text-green-600">
                                                            {{ strtoupper(substr($category->name, 0, 1)) }}
                                                        </div>
                                                    @endif

                                                    <span class="text-sm font-semibold text-gray-900">
                                                        {{ $category->name }}
                                                    </span>
                                                </div>
                                            </td>

                                            {{-- Aksi --}}
                                            <td class="whitespace-nowrap px-6 py-4">
                                                <div class="flex items-center justify-end gap-2">

                                                    <a
                                                        href="{{ route('categories.edit', $category) }}"
                                                        class="rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 transition hover:border-green-200 hover:bg-green-50 hover:text-green-700"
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
                                                            class="rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-100"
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
</x-app-layout>