<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="flex items-center gap-2">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-green-100 text-green-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"
                            />
                        </svg>
                    </div>

                    <h2 class="text-xl font-bold tracking-tight text-gray-900">
                        Monitoring Kategori
                    </h2>
                </div>

                <p class="mt-2 text-sm text-gray-500">
                    {{ $business->name }}
                </p>
            </div>

            <a
                href="{{ route('admin.tenants.index') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm transition hover:border-green-200 hover:bg-green-50 hover:text-green-700"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M15 19l-7-7 7-7"
                    />
                </svg>

                Kembali
            </a>
        </div>
    </x-slot>

    <div class="relative min-h-[calc(100vh-65px)] overflow-hidden bg-gray-50/70 py-8">

        {{-- Background decoration --}}
        <div class="pointer-events-none absolute -left-32 -top-32 h-80 w-80 rounded-full bg-green-100/50 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-40 -right-32 h-96 w-96 rounded-full bg-emerald-100/50 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Main Card --}}
            <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                {{-- Card Header --}}
                <div class="border-b border-gray-100 px-6 py-6 sm:px-8">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                        <div>
                            <div class="flex items-center gap-2">
                                <h1 class="text-lg font-bold text-gray-900">
                                    Daftar Kategori
                                </h1>

                                <span class="rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-700">
                                    {{ $categories->count() }}
                                </span>
                            </div>

                            <p class="mt-1.5 text-sm text-gray-500">
                                Kategori yang dimiliki oleh tenant
                                <span class="font-semibold text-gray-700">
                                    {{ $business->name }}
                                </span>.
                            </p>
                        </div>

                        {{-- Total --}}
                        <div class="flex items-center gap-3 rounded-xl bg-green-50 px-4 py-3">
                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-green-100 text-green-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M4 6h16M4 12h16M4 18h16"
                                    />
                                </svg>
                            </div>

                            <div>
                                <p class="text-xs font-medium text-green-700">
                                    Total Kategori
                                </p>

                                <p class="text-lg font-bold text-gray-900">
                                    {{ $categories->count() }}
                                </p>
                            </div>
                        </div>

                    </div>
                </div>

                @if ($categories->isEmpty())

                    {{-- Empty State --}}
                    <div class="px-6 py-16 text-center sm:px-8">

                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-green-50 text-green-600">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M4 6h16M4 12h16M4 18h16"
                                />
                            </svg>
                        </div>

                        <p class="mt-5 text-sm font-bold text-gray-900">
                            Belum ada kategori
                        </p>

                        <p class="mx-auto mt-1 max-w-sm text-sm text-gray-500">
                            Tenant ini belum memiliki kategori produk.
                        </p>

                    </div>

                @else

                    {{-- Desktop / Mobile Table --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full">

                            <thead>
                                <tr class="border-b border-gray-100 bg-gray-50/70">

                                    <th class="px-6 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-500 sm:px-8">
                                        ID
                                    </th>

                                    <th class="px-6 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                        Nama Kategori
                                    </th>

                                    <th class="px-6 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                        Dibuat
                                    </th>

                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100 bg-white">

                                @foreach ($categories as $category)

                                    <tr class="group transition hover:bg-green-50/40">

                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-400 sm:px-8">
                                            #{{ $category->id }}
                                        </td>

                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">

                                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-green-50 text-green-600 transition group-hover:bg-green-100">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M4 6h16M4 12h16M4 18h16"
                                                        />
                                                    </svg>
                                                </div>

                                                <span class="text-sm font-semibold text-gray-900">
                                                    {{ $category->name }}
                                                </span>

                                            </div>
                                        </td>

                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                            {{ $category->created_at->format('d M Y H:i') }}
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
</x-app-layout>