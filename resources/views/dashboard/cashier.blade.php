<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                        Area Kasir
                    </span>
                </div>

                <h2 class="mt-1 text-xl font-bold tracking-tight text-gray-900">
                    Dashboard Kasir
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Kelola transaksi pelanggan dengan cepat dan mudah.
                </p>
            </div>

            <a
                href="{{ route('transactions.index') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition duration-200 hover:bg-emerald-700 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
            >
                <span class="text-lg leading-none">+</span>
                Transaksi Baru
            </a>
        </div>
    </x-slot>

    @php
        $user = auth()->user();
        $business = $user->business;
    @endphp

    <div class="min-h-screen bg-gray-50 py-6 sm:py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Welcome Hero --}}
            <section class="relative overflow-hidden rounded-3xl bg-emerald-600 shadow-lg shadow-emerald-100">
                <div class="relative z-10 p-6 sm:p-8 lg:p-10">
                    <div class="max-w-2xl">
                        <div class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 backdrop-blur-sm">
                            <span class="h-1.5 w-1.5 rounded-full bg-white"></span>
                            <span class="text-xs font-medium text-white/90">
                                Siap melayani pelanggan
                            </span>
                        </div>

                        <p class="mt-5 text-sm font-medium text-emerald-100">
                            Selamat datang,
                        </p>

                        <h1 class="mt-1 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                            {{ $user->name }}
                        </h1>

                        <p class="mt-3 max-w-xl text-sm leading-6 text-emerald-50 sm:text-base">
                            Kelola transaksi pelanggan di
                            <span class="font-semibold text-white">
                                {{ $business?->name ?? 'bisnis kamu' }}
                            </span>
                            dengan proses kasir yang sederhana dan cepat.
                        </p>

                        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                            <a
                                href="{{ route('transactions.index') }}"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-emerald-700 shadow-sm transition hover:bg-emerald-50 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-emerald-600"
                            >
                                Buka Kasir
                                <span aria-hidden="true">→</span>
                            </a>

                            <a
                                href="{{ route('transactions.history') }}"
                                class="inline-flex items-center justify-center rounded-xl border border-white/25 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-emerald-600"
                            >
                                Riwayat Transaksi
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Decorative background --}}
                <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full border border-white/10"></div>
                <div class="pointer-events-none absolute -right-8 -top-8 h-48 w-48 rounded-full border border-white/10"></div>
                <div class="pointer-events-none absolute -bottom-28 right-28 h-64 w-64 rounded-full bg-white/[0.05]"></div>
                <div class="pointer-events-none absolute -bottom-16 -left-16 h-40 w-40 rounded-full bg-white/[0.04]"></div>
            </section>

            {{-- Quick Actions --}}
            <section>
                <div class="mb-4">
                    <h2 class="text-lg font-bold text-gray-900">
                        Aktivitas Utama
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        Akses fitur yang paling sering digunakan saat bekerja.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                    {{-- Kasir --}}
                    <a
                        href="{{ route('transactions.index') }}"
                        class="group relative overflow-hidden rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-lg hover:shadow-emerald-100/50 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 sm:p-6"
                    >
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-xl font-medium text-emerald-600">
                                +
                            </div>

                            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-gray-50 text-gray-400 transition group-hover:bg-emerald-600 group-hover:text-white">
                                →
                            </span>
                        </div>

                        <div class="mt-5">
                            <h3 class="text-lg font-bold text-gray-900">
                                Kasir
                            </h3>

                            <p class="mt-2 text-sm leading-6 text-gray-500">
                                Pilih produk, kelola keranjang, dan proses pembayaran pelanggan.
                            </p>
                        </div>

                        <div class="mt-5 text-sm font-semibold text-emerald-600">
                            Mulai transaksi
                            <span aria-hidden="true">→</span>
                        </div>
                    </a>

                    {{-- Riwayat --}}
                    <a
                        href="{{ route('transactions.history') }}"
                        class="group relative overflow-hidden rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-lg hover:shadow-emerald-100/50 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 sm:p-6"
                    >
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-xl font-medium text-emerald-600">
                                ◷
                            </div>

                            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-gray-50 text-gray-400 transition group-hover:bg-emerald-600 group-hover:text-white">
                                →
                            </span>
                        </div>

                        <div class="mt-5">
                            <h3 class="text-lg font-bold text-gray-900">
                                Riwayat Transaksi
                            </h3>

                            <p class="mt-2 text-sm leading-6 text-gray-500">
                                Cari transaksi sebelumnya dan buka detail pembayaran atau struk.
                            </p>
                        </div>

                        <div class="mt-5 text-sm font-semibold text-emerald-600">
                            Buka riwayat
                            <span aria-hidden="true">→</span>
                        </div>
                    </a>

                </div>
            </section>

            {{-- Workflow --}}
            <section>
                <div class="mb-4">
                    <h2 class="text-lg font-bold text-gray-900">
                        Alur Transaksi
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        Tiga langkah utama untuk menyelesaikan transaksi pelanggan.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

                    {{-- Step 1 --}}
                    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-sm font-bold text-white">
                                1
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-emerald-600">
                                    Langkah 01
                                </p>

                                <h3 class="mt-0.5 font-bold text-gray-900">
                                    Pilih Produk
                                </h3>
                            </div>
                        </div>

                        <p class="mt-4 text-sm leading-6 text-gray-500">
                            Cari produk yang dibeli pelanggan dan tambahkan ke keranjang.
                        </p>
                    </div>

                    {{-- Step 2 --}}
                    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-sm font-bold text-white">
                                2
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-emerald-600">
                                    Langkah 02
                                </p>

                                <h3 class="mt-0.5 font-bold text-gray-900">
                                    Pembayaran
                                </h3>
                            </div>
                        </div>

                        <p class="mt-4 text-sm leading-6 text-gray-500">
                            Pilih metode pembayaran seperti tunai, QRIS, atau transfer.
                        </p>
                    </div>

                    {{-- Step 3 --}}
                    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-sm font-bold text-white">
                                3
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-emerald-600">
                                    Langkah 03
                                </p>

                                <h3 class="mt-0.5 font-bold text-gray-900">
                                    Selesai
                                </h3>
                            </div>
                        </div>

                        <p class="mt-4 text-sm leading-6 text-gray-500">
                            Transaksi tersimpan dan detail struk dapat dibuka kembali dari riwayat.
                        </p>
                    </div>

                </div>
            </section>

            {{-- Account Information --}}
            <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-5 py-5 sm:px-6">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <h2 class="font-bold text-gray-900">
                                Informasi Akun
                            </h2>

                            <p class="mt-1 text-sm text-gray-500">
                                Informasi akun yang digunakan untuk aktivitas kasir.
                            </p>
                        </div>

                        <span class="inline-flex w-fit items-center rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                            Kasir Aktif
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2 sm:p-6">

                    <div class="rounded-xl border border-gray-100 bg-gray-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Nama Kasir
                        </p>

                        <p class="mt-2 break-words font-semibold text-gray-900">
                            {{ $user->name }}
                        </p>

                        <p class="mt-1 text-sm leading-5 text-gray-500">
                            Nama ini otomatis tercatat pada setiap transaksi.
                        </p>
                    </div>

                    <div class="rounded-xl border border-gray-100 bg-gray-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Bisnis
                        </p>

                        <p class="mt-2 break-words font-semibold text-gray-900">
                            {{ $business?->name ?? 'Belum diatur' }}
                        </p>

                        <p class="mt-1 text-sm leading-5 text-gray-500">
                            Akun kasir terhubung ke bisnis ini.
                        </p>
                    </div>

                </div>
            </section>

            {{-- Tips --}}
            <section class="rounded-2xl border border-emerald-100 bg-emerald-50 p-5 sm:p-6">
                <div class="flex items-start gap-4">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-sm font-bold text-emerald-700">
                        i
                    </div>

                    <div>
                        <h3 class="font-bold text-emerald-900">
                            Tips Kasir
                        </h3>

                        <p class="mt-1 text-sm leading-6 text-emerald-800">
                            Pastikan produk, jumlah, dan metode pembayaran sudah benar sebelum menyelesaikan transaksi.
                        </p>
                    </div>
                </div>
            </section>

            <p class="pb-2 text-center text-xs text-gray-400">
                Dashboard Kasir · KasirApp
            </p>

        </div>
    </div>
</x-app-layout>