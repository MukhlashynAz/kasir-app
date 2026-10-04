<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold text-gray-900">
                    Kasir
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Kelola akun kasir untuk bisnis kamu.
                </p>
            </div>

            <a
                href="{{ route('cashiers.create') }}"
                class="inline-flex items-center rounded-xl bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-gray-800"
            >
                + Tambah Kasir
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Success Message --}}
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3">
                    <p class="text-sm font-medium text-green-700">
                        {{ session('success') }}
                    </p>
                </div>
            @endif

            {{-- Business Info --}}
            <div class="mb-6 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="flex flex-col gap-4 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Bisnis
                        </p>

                        <p class="mt-1 text-lg font-semibold text-gray-900">
                            {{ auth()->user()->business->name }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-gray-50 px-4 py-3">
                        <p class="text-xs font-medium text-gray-500">
                            Total Kasir
                        </p>

                        <p class="mt-0.5 text-lg font-semibold text-gray-900">
                            {{ $cashiers->count() }}
                        </p>
                    </div>

                </div>
            </div>

            {{-- Cashier List --}}
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                <div class="border-b border-gray-100 px-6 py-5">
                    <h1 class="text-lg font-semibold text-gray-900">
                        Daftar Kasir
                    </h1>

                    <p class="mt-1 text-sm text-gray-500">
                        Kelola akun yang memiliki akses sebagai kasir.
                    </p>
                </div>

                @if ($cashiers->isEmpty())

                    <div class="px-6 py-12 text-center">

                        <p class="text-sm font-semibold text-gray-900">
                            Belum ada kasir
                        </p>

                        <p class="mt-1 text-sm text-gray-500">
                            Tambahkan kasir pertama untuk membantu menjalankan transaksi.
                        </p>

                        <a
                            href="{{ route('cashiers.create') }}"
                            class="mt-5 inline-flex items-center rounded-xl bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-gray-800"
                        >
                            + Tambah Kasir
                        </a>

                    </div>

                @else

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-100">

                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Nama
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Email
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Role
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Dibuat
                                    </th>

                                    <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100 bg-white">

                                @foreach ($cashiers as $cashier)

                                    <tr class="transition hover:bg-gray-50">

                                        <td class="px-6 py-4">
                                            <div class="text-sm font-semibold text-gray-900">
                                                {{ $cashier->name }}
                                            </div>
                                        </td>

                                        <td class="px-6 py-4">
                                            <div class="text-sm text-gray-600">
                                                {{ $cashier->email }}
                                            </div>
                                        </td>

                                        <td class="px-6 py-4">
                                            <span class="inline-flex rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-700">
                                                {{ ucfirst($cashier->role) }}
                                            </span>
                                        </td>

                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            {{ $cashier->created_at->format('d M Y H:i') }}
                                        </td>

                                        <td class="px-6 py-4">
                                            <div class="flex items-center justify-end gap-2">

                                                <a
                                                    href="{{ route('cashiers.edit', $cashier->id) }}"
                                                    class="rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-50"
                                                >
                                                    Edit
                                                </a>

                                                <form
                                                    method="POST"
                                                    action="{{ route('cashiers.destroy', $cashier->id) }}"
                                                    onsubmit="return confirm('Yakin ingin menghapus kasir {{ addslashes($cashier->name) }}?');"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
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
</x-app-layout>