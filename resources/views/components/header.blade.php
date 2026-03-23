<nav class="bg-[#0b0d17] text-white sticky top-0 z-50 shadow-2xl">
    {{-- Main Nav Bar --}}
    <div class="px-8 flex justify-between items-center h-16">
        {{-- LEFT: Nav links --}}
        <div class="hidden md:flex items-center space-x-6 text-sm font-medium">
            <a href="{{ route('home') }}" class="hover:text-gray-400 transition-colors {{ request()->routeIs('home') ? 'text-gray-300 border-b border-[#E63946]' : '' }}">Home</a>
            <a href="{{ route('collections') }}" class="hover:text-gray-400 transition-colors {{ request()->routeIs('collections') ? 'text-gray-300 border-b border-[#E63946]' : '' }}">Collections</a>
            <a href="{{ route('teamwear') }}" class="hover:text-gray-400 transition-colors {{ request()->routeIs('teamwear') ? 'text-gray-300 border-b border-[#E63946]' : '' }}">Teamwear</a>
            <a href="{{ route('customization') }}" class="hover:text-gray-400 transition-colors {{ request()->routeIs('customization') ? 'text-gray-300 border-b border-[#E63946]' : '' }}">Customization</a>
            <a href="{{ route('offers') }}" class="hover:text-gray-400 transition-colors {{ request()->routeIs('offers') ? 'text-gray-300 border-b border-[#E63946]' : '' }}">Offers</a>
            <a href="{{ route('track.order') }}" class="hover:text-gray-400 transition-colors {{ request()->routeIs('track.order') ? 'text-gray-300 border-b border-[#E63946]' : '' }}">Track Order</a>
            <a href="{{ route('contact') }}" class="hover:text-gray-400 transition-colors {{ request()->routeIs('contact') ? 'text-gray-300 border-b border-[#E63946]' : '' }}">Contact</a>
        </div>

        {{-- CENTER: Logo --}}
        <div class="absolute left-1/2 transform -translate-x-1/2">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                @php $logoUrl = \App\Models\SystemSetting::get('site_logo') ? Storage::url(\App\Models\SystemSetting::get('site_logo')) : asset('images/logo.jpeg'); @endphp
                <img src="{{ $logoUrl }}" alt="IM-GOAT Logo" class="h-10 w-10 object-contain rounded-lg">
            </a>
        </div>

        {{-- RIGHT: Icons --}}
        <div class="flex items-center space-x-5 text-base">
            {{-- Search toggle --}}
            <button onclick="toggleSearch()" class="hover:text-gray-400 transition-colors" id="search-btn">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>

            {{-- Wishlist --}}
            @auth
            <a href="{{ route('wishlist.index') }}" class="relative hover:text-[#E63946] transition-colors" title="My Wishlist">
                <i class="fa-solid fa-heart"></i>
                @php $wCount = auth()->user()->wishlists()->count(); @endphp
                @if($wCount > 0)
                    <span class="absolute -top-2.5 -right-2.5 bg-white text-black text-[8px] font-black w-4 h-4 rounded-full flex items-center justify-center leading-none border border-[#0b0d17]">
                        {{ $wCount }}
                    </span>
                @endif
            </a>
            @endauth

            {{-- Cart --}}
            <a href="{{ route('cart') }}" class="relative hover:text-gray-400 transition-colors">
                <i class="fa-solid fa-cart-shopping text-lg"></i>
                @php $cartCount = collect(session('cart', []))->sum('quantity'); @endphp
                @if($cartCount > 0)
                    <span class="absolute -top-2.5 -right-2.5 bg-[#E63946] text-white text-[9px] font-black w-5 h-5 rounded-full flex items-center justify-center leading-none border-2 border-[#0b0d17]">
                        {{ $cartCount > 9 ? '9+' : $cartCount }}
                    </span>
                @endif
            </a>

            {{-- User --}}
            @auth
                <a href="{{ route('dashboard') }}" class="hover:text-gray-400 transition-colors" title="{{ auth()->user()->name }}">
                    <i class="fa-solid fa-user"></i>
                </a>
            @else
                <a href="{{ route('login') }}" class="text-sm font-bold border-2 border-white/20 px-4 py-1.5 rounded-full hover:border-[#E63946] hover:text-[#E63946] transition-all">
                    Login
                </a>
            @endauth

            {{-- WhatsApp quick --}}
            <a href="https://wa.me/{{ \App\Models\SystemSetting::get('whatsapp_number', '919876543210') }}" target="_blank" class="text-green-400 hover:text-green-300 transition-colors hidden md:block">
                <i class="fa-brands fa-whatsapp text-lg"></i>
            </a>
        </div>
    </div>

    {{-- SEARCH BAR (hidden by default) --}}
    <div id="search-bar" class="hidden bg-[#0d1020] border-t border-white/10 px-8 py-4">
        <form action="{{ route('search') }}" method="GET" class="flex gap-3 max-w-2xl mx-auto">
            <input type="text" name="q" value="{{ request('q') }}" autofocus
                   placeholder="Search jerseys, t-shirts, shorts..."
                   class="flex-1 bg-white/10 border-2 border-white/20 rounded-xl px-5 py-3 text-sm text-white placeholder-gray-400 focus:outline-none focus:border-[#E63946] focus:ring-0">
            <button type="submit" class="bg-[#E63946] text-white px-6 py-3 rounded-xl font-black text-sm hover:bg-red-600 transition-colors">
                Search
            </button>
            <button type="button" onclick="toggleSearch()" class="text-gray-400 hover:text-white px-3">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </form>
    </div>
</nav>

<script>
    function toggleSearch() {
        const bar = document.getElementById('search-bar');
        bar.classList.toggle('hidden');
        if (!bar.classList.contains('hidden')) {
            bar.querySelector('input').focus();
        }
    }
    // Auto-open search if there's a query
    @if(request('q')) document.addEventListener('DOMContentLoaded', () => { document.getElementById('search-bar').classList.remove('hidden'); }); @endif
</script>
