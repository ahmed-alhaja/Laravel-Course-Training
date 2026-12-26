<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#0b132b] text-[#f8f5f0] min-h-screen font-sans">
    @if (session('success'))
        <div
            class="mb-6 rounded-xl border border-emerald-500/30 bg-emerald-900/30 px-4 py-3 text-sm text-emerald-300 flex items-center justify-between">
            <span>{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()"
                class="text-emerald-300/70 hover:text-emerald-200 font-bold">
                &times;
            </button>
        </div>
    @endif
    <!-- Navbar -->
    <nav class="bg-[#111c3a] border-b border-[#c68b59]/20 px-6 py-4">
        <div class="max-w-6xl mx-auto flex items-center justify-between">
            <span class="text-xl font-bold text-[#c68b59] tracking-wide">Dashboard</span>
            <div class="flex items-center gap-6 text-sm">
                <a href="{{ route('dashboard') }}"
                    class="text-[#f8f5f0] font-medium hover:text-[#c68b59] transition">Home</a>
                <a href="{{ route('categories.index') }}"
                    class="text-[#f8f5f0]/70 hover:text-[#c68b59] transition">Categories</a>
                <a href="#" class="text-[#f8f5f0]/70 hover:text-[#c68b59] transition">Products</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                        class="px-3.5 py-1.5 rounded-lg border border-[#800020]/60 text-[#e06c75] hover:bg-[#800020]/20 text-sm transition">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    @yield('content')
</body>

</html>
