<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <title>Login - RESPAWN</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 font-sans antialiased">

    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-8">

        {{-- Logo RESPAWN --}}
        <div class="mb-5">
            <svg viewBox="40 40 100 100" class="h-16 w-16" role="img" aria-label="Respawn">

                <rect x="40" y="40" width="100" height="100" rx="22" fill="#2563EB" />

                <path d="M112.5 77 A26 26 0 1 1 96.7 64.9" fill="none" stroke="#FFFFFF" stroke-width="6"
                    stroke-linecap="round" />

                <polygon points="106,67 98.8,56 94.6,73" fill="#FFFFFF" />

                <polygon points="84,79 84,101 101,90" fill="#FFFFFF" />
            </svg>
        </div>

        {{-- Kotak Login --}}
        <div class="w-full max-w-md overflow-hidden rounded-xl border border-gray-200 bg-white px-6 py-8 sm:px-8">
            {{ $slot }}
        </div>

        {{-- Keterangan --}}
        <div class="mt-5 text-center">
            <p class="text-xs text-gray-500">
                Sistem Informasi Rental PlayStation
            </p>

            <p class="mt-2 text-xs text-gray-400">
                RESPAWN &copy; {{ date('Y') }}
            </p>
        </div>

    </div>

</body>

</html>
