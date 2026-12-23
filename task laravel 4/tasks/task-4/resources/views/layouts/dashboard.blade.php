<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    <!-- Local Tailwind CSS via Vite (Works Offline) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="h-screen overflow-hidden bg-stone-200/70 text-gray-800">

    <div class="flex h-screen overflow-hidden">

        <!-- Sidebar -->
        <aside class="h-screen w-64 bg-gray-900 text-white flex flex-col shrink-0">
            <!-- Brand / Logo (Caramel Accent) -->
            <div class="p-5 border-b border-gray-800 flex items-center justify-center gap-2.5">
                <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                <span class="text-xl font-bold tracking-wide text-amber-400">
                    @yield('brand', 'Dashboard')
                </span>
            </div>

            <!-- Sidebar Navigation -->
            <nav class="flex-1 min-h-0 p-4 space-y-1.5 overflow-y-auto">
                <!-- Home -->
                <a href="{{ url('/') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition {{ request()->is('/') ? 'bg-amber-600 text-white shadow-sm' : 'text-gray-300 hover:bg-gray-800 hover:text-amber-300' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span>Home</span>
                </a>

                <!-- Posts -->
                <a href="{{ route('posts.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition {{ request()->routeIs('posts.*') ? 'bg-amber-600 text-white shadow-sm' : 'text-gray-300 hover:bg-gray-800 hover:text-amber-300' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                    </svg>
                    <span>Posts</span>
                </a>

                <!-- Products -->
                <a href="{{ route('products.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition {{ request()->routeIs('products.*') ? 'bg-amber-600 text-white shadow-sm' : 'text-gray-300 hover:bg-gray-800 hover:text-amber-300' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    <span>Products</span>
                </a>

                <!-- Categories -->
                <a href="{{ route('categories.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition {{ request()->routeIs('categories.*') ? 'bg-amber-600 text-white shadow-sm' : 'text-gray-300 hover:bg-gray-800 hover:text-amber-300' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    <span>Categories</span>
                </a>

                @yield('sidebar-items')
            </nav>

            @hasSection('sidebar-footer')
                <div class="p-4 border-t border-gray-800">
                    @yield('sidebar-footer')
                </div>
            @endif
        </aside>

        <!-- Main Wrapper -->
        <div class="flex-1 flex flex-col min-w-0 min-h-0">
            <!-- Top Header (Dark Navy + Caramel Accents) -->
            <header
                class="shrink-0 bg-gray-900 border-b border-gray-800 border-l border-l-gray-800 px-6 py-4 flex items-center justify-between gap-4">
                <!-- Left Side: Page Title & Top Links -->
                <div class="flex items-center gap-6">
                    <h1 class="text-base font-bold tracking-wide text-amber-400">
                        @yield('header-title', 'Dashboard')
                    </h1>

                    <span class="h-4 w-px bg-gray-700"></span>

                    <nav class="flex items-center gap-4">
                        <a href="{{ url('/') }}"
                            class="text-sm font-medium transition {{ request()->is('/') ? 'text-amber-400 underline underline-offset-4' : 'text-amber-200/80 hover:text-amber-400' }}">
                            Home
                        </a>

                        @yield('header-links')
                    </nav>
                </div>

                <!-- Right Side: Actions / Jetstream-Style User Dropdown -->
                <div class="flex items-center gap-3">
                    @yield('header-actions')


                    <!-- User Dropdown -->
                    <div class="relative" id="user-dropdown-container">
                        <button type="button" onclick="toggleUserMenu()"
                            class="inline-flex items-center gap-2 px-3 py-1.5 text-sm font-medium text-amber-200 bg-gray-800/70 border border-gray-700 rounded-lg hover:text-amber-400 hover:border-amber-500/40 focus:outline-none transition cursor-pointer">

                            <span
                                class="w-6 h-6 rounded-full bg-amber-600/20 border border-amber-500/40 flex items-center justify-center text-xs font-bold text-amber-400">
                                {{ mb_substr(auth()->user()->name, 0, 1) }}
                            </span>

                            <span>{{ auth()->user()->name }}</span>

                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- Dropdown Panel -->
                        <div id="user-dropdown-menu"
                            class="hidden absolute right-0 mt-2 w-48 bg-gray-900 border border-gray-700 rounded-lg shadow-lg py-1.5 z-50">

                            <div
                                class="px-4 py-1.5 text-[11px] font-semibold uppercase tracking-wider text-gray-400 border-b border-gray-800">
                                Manage Account
                            </div>

                            <!-- My Account -->
                            <a href="{{ route('my_account.index') }}"
                                class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-300 hover:bg-gray-800 hover:text-amber-400 transition">

                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>

                                My Account
                            </a>
                            <!-- Settings -->
                            <a href="{{ route('profile.show') }}"
                                class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-300 hover:bg-gray-800 hover:text-amber-400 transition">

                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8a4 4 0 100 8 4 4 0 000-8z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06-1.7 1.7-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.5V21h-2.4v-.09a1.65 1.65 0 00-1-1.5 1.65 1.65 0 00-1.82.33l-.06.06-1.7-1.7.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.5-1H7v-2.4h.09a1.65 1.65 0 001.5-1 1.65 1.65 0 00-.33-1.82l-.06-.06 1.7-1.7.06.06a1.65 1.65 0 001.82.33 1.65 1.65 0 001-1.5V7h2.4v.09a1.65 1.65 0 001 1.5 1.65 1.65 0 001.82-.33l.06-.06 1.7 1.7-.06.06a1.65 1.65 0 00-.33 1.82 1.65 1.65 0 001.5 1H21v2.4h-.09a1.65 1.65 0 00-1.5 1z" />
                                </svg>

                                Setting
                            </a>

                            <div class="border-t border-gray-800 my-1"></div>

                            <!-- Log Out -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="w-full flex items-center gap-2 text-left px-4 py-2 text-sm font-medium text-rose-400 hover:bg-gray-800 hover:text-rose-300 transition cursor-pointer">

                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>

                                    Log Out
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </header>

            <!-- Dynamic Page Content -->
            <main class="flex-1 min-h-0 overflow-y-auto p-6">
                <!-- Burgundy Flash Alert -->
                @session('success')
                    <div class="mb-5 flex items-center gap-3 p-4 bg-rose-950 border border-rose-900 border-l-4 border-l-amber-500 rounded-lg shadow-sm text-sm text-stone-100"
                        role="alert">
                        <svg class="w-5 h-5 text-amber-400 shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 01-18 0z" />
                        </svg>
                        <span class="font-medium tracking-wide">{{ $value }}</span>
                    </div>
                @endsession

                <!-- Top Row: Dark Navy Breadcrumb Bar + Create Button -->
                <div
                    class="mb-6 flex items-center justify-between bg-gray-900 px-5 py-3.5 rounded-lg shadow-sm border border-gray-800">
                    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-sm">
                        <a href="{{ url('/') }}"
                            class="text-amber-400 hover:text-amber-300 transition font-medium">
                            Home
                        </a>

                        @hasSection('page-name')
                            <span class="text-gray-500">/</span>
                            <span class="text-amber-200 font-semibold">@yield('page-name')</span>
                        @endif
                    </nav>

                    <div>
                        @yield('page-actions')
                    </div>
                </div>


                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function toggleUserMenu() {
            document.getElementById('user-dropdown-menu').classList.toggle('hidden');
        }

        document.addEventListener('click', function(e) {
            const container = document.getElementById('user-dropdown-container');
            const menu = document.getElementById('user-dropdown-menu');
            if (container && !container.contains(e.target)) {
                menu.classList.add('hidden');
            }
        });
    </script>

    @stack('scripts')
</body>

</html>
