<x-guest-layout>
    <x-auth-card>
        <x-slot name="logo">
            <a href="/">
                <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
            </a>
        </x-slot>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <!-- Validation Errors -->
        <x-auth-validation-errors class="mb-4" :errors="$errors" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div>
                <x-label for="email" value="Email" />
                <x-input id="email"
                         class="block mt-1 w-full"
                         type="email"
                         name="email"
                         value="{{ old('email') }}"
                         required autofocus />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-label for="password" value="Password" />
                <x-input id="password"
                         class="block mt-1 w-full"
                         type="password"
                         name="password"
                         required />
            </div>

            <!-- Remember -->
            <div class="block mt-4">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="remember">
                    <span class="ml-2 text-sm text-gray-600">Remember me</span>
                </label>
            </div>

            <!-- CAPTCHA -->
            <div class="mt-4">
                <x-label for="captcha" value="Security Code" />

                <div class="flex items-center mb-2">
                    <span id="captcha_image">
                        {!! captcha_img('flat') !!}
                    </span>

                    <button type="button"
                            onclick="refreshCaptcha()"
                            class="ml-3 text-sm text-gray-600 underline">
                        Refresh Code
                    </button>
                </div>

                <x-input id="captcha"
                         class="block mt-1 w-full"
                         type="text"
                         name="captcha"
                         placeholder="Masukkan kode di atas"
                         required />
            </div>

            <!-- Action -->
            <div class="flex items-center justify-between mt-4">
                @if (Route::has('password.request'))
                    <a class="underline text-sm text-gray-600"
                       href="{{ route('password.request') }}">
                        Forgot your password?
                    </a>
                @endif

                <x-button>
                    Log in
                </x-button>
            </div>

            <!-- Google -->
            <div class="mt-6">
                <a href="{{ route('google.auth') }}"
                   class="block text-center bg-red-600 text-white py-2 rounded">
                    Login with Google
                </a>
            </div>
        </form>
    </x-auth-card>

    <!-- Script -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function refreshCaptcha() {
            $.get("{{ route('refresh.captcha') }}", function (data) {
                $('#captcha_image').html(data.captcha);
            });
        }
    </script>
</x-guest-layout>
