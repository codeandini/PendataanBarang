<x-guest-layout>
    <x-auth-card>
        <x-slot name="logo">
            <a href="/" class="flex items-center gap-2">
                <x-application-logo class="w-12 h-12 fill-current text-indigo-600" />
                <span class="text-xl font-semibold text-gray-700">Pendataan Barang</span>
            </a>
        </x-slot>

        <!-- Validation Errors -->
        <x-auth-validation-errors class="mb-4" :errors="$errors" />

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <!-- Name -->
            <div>
                <x-label for="name" :value="__('Nama Lengkap')" />
                <x-input
                    id="name"
                    class="block mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    type="text"
                    name="name"
                    :value="old('name')"
                    required
                    autofocus
                    placeholder="Masukkan nama lengkap"
                />
            </div>

            <!-- Email Address -->
            <div>
                <x-label for="email" :value="__('Email')" />
                <x-input
                    id="email"
                    class="block mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required
                    placeholder="nama@email.com"
                />
            </div>

            <!-- Password -->
            <div>
                <x-label for="password" :value="__('Password')" />
                <x-input
                    id="password"
                    class="block mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    placeholder="Minimal 8 karakter"
                />
            </div>

            <!-- Confirm Password -->
            <div>
                <x-label for="password_confirmation" :value="__('Konfirmasi Password')" />
                <x-input
                    id="password_confirmation"
                    class="block mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    type="password"
                    name="password_confirmation"
                    required
                    placeholder="Ulangi password"
                />
            </div>

            <div class="flex items-center justify-between mt-6">
                <a
                    class="text-sm text-indigo-600 hover:text-indigo-800 underline"
                    href="{{ route('login') }}"
                >
                    Sudah punya akun?
                </a>

                <x-button class="ml-4 bg-indigo-600 hover:bg-indigo-700 focus:ring-indigo-500 rounded-lg px-6 py-2">
                    Daftar
                </x-button>
            </div>
        </form>

        <!-- Footer kecil -->
        <p class="mt-6 text-center text-xs text-gray-500">
            Dengan mendaftar, kamu menyetujui syarat & ketentuan aplikasi.
        </p>
    </x-auth-card>
</x-guest-layout>