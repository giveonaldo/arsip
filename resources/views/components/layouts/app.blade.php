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
    @livewireStyles
    {{-- @vite('resources/css/app.css') --}}
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>
    @if (!request()->routeIs('login'))
    <livewire:navbar />
    @endif
    {{ $slot }}
    @stack('scripts')
    @livewireScripts
</body>

</html>