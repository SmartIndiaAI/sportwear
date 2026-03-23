<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IM-GOAT Control Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpeg') }}">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0b0d17; color: #e2e8f0; }
        .sidebar-link.active { background-color: #E63946; color: white; }
        .grid-bg {
            background-image: linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(255,255,255,0.02) 1px, transparent 1px);
            background-size: 30px 30px;
        }
    </style>
</head>
<body class="flex min-h-screen grid-bg">

    <!-- Sidebar -->
    <aside class="w-64 bg-black/40 backdrop-blur-xl border-r border-white/10 flex flex-col sticky top-0 h-screen">
        <div class="p-8 border-b border-white/10 flex items-center gap-3">
            <img src="{{ asset('images/logo.jpeg') }}" class="h-10 w-10 object-contain rounded-lg">
            <div>
                <h1 class="font-black text-sm uppercase tracking-widest text-white">IM-GOAT</h1>
                <p class="text-[10px] text-gray-500 uppercase tracking-widest">Admin v2.0</p>
            </div>
        </div>

        <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
            <p class="text-[10px] font-black uppercase tracking-widest text-gray-600 px-4 mb-2">Main</p>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all hover:bg-white/5">
                <i class="fa-solid fa-gauge-high w-5"></i> Dashboard
            </a>
            
            <p class="text-[10px] font-black uppercase tracking-widest text-gray-600 px-4 mt-6 mb-2">Inventory</p>
            <a href="{{ route('admin.products.index') }}" class="sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all hover:bg-white/5">
                <i class="fa-solid fa-box w-5"></i> Products
            </a>
            <a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all hover:bg-white/5">
                <i class="fa-solid fa-layer-group w-5"></i> Categories
            </a>
            <a href="{{ route('admin.orders.index') }}" class="sidebar-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all hover:bg-white/5">
                <i class="fa-solid fa-cart-shopping w-5"></i> Orders
            </a>

            <p class="text-[10px] font-black uppercase tracking-widest text-gray-600 px-4 mt-6 mb-2">Interactions</p>
            <a href="{{ route('admin.contacts') }}" class="sidebar-link {{ request()->routeIs('admin.contacts*') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all hover:bg-white/5">
                <i class="fa-solid fa-envelope w-5"></i> Messages
            </a>
            <a href="{{ route('admin.customizations') }}" class="sidebar-link {{ request()->routeIs('admin.customizations*') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all hover:bg-white/5">
                <i class="fa-solid fa-wand-magic-sparkles w-5"></i> Design Requests
            </a>

            <p class="text-[10px] font-black uppercase tracking-widest text-gray-600 px-4 mt-6 mb-2">Growth</p>
            <a href="{{ route('admin.coupons.index') }}" class="sidebar-link {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all hover:bg-white/5">
                <i class="fa-solid fa-tag w-5"></i> Coupons
            </a>
            
            <p class="text-[10px] font-black uppercase tracking-widest text-gray-600 px-4 mt-6 mb-2">Systems</p>
            <a href="{{ route('admin.delivery-partners.index') }}" class="sidebar-link {{ request()->routeIs('admin.delivery-partners.*') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all hover:bg-white/5">
                <i class="fa-solid fa-truck-fast w-5"></i> Logistics
            </a>
            <a href="{{ route('admin.settings') }}" class="sidebar-link {{ request()->routeIs('admin.settings') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all hover:bg-white/5">
                <i class="fa-solid fa-gears w-5"></i> Website Settings
            </a>
            <a href="{{ route('admin.home_table') }}" class="sidebar-link {{ request()->routeIs('admin.home_table') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all hover:bg-white/5">
                <i class="fa-solid fa-table border border-white/40 p-0.5 rounded-sm w-5"></i> Home Dynamic Table
            </a>
        </nav>

        <div class="p-4 border-t border-white/10 overflow-hidden">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-red-500 hover:bg-red-500/10 transition-all font-bold">
                    <i class="fa-solid fa-right-from-bracket w-5"></i> Sign Out
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col">
        <!-- Topbar -->
        <header class="h-20 bg-black/20 backdrop-blur-xl border-b border-white/5 px-10 flex items-center justify-between sticky top-0 z-50">
            <h2 class="font-black uppercase tracking-widest text-white text-sm">
                @yield('title', 'Control Panel')
            </h2>

            <div class="flex items-center gap-6">
                <div class="flex items-center gap-3 px-4 py-2 bg-white/5 border border-white/10 rounded-full">
                    <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></div>
                    <span class="text-xs font-bold text-gray-400">System Live</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-black text-white leading-none uppercase tracking-widest">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] text-gray-500 uppercase tracking-widest mt-1">Super Admin</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-[#E63946] to-red-400 flex items-center justify-center font-bold text-white shadow-lg">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <div class="p-10">
            @if(session('success'))
                <div class="mb-8 bg-green-500/10 border border-green-500/30 text-green-400 px-6 py-4 rounded-2xl flex items-center gap-3 text-sm animate-bounce">
                    <i class="fa-solid fa-circle-check"></i>
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    @yield('scripts')
</body>
</html>
