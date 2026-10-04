<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold text-gray-900">
                    Tenant Management
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Kelola bisnis dan akses tenant di sistem.
                </p>
            </div>

            <a
                href="{{ route('admin.tenants.create') }}"
                class="inline-flex items-center rounded-xl bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-gray-800"
            >
                + Tambah Tenant
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                <div class="border-b border-gray-100 px-6 py-5">
                    <h1 class="text-lg font-semibold text-gray-900">
                        Daftar Tenant
                    </h1>

                    <p class="mt-1 text-sm text-gray-500">
                        Pantau status bisnis dan kelola akses tenant.
                    </p>
                </div>

                @if ($tenants->isEmpty())

                    <div class="px-6 py-12 text-center">
                        <p class="text-sm font-medium text-gray-900">
                            Belum ada tenant
                        </p>

                        <p class="mt-1 text-sm text-gray-500">
                            Tambahkan tenant pertama untuk mulai menggunakan sistem.
                        </p>

                        <a
                            href="{{ route('admin.tenants.create') }}"
                            class="mt-5 inline-flex items-center rounded-xl bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-gray-800"
                        >
                            + Tambah Tenant
                        </a>
                    </div>

                @else

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-100">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Bisnis
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Owner
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Email
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Status
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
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

                                    <tr class="transition hover:bg-gray-50">

                                        <td class="px-6 py-4">
                                            <div class="font-medium text-gray-900">
                                                {{ $tenant->name }}
                                            </div>

                                            @if ($tenant->business_type)
                                                <div class="mt-0.5 text-xs text-gray-500">
                                                    {{ $tenant->business_type }}
                                                </div>
                                            @endif
                                        </td>

                                        <td class="px-6 py-4 text-sm text-gray-700">
                                            {{ $owner?->name ?? '-' }}
                                        </td>

                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ $owner?->email ?? '-' }}
                                        </td>

                                        <td class="px-6 py-4">
                                            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusClass }}">
                                                {{ $statusLabel }}
                                            </span>
                                        </td>

                                        <td class="px-6 py-4">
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
                                                            class="rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-100"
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
                                                            class="rounded-lg border border-green-200 bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700 transition hover:bg-green-100"
                                                        >
                                                            Aktifkan
                                                        </button>
                                                    </form>

                                                @endif

                                                <a
                                                    href="{{ route('admin.tenants.categories', $tenant) }}"
                                                    class="rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-50"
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
                                                        class="rounded-lg border border-red-200 bg-white px-3 py-1.5 text-xs font-semibold text-red-600 transition hover:bg-red-50"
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