<x-guest-layout>
    <!-- Breadcrumb -->
    <nav class="mb-6">
        <ol class="flex justify-center items-center gap-2 text-sm font-medium">
            <li>
                <a href="{{ url('/') }}" class="text-indigo-600 hover:text-indigo-700 transition">
                    Home
                </a>
            </li>
            <li class="text-gray-300">/</li>
            <li class="text-gray-500">Login</li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="text-center mb-8">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight mb-1.5">
            Welcome Back
        </h1>
        <p class="text-sm text-gray-500">
            Enter your credentials to access your account
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">
                Email Address
            </label>

            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                autocomplete="username" placeholder="name@example.com"
                class="w-full rounded-xl border border-gray-300 bg-gray-50/50 px-4 py-3 text-gray-800 placeholder-gray-400 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/15 outline-none transition duration-200">

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-sm font-semibold text-gray-700">
                    Password
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                        class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 transition">
                        Forgot password?
                    </a>
                @endif
            </div>

            <input id="password" type="password" name="password" required autocomplete="current-password"
                placeholder="••••••••"
                class="w-full rounded-xl border border-gray-300 bg-gray-50/50 px-4 py-3 text-gray-800 placeholder-gray-400 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/15 outline-none transition duration-200">

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center pt-1">
            <label for="remember_me" class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                <input id="remember_me" type="checkbox" name="remember"
                    class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 transition">
                <span class="text-sm text-gray-600">
                    Remember me for 30 days
                </span>
            </label>
        </div>

        <!-- Login Button -->
        <button type="submit"
            class="w-full bg-indigo-600 hover:bg-indigo-700 active:scale-[0.99] text-white font-semibold py-3.5 rounded-xl shadow-md shadow-indigo-600/20 hover:shadow-lg hover:shadow-indigo-600/30 transition duration-200">
            Sign In
        </button>
    </form>

    <!-- Register -->
    @if (Route::has('register'))
        <div class="mt-7 pt-5 border-t border-gray-100 text-center text-sm text-gray-600">
            Don't have an account?
            <a href="{{ route('register') }}"
                class="font-semibold text-indigo-600 hover:text-indigo-700 ml-1 transition">
                Create Account
            </a>
        </div>
    @endif
</x-guest-layout>
