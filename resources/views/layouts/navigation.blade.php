<nav x-data="{ open: false }" class="border-b border-emerald-100 bg-white shadow-sm">

    @php
        $user = auth()->user();
        $roleLabel = match ($user->role) {
            'super_admin' => 'Super Admin',
            'owner' => 'Owner',
            'cashier' => 'Kasir',
            default => ucfirst($user->role),
        };
    @endphp

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">

            {{-- Logo / Brand --}}
            <div class="flex min-w-0 items-center">

                <div class="flex shrink-0 items-center">
                    <a
                        href="{{ route('dashboard') }}"
                        class="rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
                    >
                        <div class="flex items-center gap-2.5">

                            {{-- Logo --}}
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-600 text-sm font-bold text-white shadow-sm">
                                K
                            </div>

                            <span class="hidden text-lg font-bold tracking-tight text-gray-800 sm:block">
                                Kasir App
                            </span>

                        </div>
                    </a>
                </div>

                {{-- Desktop Navigation --}}
                <div class="ml-6 hidden items-center gap-1 sm:ml-8 sm:flex">

                    @if ($user->role === 'super_admin')

                        <x-nav-link
                            :href="route('admin.tenants.index')"
                            :active="request()->routeIs('admin.tenants.*')"
                        >
                            Manajemen Tenant
                        </x-nav-link>

                    @else

                        <x-nav-link
                            :href="route('dashboard')"
                            :active="request()->routeIs('dashboard')"
                        >
                            Dashboard
                        </x-nav-link>

                        <x-nav-link
                            :href="route('transactions.index')"
                            :active="request()->routeIs('transactions.index')"
                        >
                            Kasir
                        </x-nav-link>

                        <x-nav-link
                            :href="route('transactions.history')"
                            :active="request()->routeIs('transactions.history')"
                        >
                            Riwayat
                        </x-nav-link>

                        @if ($user->role === 'owner')

                            <x-nav-link
                                :href="route('categories.index')"
                                :active="request()->routeIs('categories.*')"
                            >
                                Kategori
                            </x-nav-link>

                            <x-nav-link
                                :href="route('products.index')"
                                :active="request()->routeIs('products.*')"
                            >
                                Produk
                            </x-nav-link>

                            <x-nav-link
                                :href="route('cashiers.index')"
                                :active="request()->routeIs('cashiers.*')"
                            >
                                Tambah Kasir
                            </x-nav-link>

                            <x-nav-link
                                :href="route('reports.index')"
                                :active="request()->routeIs('reports.*')"
                            >
                                Laporan
                            </x-nav-link>

                        @endif

                    @endif

                </div>
            </div>

            {{-- Desktop User --}}
            <div class="hidden items-center gap-3 sm:flex">

                {{-- Role Badge --}}
                <div class="hidden items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 md:flex">

                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>

                    <span class="text-xs font-semibold text-emerald-700">
                        {{ $roleLabel }}
                    </span>

                </div>

                <x-dropdown align="right" width="48">

                    <x-slot name="trigger">

                        <button
                            type="button"
                            class="inline-flex items-center gap-2 rounded-lg border border-transparent bg-white px-3 py-2 text-sm font-medium text-gray-600 transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
                        >

                            {{-- Avatar --}}
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-emerald-50 text-xs font-bold text-emerald-700">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>

                            <div class="max-w-32 truncate">
                                {{ $user->name }}
                            </div>

                            <svg
                                class="h-4 w-4 fill-current text-gray-400"
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 20 20"
                                aria-hidden="true"
                            >
                                <path
                                    fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd"
                                />
                            </svg>

                        </button>

                    </x-slot>

                    <x-slot name="content">

                        <div class="border-b border-gray-100 px-4 py-3">

                            <p class="truncate text-sm font-semibold text-gray-900">
                                {{ $user->name }}
                            </p>

                            <p class="mt-0.5 truncate text-xs text-gray-500">
                                {{ $user->email }}
                            </p>

                            <p class="mt-2 text-xs font-medium text-emerald-600">
                                {{ $roleLabel }}
                            </p>

                        </div>

                        <x-dropdown-link :href="route('profile.edit')">
                            Profil
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link
                                :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();"
                            >
                                Keluar
                            </x-dropdown-link>
                        </form>

                    </x-slot>

                </x-dropdown>

            </div>

            {{-- Mobile Hamburger --}}
            <div class="-me-2 flex items-center sm:hidden">

                <button
                    type="button"
                    @click="open = ! open"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-gray-500 transition hover:bg-emerald-50 hover:text-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
                    :aria-expanded="open"
                    aria-label="Buka menu navigasi"
                >

                    <svg
                        class="h-6 w-6"
                        stroke="currentColor"
                        fill="none"
                        viewBox="0 0 24 24"
                        aria-hidden="true"
                    >

                        <path
                            :class="{ 'hidden': open, 'inline-flex': !open }"
                            class="inline-flex"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"
                        />

                        <path
                            :class="{ 'hidden': !open, 'inline-flex': open }"
                            class="hidden"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"
                        />

                    </svg>

                </button>

            </div>

        </div>
    </div>

    {{-- Mobile Navigation --}}
    <div
        x-cloak
        x-show="open"
        x-transition
        class="border-t border-emerald-100 sm:hidden"
    >

        <div class="space-y-1 px-4 pb-3 pt-3">

            <div class="mb-2 px-3 py-2">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                    Menu
                </p>
            </div>

            @if ($user->role === 'super_admin')

                <x-responsive-nav-link
                    :href="route('admin.tenants.index')"
                    :active="request()->routeIs('admin.tenants.*')"
                >
                    Manajemen Tenant
                </x-responsive-nav-link>

            @else

                <x-responsive-nav-link
                    :href="route('dashboard')"
                    :active="request()->routeIs('dashboard')"
                >
                    Dashboard
                </x-responsive-nav-link>

                <x-responsive-nav-link
                    :href="route('transactions.index')"
                    :active="request()->routeIs('transactions.index')"
                >
                    Kasir
                </x-responsive-nav-link>

                <x-responsive-nav-link
                    :href="route('transactions.history')"
                    :active="request()->routeIs('transactions.history')"
                >
                    Riwayat
                </x-responsive-nav-link>

                @if ($user->role === 'owner')

                    <x-responsive-nav-link
                        :href="route('categories.index')"
                        :active="request()->routeIs('categories.*')"
                    >
                        Kategori
                    </x-responsive-nav-link>

                    <x-responsive-nav-link
                        :href="route('products.index')"
                        :active="request()->routeIs('products.*')"
                    >
                        Produk
                    </x-responsive-nav-link>

                    <x-responsive-nav-link
                        :href="route('cashiers.index')"
                        :active="request()->routeIs('cashiers.*')"
                    >
                        Tambah Kasir
                    </x-responsive-nav-link>

                    <x-responsive-nav-link
                        :href="route('reports.index')"
                        :active="request()->routeIs('reports.*')"
                    >
                        Laporan
                    </x-responsive-nav-link>

                @endif

            @endif

        </div>

        {{-- Mobile User --}}
        <div class="border-t border-emerald-100 bg-emerald-50/40 pb-2 pt-4">

            <div class="flex items-center gap-3 px-7">

                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-sm font-bold text-emerald-700">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div class="min-w-0">

                    <div class="truncate text-sm font-semibold text-gray-900">
                        {{ $user->name }}
                    </div>

                    <div class="truncate text-xs text-gray-500">
                        {{ $user->email }}
                    </div>

                    <div class="mt-0.5 text-xs font-medium text-emerald-600">
                        {{ $roleLabel }}
                    </div>

                </div>

            </div>

            <div class="mt-3 space-y-1">

                <x-responsive-nav-link :href="route('profile.edit')">
                    Profil
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link
                        :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();"
                    >
                        Keluar
                    </x-responsive-nav-link>
                </form>

            </div>

        </div>

    </div>

</nav>