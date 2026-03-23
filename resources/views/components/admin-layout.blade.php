<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard - IM Goat</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100 font-inter antialiased">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-black text-white p-6 space-y-8 flex-shrink-0">
            <div class="flex items-center space-x-3 mb-8">
                <img src="{{ asset('images/logo.jpeg') }}" class="h-10 w-auto invert brightness-0 invert">
                <span class="font-poppins font-bold uppercase tracking-widest text-sm">Admin Panel</span>
            </div>
            
            <nav class="space-y-4">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-white/10 transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-white/10 text-accent' : '' }}">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.products.index') }}" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-white/10 transition-colors {{ request()->routeIs('admin.products.*') ? 'bg-white/10 text-accent' : '' }}">
                    <i class="fa-solid fa-box"></i>
                    <span>Products</span>
                </a>
                <a href="{{ route('admin.orders.index') }}" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-white/10 transition-colors {{ request()->routeIs('admin.orders.*') ? 'bg-white/10 text-accent' : '' }}">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span>Orders</span>
                </a>
                <a href="#" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-white/10 transition-colors">
                    <i class="fa-solid fa-tags"></i>
                    <span>Offers</span>
                </a>
                <a href="{{ route('home') }}" target="_blank" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-white/10 transition-colors">
                    <i class="fa-solid fa-globe"></i>
                    <span>View Site</span>
                </a>
            </nav>
            
            <div class="pt-8 border-t border-white/10">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-red-500/20 text-red-400 w-full text-left transition-colors">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8 overflow-y-auto">
            <header class="flex justify-between items-center mb-8">
                <h1 class="text-2xl font-poppins font-bold text-gray-900">@yield('title')</h1>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-500">Welcome, {{ auth()->user()->name }}</span>
                    <div class="w-10 h-10 rounded-full bg-accent flex items-center justify-center text-white font-bold">{{ substr(auth()->user()->name, 0, 1) }}</div>
                </div>
            </header>

            {{ $slot }}
        </main>
    </div>
</body>
</html>
