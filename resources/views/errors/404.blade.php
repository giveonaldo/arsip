<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />
    <link rel="icon" type="image/x-icon" href="{{ asset('images/favicon/favicon.ico') }}">
    <title>
        {{ $title ?? (request()->routeIs('login') ? 'Login' : 'Sistem Arsip FT UMY') }}
    </title>
    @vite('resources/css/app.css')
    @livewireStyles
    @vite('resources/js/app.js')
</head>

<body>
    <section class="bg-white dark:bg-gray-900 ">
        <div class="container flex items-center min-h-screen px-6 py-12 mx-auto">
            <div>
                <p class="text-sm font-medium text-blue-500 dark:text-blue-400">404 error</p>
                <h1 class="mt-3 text-2xl font-semibold text-gray-800 dark:text-white md:text-3xl">Kami tidak bisa
                    menemukan halaman yang Anda maksud.</h1>
                <p class="mt-4 text-gray-500 dark:text-gray-400">Maaf, halaman yang anda cari mungkin sudah dipindah atau diganti.</p>

                <div class="flex items-center mt-6 gap-x-3">
                    <a href="{{ route('home') }}"
                        class="w-1/2 px-5 py-2 text-sm tracking-wide text-white transition-colors duration-200 bg-blue-500 rounded-lg shrink-0 sm:w-auto hover:bg-blue-600 dark:hover:bg-blue-500 dark:bg-blue-600">
                        Kembali ke Home
                    </a>
                </div>
            </div>
        </div>
    </section>
    @livewireScripts
</body>

</html>