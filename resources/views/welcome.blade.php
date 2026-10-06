<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>KasirApp - Solusi Kasir Modern</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        * {
            scroll-behavior: smooth;
        }

        body {
            font-family: Inter, ui-sans-serif, system-ui, -apple-system,
                BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        /* Background glow */
        .hero-background {
            background:
                radial-gradient(
                    circle at 10% 20%,
                    rgba(34, 197, 94, 0.10),
                    transparent 30%
                ),
                radial-gradient(
                    circle at 90% 20%,
                    rgba(22, 163, 74, 0.08),
                    transparent 28%
                ),
                radial-gradient(
                    circle at 50% 100%,
                    rgba(134, 239, 172, 0.10),
                    transparent 35%
                );
        }

        /* Floating animation */
        .float {
            animation: floating 6s ease-in-out infinite;
        }

        .float-delay {
            animation: floating 7s ease-in-out infinite;
            animation-delay: 1s;
        }

        @keyframes floating {
            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-12px);
            }
        }

        /* Pulse */
        .pulse-soft {
            animation: pulseSoft 3s ease-in-out infinite;
        }

        @keyframes pulseSoft {
            0%,
            100% {
                opacity: 0.5;
            }

            50% {
                opacity: 0.9;
            }
        }
    </style>
</head>


<body class="bg-white text-gray-900 antialiased">


    <!-- =====================================================
         BACKGROUND ORNAMENT
    ====================================================== -->

    <div class="fixed inset-0 -z-20 hero-background"></div>

    <div class="fixed -top-32 -left-32
                w-80 h-80
                rounded-full
                bg-green-100/50
                blur-3xl
                -z-10">
    </div>

    <div class="fixed -bottom-40 -right-32
                w-96 h-96
                rounded-full
                bg-emerald-100/50
                blur-3xl
                -z-10">
    </div>


    <!-- =====================================================
         NAVBAR
    ====================================================== -->

    <header class="relative z-50">

        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            <nav class="h-20 flex items-center justify-between">


                <!-- LOGO -->

                <a href="/" class="flex items-center gap-3">

                    <div class="w-10 h-10
                                rounded-xl
                                bg-green-600
                                flex items-center justify-center
                                shadow-lg
                                shadow-green-600/20">

                        <svg
                            class="w-5 h-5 text-white"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2
                                   3 .895 3 2-1.343 2-3 2m0-8c1.11 0
                                   2.08.402 2.599 1M12 8V7m0 1v8m0
                                   0v1m0-1c-1.11 0-2.08-.402-2.599-1
                                   M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                            />
                        </svg>

                    </div>


                    <div>

                        <div class="text-xl font-bold tracking-tight">
                            Kasir<span class="text-green-600">App</span>
                        </div>

                        <div class="text-[9px]
                                    uppercase
                                    tracking-[0.18em]
                                    text-gray-400">
                            Smart Business Solution
                        </div>

                    </div>

                </a>


                <!-- DESKTOP MENU -->

                <div class="hidden md:flex items-center gap-8">

                    <a
                        href="#fitur"
                        class="text-sm font-medium
                               text-gray-600
                               hover:text-green-600
                               transition"
                    >
                        Fitur
                    </a>


                    <a
                        href="#tentang"
                        class="text-sm font-medium
                               text-gray-600
                               hover:text-green-600
                               transition"
                    >
                        Tentang
                    </a>


                    <a
                        href="{{ route('login') }}"
                        class="px-5 py-2.5
                               rounded-xl
                               border border-green-600
                               text-green-700
                               text-sm font-semibold
                               hover:bg-green-600
                               hover:text-white
                               transition"
                    >
                        Login
                    </a>

                </div>

            </nav>

        </div>

    </header>



    <!-- =====================================================
         HERO
    ====================================================== -->

    <main>

        <section class="relative overflow-hidden">

            <div class="max-w-7xl mx-auto
                        px-6 lg:px-8">

                <div class="min-h-[calc(100vh-80px)]
                            grid lg:grid-cols-2
                            items-center
                            gap-12
                            py-16 lg:py-20">


                    <!-- =================================================
                         LEFT CONTENT
                    ================================================= -->

                    <div class="relative z-10">


                        <!-- BADGE -->

                        <div class="inline-flex items-center gap-2
                                    px-4 py-2
                                    rounded-full
                                    bg-green-50
                                    border border-green-100
                                    text-green-700
                                    text-sm font-medium">

                            <span class="relative flex h-2.5 w-2.5">

                                <span class="absolute
                                             inline-flex
                                             h-full w-full
                                             rounded-full
                                             bg-green-400
                                             opacity-60
                                             pulse-soft">
                                </span>

                                <span class="relative
                                             inline-flex
                                             rounded-full
                                             h-2.5 w-2.5
                                             bg-green-500">
                                </span>

                            </span>

                            Solusi Kasir Modern untuk UMKM

                        </div>


                        <!-- HEADING -->

                        <h1 class="mt-7
                                   text-5xl
                                   sm:text-6xl
                                   lg:text-[64px]
                                   font-extrabold
                                   leading-[1.05]
                                   tracking-tight">

                            Kelola Bisnis.

                            <br>

                            <span class="text-green-600">
                                Lebih Mudah.
                            </span>

                        </h1>


                        <!-- DESCRIPTION -->

                        <p class="mt-7
                                  max-w-xl
                                  text-lg
                                  leading-8
                                  text-gray-500">

                            Sistem kasir modern untuk membantu UMKM
                            mengelola transaksi, produk, stok,
                            dan aktivitas bisnis dalam satu tempat.

                        </p>


                        <!-- BUTTON -->

                        <div class="flex flex-wrap
                                    items-center
                                    gap-4
                                    mt-9">


                            <a
                                href="{{ route('login') }}"
                                class="group
                                       inline-flex
                                       items-center
                                       justify-center
                                       gap-2
                                       px-6 py-3.5
                                       rounded-xl
                                       bg-green-600
                                       text-white
                                       font-semibold
                                       shadow-lg
                                       shadow-green-600/20
                                       hover:bg-green-700
                                       hover:-translate-y-0.5
                                       transition"
                            >

                                Mulai Sekarang

                                <svg
                                    class="w-5 h-5
                                           group-hover:translate-x-1
                                           transition"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M13 7l5 5m0 0l-5 5m5-5H6"
                                    />
                                </svg>

                            </a>


                            <a
                                href="#fitur"
                                class="px-6 py-3.5
                                       rounded-xl
                                       border border-gray-200
                                       bg-white
                                       text-gray-700
                                       font-semibold
                                       hover:border-green-200
                                       hover:bg-green-50
                                       transition"
                            >
                                Lihat Fitur
                            </a>

                        </div>


                        <!-- SMALL INFO -->

                        <div class="flex flex-wrap
                                    items-center
                                    gap-7
                                    mt-10">


                            <div>

                                <p class="text-xl
                                          font-bold
                                          text-gray-900">
                                    24/7
                                </p>

                                <p class="mt-1
                                          text-sm
                                          text-gray-500">
                                    Akses sistem
                                </p>

                            </div>


                            <div class="h-10 w-px bg-gray-200"></div>


                            <div>

                                <p class="text-xl
                                          font-bold
                                          text-gray-900">
                                    Simple
                                </p>

                                <p class="mt-1
                                          text-sm
                                          text-gray-500">
                                    Mudah digunakan
                                </p>

                            </div>


                            <div class="h-10 w-px bg-gray-200"></div>


                            <div>

                                <p class="text-xl
                                          font-bold
                                          text-gray-900">
                                    UMKM
                                </p>

                                <p class="mt-1
                                          text-sm
                                          text-gray-500">
                                    Fokus utama
                                </p>

                            </div>

                        </div>

                    </div>



                    <!-- =================================================
                         RIGHT ORNAMENT
                    ================================================== -->

                    <div class="relative
                                min-h-[420px]
                                flex
                                items-center
                                justify-center">


                        <!-- LARGE GLOW -->

                        <div class="absolute
                                    w-80 h-80
                                    rounded-full
                                    bg-green-100
                                    blur-3xl
                                    opacity-70">
                        </div>


                        <!-- DECORATIVE RINGS -->

                        <div class="absolute
                                    w-[360px]
                                    h-[360px]
                                    rounded-full
                                    border
                                    border-green-100">
                        </div>


                        <div class="absolute
                                    w-[300px]
                                    h-[300px]
                                    rounded-full
                                    border
                                    border-green-200">
                        </div>


                        <div class="absolute
                                    w-[240px]
                                    h-[240px]
                                    rounded-full
                                    border
                                    border-green-100">
                        </div>


                        <!-- MAIN CIRCLE -->

                        <div class="relative
                                    w-52 h-52
                                    sm:w-60 sm:h-60
                                    rounded-full
                                    bg-gradient-to-br
                                    from-green-50
                                    via-white
                                    to-emerald-50
                                    border border-green-100
                                    shadow-2xl
                                    shadow-green-100/70
                                    flex items-center
                                    justify-center
                                    float">


                            <!-- DOLLAR ICON -->

                            <div class="w-24 h-24
                                        sm:w-28 sm:h-28
                                        rounded-3xl
                                        bg-green-600
                                        flex items-center
                                        justify-center
                                        shadow-xl
                                        shadow-green-600/30">

                                <span class="text-5xl
                                             sm:text-6xl
                                             font-bold
                                             text-white">
                                    $
                                </span>

                            </div>

                        </div>



                        <!-- FLOATING CARD 1 -->

                        <div class="absolute
                                    top-8
                                    right-0
                                    sm:right-8
                                    bg-white
                                    rounded-2xl
                                    border border-gray-100
                                    shadow-xl
                                    shadow-gray-200/60
                                    px-5 py-4
                                    float-delay">

                            <div class="flex items-center gap-3">

                                <div class="w-10 h-10
                                            rounded-xl
                                            bg-green-50
                                            flex items-center
                                            justify-center">

                                    <svg
                                        class="w-5 h-5 text-green-600"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"
                                        />
                                    </svg>

                                </div>


                                <div>

                                    <p class="text-xs text-gray-400">
                                        Penjualan
                                    </p>

                                    <p class="font-bold text-gray-900">
                                        Berkembang
                                    </p>

                                </div>

                            </div>

                        </div>



                        <!-- FLOATING CARD 2 -->

                        <div class="absolute
                                    bottom-8
                                    left-0
                                    sm:left-4
                                    bg-white
                                    rounded-2xl
                                    border border-gray-100
                                    shadow-xl
                                    shadow-gray-200/60
                                    px-5 py-4
                                    float">

                            <div class="flex items-center gap-3">

                                <div class="w-10 h-10
                                            rounded-xl
                                            bg-green-600
                                            flex items-center
                                            justify-center">

                                    <svg
                                        class="w-5 h-5 text-white"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M5 12h14M12 5l7 7-7 7"
                                        />
                                    </svg>

                                </div>


                                <div>

                                    <p class="text-xs text-gray-400">
                                        Transaksi
                                    </p>

                                    <p class="font-bold text-gray-900">
                                        Lebih mudah
                                    </p>

                                </div>

                            </div>

                        </div>



                        <!-- DECORATIVE DOTS -->

                        <div class="absolute
                                    top-20
                                    left-10
                                    w-4 h-4
                                    rounded-full
                                    bg-green-400">
                        </div>


                        <div class="absolute
                                    bottom-24
                                    right-12
                                    w-3 h-3
                                    rounded-full
                                    bg-green-500">
                        </div>


                        <div class="absolute
                                    top-36
                                    right-4
                                    w-2 h-2
                                    rounded-full
                                    bg-green-300">
                        </div>

                    </div>

                </div>

            </div>

        </section>



        <!-- =====================================================
             FEATURES
        ====================================================== -->

        <section
            id="fitur"
            class="py-24
                   bg-gray-50/70
                   border-t
                   border-gray-100"
        >

            <div class="max-w-7xl
                        mx-auto
                        px-6
                        lg:px-8">


                <!-- TITLE -->

                <div class="max-w-2xl
                            mx-auto
                            text-center">

                    <span class="text-sm
                                 font-semibold
                                 text-green-600
                                 uppercase
                                 tracking-widest">
                        Fitur Utama
                    </span>


                    <h2 class="mt-3
                               text-3xl
                               lg:text-4xl
                               font-bold
                               text-gray-900">

                        Semua yang dibutuhkan
                        untuk mengelola bisnis

                    </h2>


                    <p class="mt-4
                              text-gray-500
                              leading-7">

                        Kelola operasional bisnis dengan lebih praktis
                        melalui satu sistem kasir yang terstruktur.

                    </p>

                </div>



                <!-- FEATURE CARDS -->

                <div class="grid
                            md:grid-cols-3
                            gap-6
                            mt-14">


                    <!-- CARD 1 -->

                    <div class="group
                                bg-white
                                p-7
                                rounded-2xl
                                border border-gray-100
                                hover:border-green-200
                                hover:shadow-xl
                                hover:shadow-green-100/50
                                hover:-translate-y-1
                                transition">


                        <div class="w-12 h-12
                                    rounded-xl
                                    bg-green-50
                                    flex items-center
                                    justify-center
                                    group-hover:bg-green-600
                                    transition">

                            <svg
                                class="w-6 h-6
                                       text-green-600
                                       group-hover:text-white
                                       transition"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M3 3h18v18H3V3zm4 4h10v4H7V7zm0 7h4v3H7v-3zm6 0h4v3h-4v-3z"
                                />
                            </svg>

                        </div>


                        <h3 class="mt-5
                                   text-lg
                                   font-bold
                                   text-gray-900">

                            Transaksi Cepat

                        </h3>


                        <p class="mt-2
                                  text-sm
                                  leading-6
                                  text-gray-500">

                            Proses transaksi pelanggan dengan cepat
                            dan mudah melalui sistem kasir.

                        </p>

                    </div>



                    <!-- CARD 2 -->

                    <div class="group
                                bg-white
                                p-7
                                rounded-2xl
                                border border-gray-100
                                hover:border-green-200
                                hover:shadow-xl
                                hover:shadow-green-100/50
                                hover:-translate-y-1
                                transition">


                        <div class="w-12 h-12
                                    rounded-xl
                                    bg-green-50
                                    flex items-center
                                    justify-center
                                    group-hover:bg-green-600
                                    transition">

                            <svg
                                class="w-6 h-6
                                       text-green-600
                                       group-hover:text-white
                                       transition"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"
                                />
                            </svg>

                        </div>


                        <h3 class="mt-5
                                   text-lg
                                   font-bold
                                   text-gray-900">

                            Manajemen Produk

                        </h3>


                        <p class="mt-2
                                  text-sm
                                  leading-6
                                  text-gray-500">

                            Kelola produk, kategori, harga,
                            dan stok secara lebih terorganisir.

                        </p>

                    </div>



                    <!-- CARD 3 -->

                    <div class="group
                                bg-white
                                p-7
                                rounded-2xl
                                border border-gray-100
                                hover:border-green-200
                                hover:shadow-xl
                                hover:shadow-green-100/50
                                hover:-translate-y-1
                                transition">


                        <div class="w-12 h-12
                                    rounded-xl
                                    bg-green-50
                                    flex items-center
                                    justify-center
                                    group-hover:bg-green-600
                                    transition">

                            <svg
                                class="w-6 h-6
                                       text-green-600
                                       group-hover:text-white
                                       transition"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h10a2 2 0 012 2v12a2 2 0 01-2 2z"
                                />
                            </svg>

                        </div>


                        <h3 class="mt-5
                                   text-lg
                                   font-bold
                                   text-gray-900">

                            Laporan Penjualan

                        </h3>


                        <p class="mt-2
                                  text-sm
                                  leading-6
                                  text-gray-500">

                            Pantau transaksi dan perkembangan
                            bisnis dengan informasi yang jelas.

                        </p>

                    </div>

                </div>

            </div>

        </section>



        <!-- =====================================================
             ABOUT / CTA
        ====================================================== -->

        <section
            id="tentang"
            class="py-24"
        >

            <div class="max-w-5xl
                        mx-auto
                        px-6
                        lg:px-8">


                <div class="relative
                            overflow-hidden
                            rounded-3xl
                            bg-green-700
                            px-8
                            py-16
                            text-center
                            shadow-2xl
                            shadow-green-900/20">


                    <!-- DECORATION -->

                    <div class="absolute
                                -top-24
                                -right-24
                                w-72 h-72
                                rounded-full
                                bg-green-500/30">
                    </div>


                    <div class="absolute
                                -bottom-28
                                -left-24
                                w-80 h-80
                                rounded-full
                                bg-green-800/40">
                    </div>


                    <div class="relative z-10">


                        <span class="text-sm
                                     font-semibold
                                     uppercase
                                     tracking-widest
                                     text-green-200">

                            KasirApp

                        </span>


                        <h2 class="mt-4
                                   text-3xl
                                   lg:text-4xl
                                   font-bold
                                   text-white">

                            Fokus pada bisnis,
                            biarkan sistem membantu Anda.

                        </h2>


                        <p class="max-w-2xl
                                  mx-auto
                                  mt-5
                                  leading-7
                                  text-green-100">

                            Dengan sistem kasir yang lebih terstruktur,
                            aktivitas penjualan dan pengelolaan bisnis
                            dapat dilakukan dengan lebih mudah.

                        </p>


                        <a
                            href="{{ route('login') }}"
                            class="inline-flex
                                   mt-8
                                   px-6 py-3.5
                                   rounded-xl
                                   bg-white
                                   text-green-700
                                   font-semibold
                                   hover:bg-green-50
                                   hover:-translate-y-0.5
                                   transition"
                        >
                            Mulai Sekarang
                        </a>

                    </div>

                </div>

            </div>

        </section>

    </main>



    <!-- =====================================================
         FOOTER
    ====================================================== -->

    <footer class="border-t
                   border-gray-100
                   bg-white">

        <div class="max-w-7xl
                    mx-auto
                    px-6
                    lg:px-8">


            <div class="py-8
                        flex flex-col
                        md:flex-row
                        items-center
                        justify-between
                        gap-4">


                <!-- LOGO -->

                <div class="flex items-center gap-3">

                    <div class="w-8 h-8
                                rounded-lg
                                bg-green-600
                                flex items-center
                                justify-center">

                        <span class="text-white
                                     font-bold
                                     text-sm">
                            $
                        </span>

                    </div>


                    <span class="font-bold text-gray-800">

                        Kasir<span class="text-green-600">
                            App
                        </span>

                    </span>

                </div>


                <!-- COPYRIGHT -->

                <p class="text-sm text-gray-400">

                    © {{ date('Y') }} KasirApp.
                    All rights reserved.

                </p>

            </div>

        </div>

    </footer>


</body>
</html>