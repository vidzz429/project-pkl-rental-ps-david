<x-guest-layout>
    <div class="mb-7 text-center">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900">
            Masuk ke Akun
        </h1>

        <p class="mt-2 text-sm text-gray-500">
            Silakan masukkan email dan password Anda.
        </p>
    </div>

    @if (session('status'))
        <div class="mb-4 rounded-lg bg-green-50 p-3 text-sm text-green-700">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email -->
        <div>
            <label for="email" class="mb-2 block text-sm font-medium text-gray-700">
                Email
            </label>

            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                autocomplete="username" placeholder="Masukkan email"
                class="block w-full rounded-lg border-gray-300 px-4 py-3 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">

            @error('email')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="mb-2 block text-sm font-medium text-gray-700">
                Password
            </label>

            <input id="password" type="password" name="password" required autocomplete="current-password"
                placeholder="Masukkan password"
                class="block w-full rounded-lg border-gray-300 px-4 py-3 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">

            @error('password')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Ingat Saya -->
        <div class="flex items-center">
            <input id="remember" type="checkbox" name="remember"
                class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">

            <label for="remember" class="ml-2 text-sm text-gray-600">
                Ingat Saya
            </label>
        </div>

        <!-- Tombol Masuk -->
        <button type="submit"
            class="w-full rounded-lg bg-blue-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
            Masuk
        </button>
    </form>

    <p class="mt-6 text-center text-xs text-gray-500">
        Akses khusus Owner, Admin, dan Kasir.
    </p>
</x-guest-layout>
