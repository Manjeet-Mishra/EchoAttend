<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Login Form -->
    <form method="POST" action="{{ route('login') }}"
        class="p-6 sm:p-8 rounded-2xl shadow-2xl border border-gray-200 animated-bg">
        @csrf

        <div class="text-center mb-6">
            <h2 class="text-2xl font-extrabold text-gray-800 drop-shadow-lg">Login to EchoAttend</h2>
            <p class="text-sm text-gray-600">Access your dashboard securely</p>
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="font-semibold text-gray-800" />
            <x-text-input id="email"
                class="block mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:ring-red-500 focus:border-red-500"
                type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" class="font-semibold text-gray-800" />
            <x-text-input id="password"
                class="block mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:ring-red-500 focus:border-red-500"
                type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center text-gray-700">
                <input id="remember_me" type="checkbox"
                    class="rounded border-gray-300 text-red-600 shadow-sm focus:ring-red-500"
                    name="remember">
                <span class="ms-2 text-sm">Remember me</span>
            </label>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-between mt-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:space-x-4">
                @if (Route::has('password.request'))
                    <a class="underline text-sm text-gray-600 hover:text-red-600 transition-colors"
                        href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif

                @if (Route::has('register'))
                    <a class="underline text-sm text-gray-600 hover:text-red-600 transition-colors mt-2 sm:mt-0"
                        href="{{ route('register') }}">
                        {{ __('First Time? Register Now') }}
                    </a>
                @endif
            </div>

            <!-- Back + Login Buttons -->
            <div class="flex items-center space-x-5">
                <a href="{{ url('/') }}"
                    class="px-4 py-2 bg-gray-200 text-gray-800 text-sm rounded-lg shadow-md border border-gray-300 transition-transform duration-300 hover:scale-105 hover:bg-gray-300">
                    ← Back
                </a>

                <x-primary-button
                    class="px-6 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg shadow-lg transition-transform transform hover:scale-105">
                    {{ __('Log in') }}
                </x-primary-button>
            </div>
        </div>
    </form>

    <!-- Custom Styles -->
    <style>
        .animated-bg {
            background: linear-gradient(135deg, #ffffff, #fdfdfd, #f7f7f7);
            background-size: 300% 300%;
            animation: gradientShift 8s ease infinite;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
    </style>
</x-guest-layout>
