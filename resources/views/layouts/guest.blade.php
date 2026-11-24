<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login - Rental PS</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-100">

    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-12">

        {{-- Logo Respawn --}}
        <div class="mb-6">
            <svg viewBox="40 40 100 100" class="h-16 w-16" role="img" aria-label="Respawn">
                <rect x="40" y="40" width="100" height="100" rx="22" fill="#2563EB" />
                <path d="M112.5 77 A26 26 0 1 1 96.7 64.9" fill="none" stroke="#fff" stroke-width="6"
                    stroke-linecap="round" />
                <polygon points="106,67 98.8,56 94.6,73" fill="#fff" />
                <polygon points="84,79 84,101 101,90" fill="#fff" />
            </svg>
        </div>

        {{-- Kotak Login --}}
        <div
            class="w-full max-w-md overflow-hidden rounded-2xl border border-gray-200 bg-white px-7 py-8 shadow-lg sm:px-9">

            {{ $slot }}

        </div>

        {{-- Keterangan --}}
        <p class="mt-6 text-center text-xs text-gray-500">
            Sistem Informasi Rental PS
        </p>

    </div>

</body>

</html>
