<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold tracking-tight text-gray-900">
                    Kasir
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Kelola akun kasir untuk bisnis kamu.
                </p>
            </div>

            <a
                href="{{ route('cashiers.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-green-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-green-600/20 transition hover:-translate-y-0.5 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Kasir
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

            {{-- Business Info --}}
            <div class="mb-6 overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-xl shadow-gray-200/40">
                <div class="flex flex-col gap-5 px-6 py-6 sm:flex-row sm:items-center sm:justify-between sm:px-8">

                    <div class="flex items-center gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-green-50 text-green-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 21h18M5 21V7a2 2 0 012-2h10a2 2 0 012 2v14M9 9h2m-2 4h2m2-4h2m-2 4h2"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                Bisnis
                            </p>

                            <p class="mt-1 text-lg font-semibold text-gray-900">
                                {{ auth()->user()->business->name }}
                            </p>
                        </div>
                    </div>

                    <div class="rounded-xl border border-green-100 bg-green-50 px-5 py-3">
                        <p class="text-xs font-semibold uppercase tracking-wide text-green-600">
                            Total Kasir
                        </p>

                        <p class="mt-0.5 text-xl font-bold text-green-700">
                            {{ $cashiers->count() }}
                        </p>
                    </div>

                </div>
            </div>

            {{-- Cashier List --}}
            <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-xl shadow-gray-200/40">

                <div class="border-b border-gray-100 px-6 py-6 sm:px-8">
                    <div class="flex items-start gap-4">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-green-50 text-green-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>

                        <div>
                            <h1 class="text-lg font-semibold text-gray-900">
                                Daftar Kasir
                            </h1>

                            <p class="mt-1 text-sm text-gray-500">
                                Kelola akun yang memiliki akses sebagai kasir.
                            </p>
                        </div>
                    </div>
                </div>

                @if ($cashiers->isEmpty())

                    <div class="px-6 py-16 text-center sm:px-8">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-green-50 text-green-600">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>

                        <p class="mt-5 text-sm font-semibold text-gray-900">
                            Belum ada kasir
                        </p>

                        <p class="mx-auto mt-1 max-w-md text-sm leading-6 text-gray-500">
                            Tambahkan kasir pertama untuk membantu menjalankan transaksi.
                        </p>

                        <a
                            href="{{ route('cashiers.create') }}"
                            class="mt-6 inline-flex items-center gap-2 rounded-xl bg-green-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-green-600/20 transition hover:-translate-y-0.5 hover:bg-green-700"
                        >
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4"/>
                            </svg>
                            Tambah Kasir
                        </a>
                    </div>

                @else

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-100">

                            <thead class="bg-gray-50/80">
                                <tr>
                                    <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-gray-400">
                                        Nama
                                    </th>

                                    <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-gray-400">
                                        Email
                                    </th>

                                    <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-gray-400">
                                        Role
                                    </th>

                                    <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-gray-400">
                                        Dibuat
                                    </th>

                                    <th class="px-6 py-3.5 text-right text-xs font-semibold uppercase tracking-wide text-gray-400">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100 bg-white">

                                @foreach ($cashiers as $cashier)

                                    <tr class="transition hover:bg-green-50/30">

                                        <td class="whitespace-nowrap px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-green-50 text-sm font-bold text-green-600">
                                                    {{ strtoupper(substr($cashier->name, 0, 1)) }}
                                                </div>

                                                <div class="text-sm font-semibold text-gray-900">
                                                    {{ $cashier->name }}
                                                </div>
                                            </div>
                                        </td>

                                        <td class="whitespace-nowrap px-6 py-4">
                                            <div class="text-sm text-gray-600">
                                                {{ $cashier->email }}
                                            </div>
                                        </td>

                                        <td class="whitespace-nowrap px-6 py-4">
                                            <span class="inline-flex items-center rounded-lg bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-700">
                                                {{ ucfirst($cashier->role) }}
                                            </span>
                                        </td>

                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                            {{ $cashier->created_at->format('d M Y H:i') }}
                                        </td>

                                        <td class="whitespace-nowrap px-6 py-4">
                                            <div class="flex items-center justify-end gap-2">

                                                <a
                                                    href="{{ route('cashiers.edit', $cashier->id) }}"
                                                    class="rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 transition hover:border-green-200 hover:bg-green-50 hover:text-green-700"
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