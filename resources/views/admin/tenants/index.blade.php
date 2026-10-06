<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-100 text-green-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"
                            />
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-xl font-bold tracking-tight text-gray-900">
                            Tenant Management
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Kelola bisnis dan akses tenant di sistem.
                        </p>
                    </div>
                </div>
            </div>

            <a
                href="{{ route('admin.tenants.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-green-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-green-600/20 transition hover:bg-green-700 hover:-translate-y-0.5"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 4v16m8-8H4"
                    />
                </svg>

                Tambah Tenant
            </a>
        </div>
    </x-slot>

    <div class="relative min-h-[calc(100vh-65px)] overflow-hidden bg-gray-50/70 py-8">

        {{-- Background decoration --}}
        <div class="pointer-events-none absolute -left-32 -top-32 h-80 w-80 rounded-full bg-green-100/50 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-40 -right-32 h-96 w-96 rounded-full bg-emerald-100/50 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Success --}}
            @if (session('success'))
                <div class="mb-6 flex items-start gap-3 rounded-2xl border border-green-100 bg-green-50 p-4">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-green-100 text-green-600">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M5 13l4 4L19 7"
                            />
                        </svg>
                    </div>

                    <p class="pt-1 text-sm font-medium text-green-700">
                        {{ session('success') }}
                    </p>
                </div>
            @endif

            {{-- Error --}}
            @if ($errors->any())
                <div class="mb-6 flex items-start gap-3 rounded-2xl border border-red-100 bg-red-50 p-4">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-red-100 text-red-600">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 9v4m0 4h.01M10.29 3.86l-7.82 14a2 2 0 001.74 3h15.58a2 2 0 001.74-3l-7.82-14a2 2 0 00-3.48 0z"
                            />
                        </svg>
                    </div>

                    <p class="pt-1 text-sm font-medium text-red-700">
                        {{ $errors->first() }}
                    </p>
                </div>
            @endif

            {{-- Main Card --}}
            <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                {{-- Card Header --}}
                <div class="border-b border-gray-100 px-6 py-6 sm:px-8">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                        <div>
                            <div class="flex items-center gap-2">
                                <h1 class="text-lg font-bold text-gray-900">
                                    Daftar Tenant
                                </h1>

                                <span class="rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-700">
                                    {{ $tenants->count() }}
                                </span>
                            </div>

                            <p class="mt-1.5 text-sm text-gray-500">
                                Pantau status bisnis dan kelola akses tenant.
                            </p>
                        </div>

                        @if ($tenants->isNotEmpty())
                            <div class="flex items-center gap-3 rounded-xl bg-green-50 px-4 py-3">
                                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-green-100 text-green-600">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"
                                        />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-medium text-green-700">
                                        Total Tenant
                                    </p>

                                    <p class="text-lg font-bold text-gray-900">
                                        {{ $tenants->count() }}
                                    </p>
                                </div>
                            </div>
                        @endif

                    </div>
                </div>

                @if ($tenants->isEmpty())

                    {{-- Empty State --}}
                    <div class="px-6 py-16 text-center">

                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-green-50 text-green-600">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"
                                />
                            </svg>
                        </div>

                        <p class="mt-5 text-sm font-bold text-gray-900">
                            Belum ada tenant
                        </p>

                        <p class="mx-auto mt-1 max-w-md text-sm text-gray-500">
                            Tambahkan tenant pertama untuk mulai menggunakan sistem.
                        </p>

                        <a
                            href="{{ route('admin.tenants.create') }}"
                            class="mt-6 inline-flex items-center gap-2 rounded-xl bg-green-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-green-600/20 transition hover:bg-green-700"
                        >
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 4v16m8-8H4"
                                />
                            </svg>

                            Tambah Tenant
                        </a>
                    </div>

                @else

                    {{-- Table --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full">

                            <thead>
                                <tr class="border-b border-gray-100 bg-gray-50/70">

                                    <th class="px-6 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-500 sm:px-8">
                                        Bisnis
                                    </th>

                                    <th class="px-6 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                        Owner
                                    </th>

                                    <th class="px-6 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                        Email
                                    </th>

                                    <th class="px-6 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                        Status
                                    </th>

                                    <th class="px-6 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                        Aksi
                                    </th>

                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100 bg-white">

                                @foreach ($tenants as $tenant)

                                    @php
                                        $owner = $tenant->users
                                            ->where('role', 'owner')
                                            ->first();

                                        $statusLabel = match ($tenant->status) {
                                            'active' => 'Aktif',
                                            'suspended' => 'Suspended',
                                            default => 'Pending',
                                        };

                                        $statusClass = match ($tenant->status) {
                                            'active' => 'bg-green-50 text-green-700 ring-green-200',
                                            'suspended' => 'bg-red-50 text-red-700 ring-red-200',
                                            default => 'bg-yellow-50 text-yellow-700 ring-yellow-200',
                                        };
                                    @endphp

                                    <tr class="group transition hover:bg-green-50/30">

                                        {{-- Business --}}
                                        <td class="px-6 py-5 sm:px-8">
                                            <div class="flex items-center gap-3">

                                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-green-50 text-green-600 transition group-hover:bg-green-100">
                                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            stroke-width="1.8"
                                                            d="M3 21h18M5 21V5a2 2 0 012-2h10a2 2 0 012 2v16M9 7h2m-2 4h2m-2 4h2m4-8h2m-2 4h2m-2 4h2"
                                                        />
                                                    </svg>
                                                </div>

                                                <div>
                                                    <div class="font-semibold text-gray-900">
                                                        {{ $tenant->name }}
                                                    </div>

                                                    @if ($tenant->business_type)
                                                        <div class="mt-0.5 text-xs text-gray-500">
                                                            {{ $tenant->business_type }}
                                                        </div>
                                                    @endif
                                                </div>

                                            </div>
                                        </td>

                                        {{-- Owner --}}
                                        <td class="px-6 py-5">
                                            <div class="text-sm font-medium text-gray-700">
                                                {{ $owner?->name ?? '-' }}
                                            </div>
                                        </td>

                                        {{-- Email --}}
                                        <td class="px-6 py-5">
                                            <div class="text-sm text-gray-600">
                                                {{ $owner?->email ?? '-' }}
                                            </div>
                                        </td>

                                        {{-- Status --}}
                                        <td class="px-6 py-5">
                                            <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold ring-1 ring-inset {{ $statusClass }}">

                                                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>

                                                {{ $statusLabel }}
                                            </span>
                                        </td>

                                        {{-- Actions --}}
                                        <td class="px-6 py-5">
                                            <div class="flex flex-wrap items-center gap-2">

                                                @if ($tenant->status === 'active')

                                                    <form
                                                        method="POST"
                                                        action="{{ route('admin.tenants.status', $tenant) }}"
                                                    >
                                                        @csrf
                                                        @method('PATCH')

                                                        <input
                                                            type="hidden"
                                                            name="status"
                                                            value="suspended"
                                                        >

                                                        <button
                                                            type="submit"
                                                            onclick="return confirm('Suspend tenant {{ addslashes($tenant->name) }}? Owner dan kasir tenant ini tidak akan bisa mengakses sistem.')"
                                                            class="rounded-xl border border-red-100 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100"
                                                        >
                                                            Suspend
                                                        </button>
                                                    </form>

                                                @else

                                                    <form
                                                        method="POST"
                                                        action="{{ route('admin.tenants.status', $tenant) }}"
                                                    >
                                                        @csrf
                                                        @method('PATCH')

                                                        <input
                                                            type="hidden"
                                                            name="status"
                                                            value="active"
                                                        >

                                                        <button
                                                            type="submit"
                                                            onclick="return confirm('Aktifkan tenant {{ addslashes($tenant->name) }}?')"
                                                            class="rounded-xl border border-green-100 bg-green-50 px-3 py-2 text-xs font-semibold text-green-700 transition hover:bg-green-100"
                                                        >
                                                            Aktifkan
                                                        </button>
                                                    </form>

                                                @endif

                                                <a
                                                    href="{{ route('admin.tenants.categories', $tenant) }}"
                                                    class="rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs font-semibold text-gray-700 transition hover:border-green-200 hover:bg-green-50 hover:text-green-700"
                                                >
                                                    Kategori
                                                </a>

                                                <form
                                                    method="POST"
                                                    action="{{ route('admin.tenants.destroy', $tenant) }}"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        onclick="return confirm('Yakin ingin menghapus tenant {{ addslashes($tenant->name) }}? Semua data terkait tenant ini akan ikut terhapus.')"
                                                        class="rounded-xl border border-red-100 bg-white px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-50"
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
</x-app-layout>