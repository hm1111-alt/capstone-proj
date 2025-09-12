<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-green-700 to-yellow-500">
        <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-md">
            
            <!-- Logo -->
            <div class="flex justify-center mb-6">
                <img src="{{ asset('images/clsu-logo.png') }}" alt="CLSU Logo" class="h-20 w-20">
            </div>

            <!-- Title -->
            <h1 class="text-2xl font-bold text-center text-green-800" style="font-family: 'Buttershine Serif', serif;">
                CLSU Motorpool System
            </h1>
            <p class="mt-2 text-center text-gray-600" style="font-family: 'Libre Franklin', sans-serif;">
                Please login to continue
            </p>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <!-- Form -->
            <form method="POST" action="{{ route('login') }}" class="mt-6">
                @csrf

                <!-- Email -->
                <div>
                    <x-input-label for="email" :value="__('Email')" class="text-green-700"/>
                    <x-text-input id="email" class="block mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-600 focus:border-green-600" 
                        type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <x-input-label for="password" :value="__('Password')" class="text-green-700"/>
                    <x-text-input id="password" class="block mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-600 focus:border-green-600"
                        type="password" name="password" required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Remember Me -->
                <div class="block mt-4 flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-green-600 shadow-sm focus:ring-green-500" name="remember">
                    <label for="remember_me" class="ms-2 text-sm text-gray-600" style="font-family: 'Libre Franklin', sans-serif;">
                        {{ __('Remember me') }}
                    </label>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-between mt-6">
                    @if (Route::has('password.request'))
                        <a class="underline text-sm text-gray-600 hover:text-green-700" href="{{ route('password.request') }}">
                            {{ __('Forgot password?') }}
                        </a>
                    @endif

                    <button type="submit" 
                        class="px-4 py-2 bg-green-700 text-white rounded-lg shadow hover:bg-green-800 transition"
                        style="font-family: 'Acumin Pro', sans-serif;">
                        {{ __('Login') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
