<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold text-gray-900">
                    Monitoring Kategori
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    {{ $business->name }}
                </p>
            </div>

            <a
                href="{{ route('admin.tenants.index') }}"
                class="rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50"
            >
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                <div class="border-b border-gray-100 px-6 py-5 sm:px-8">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                        <div>
                            <h1 class="text-lg font-semibold text-gray-900">
                                Daftar Kategori
                            </h1>

                            <p class="mt-1 text-sm text-gray-500">
                                Kategori yang dimiliki oleh tenant
                                <span class="font-medium text-gray-700">
                                    {{ $business->name }}
                                </span>.
                            </p>
                        </div>

                        <div class="rounded-xl bg-gray-50 px-4 py-2 text-sm text-gray-600">
                            Total
                            <span class="font-semibold text-gray-900">
                                {{ $categories->count() }}
                            </span>
                        </div>

                    </div>
                </div>

                @if ($categories->isEmpty())

                    <div class="px-6 py-12 text-center sm:px-8">
                        <p class="text-sm font-semibold text-gray-900">
                            Belum ada kategori
                        </p>

                        <p class="mt-1 text-sm text-gray-500">
                            Tenant ini belum memiliki kategori produk.
                        </p>
                    </div>

                @else

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-100">

                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        ID
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Nama Kategori
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Dibuat
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100 bg-white">

                                @foreach ($categories as $category)

                                    <tr class="transition hover:bg-gray-50">

                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            #{{ $category->id }}
                                        </td>

                                        <td class="px-6 py-4">
                                            <span class="text-sm font-semibold text-gray-900">
                                                {{ $category->name }}
                                            </span>
                                        </td>

                                        <td class="px-6 py-4 text-sm text-gray-500">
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