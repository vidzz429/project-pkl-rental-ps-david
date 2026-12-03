<x-guest-layout>

    {{-- Judul Login --}}
    <div class="mb-7 text-center">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900">
            Masuk ke Akun
        </h1>

        <p class="mt-2 text-sm text-gray-500">
            Silakan masukkan email dan password Anda.
        </p>
    </div>

    {{-- Pesan Status --}}
    @if (session('status'))
        <div class="mb-5 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('status') }}
        </div>
    @endif

    {{-- Form Login --}}
    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        {{-- Email --}}
        <div>
            <label for="email" class="mb-2 block text-sm font-medium text-gray-700">
                Email
            </label>

            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                autocomplete="username" placeholder="Masukkan email"
                class="block w-full rounded-md border-gray-300 px-4 py-3 text-sm text-gray-800 shadow-sm focus:border-blue-600 focus:ring-blue-600">

            @error('email')
                <p class="mt-2 text-sm text-red-600">
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="mb-2 block text-sm font-medium text-gray-700">
                Password
            </label>

            <input id="password" type="password" name="password" required autocomplete="current-password"
                placeholder="Masukkan password"
                class="block w-full rounded-md border-gray-300 px-4 py-3 text-sm text-gray-800 shadow-sm focus:border-blue-600 focus:ring-blue-600">

            @error('password')
                <p class="mt-2 text-sm text-red-600">
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Ingat Saya --}}
        <div class="flex items-center">
            <input id="remember" type="checkbox" name="remember" value="1"
                class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-600">

            <label for="remember" class="ml-2 text-sm text-gray-600">
                Ingat Saya
            </label>
        </div>

        {{-- Tombol Masuk --}}
        <button type="submit"
            class="w-full rounded-md bg-[#2563EB] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#080D35] focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2">
            Masuk
        </button>
    </form>

    {{-- Keterangan --}}
    <div class="mt-6 border-t border-gray-200 pt-4 text-center">
        <p class="text-xs text-gray-500">
            Akses khusus Owner, Admin, dan Kasir.
        </p>
    </div>

</x-guest-layout>
