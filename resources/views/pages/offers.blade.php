<x-front-layout>
    <div class="bg-white min-h-screen">
        {{-- Hero Section --}}
        <section class="relative py-24 bg-[#0b0d17] overflow-hidden">
            <div class="absolute inset-0 opacity-20">
                <div class="absolute inset-0 bg-gradient-to-r from-[#E63946] to-transparent"></div>
                @php
                    $offersBg = \App\Models\SystemSetting::get('offers_hero_bg');
                @endphp
                <img src="{{ $offersBg ? Storage::url($offersBg) : 'https://images.unsplash.com/photo-1517466787929-bc90951d0974?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80' }}" 
                     class="w-full h-full object-cover">
            </div>
            
            <div class="max-w-7xl mx-auto px-8 relative z-10 text-center space-y-6">
                <span class="text-[#E63946] font-black uppercase tracking-[0.3em] text-sm animate-up">Exclusive Rewards</span>
                <h1 class="text-6xl md:text-8xl font-black text-white uppercase tracking-tighter leading-none animate-up">
                    Elite <span class="text-[#E63946]">Offers</span>
                </h1>
                <p class="text-gray-400 max-w-2xl mx-auto text-lg animate-up">
                    Unlock premium savings on authentic training gear and official merchandise. 
                    Act fast — these tactical advantages don't last forever.
                </p>
            </div>
        </section>

        {{-- Main Content --}}
        <div class="max-w-7xl mx-auto px-8 py-20 space-y-32">
            
            {{-- 1. Global Promo Banners --}}
            @if(count($promoBanners) > 0)
            <section class="space-y-12">
                <div class="flex items-center gap-4">
                    <h2 class="text-3xl font-black uppercase tracking-tighter">Global Campaigns</h2>
                    <div class="h-px flex-1 bg-gray-100"></div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    @foreach($promoBanners as $banner)
                    <a href="{{ $banner['link'] ?? '#' }}" class="group relative rounded-[32px] overflow-hidden bg-gray-900 border border-white/10 shadow-2xl transition-transform hover:-translate-y-2 duration-500">
                        <img src="{{ isset($banner['image']) ? Storage::url($banner['image']) : 'https://placehold.co/1200x525/0b0d17/white?text=PROMO' }}" 
                             class="w-full h-auto object-contain group-hover:scale-105 transition-transform duration-700 opacity-80 group-hover:opacity-100">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent flex flex-col justify-end p-8">
                            <span class="text-white font-black uppercase tracking-widest text-xs mb-2 bg-[#E63946] self-start px-3 py-1 rounded-full">Limited Edition</span>
                            <h3 class="text-white text-2xl font-black uppercase tracking-tighter">Season Pass Benefits</h3>
                        </div>
                    </a>
                    @endforeach
                </div>
            </section>
            @endif

            {{-- 2. Category Tactical Offers --}}
            @if(count($categoryOffers) > 0)
            <section class="space-y-12">
                <div class="flex items-center gap-4">
                    <h2 class="text-3xl font-black uppercase tracking-tighter">Segment Discounts</h2>
                    <div class="h-px flex-1 bg-gray-100"></div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($categoryOffers as $offer)
                    <div class="group bg-gray-50 rounded-[40px] p-8 border border-gray-100 hover:border-[#E63946]/30 transition-all hover:bg-white hover:shadow-[0_20px_50px_rgba(230,57,70,0.1)]">
                        <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center shadow-lg mb-6 group-hover:rotate-6 transition-transform">
                            <i class="fa-solid fa-tags text-[#E63946] text-2xl"></i>
                        </div>
                        <span class="text-[#E63946] font-black uppercase text-[10px] tracking-widest mb-2 block">{{ $offer->category ? $offer->category->name : 'Global' }}</span>
                        <h3 class="text-xl font-black uppercase tracking-tight text-black mb-4">{{ $offer->title }}</h3>
                        <p class="text-gray-500 text-sm leading-relaxed mb-8">
                            {{ $offer->description ?? 'Automatically applied to all items in this segment upon checkout. No code required.' }}
                        </p>
                        <a href="{{ $offer->category ? route('collections', ['category' => $offer->category->slug]) : route('collections') }}" 
                           class="inline-flex items-center gap-2 text-black font-black uppercase text-xs tracking-widest group/link">
                            Deploy Offer 
                            <i class="fa-solid fa-arrow-right group-hover/link:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                    @endforeach
                </div>
            </section>
            @endif

            {{-- 3. Promo Codes --}}
            @if(count($coupons) > 0)
            <section class="space-y-12">
                <div class="flex items-center gap-4">
                    <h2 class="text-3xl font-black uppercase tracking-tighter">Manual Redemption Codes</h2>
                    <div class="h-px flex-1 bg-gray-100"></div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    @foreach($coupons as $coupon)
                    <div class="relative bg-[#f8f9fa] border-2 border-dashed border-gray-200 rounded-[32px] p-10 flex flex-col md:flex-row items-center gap-8 group hover:border-[#E63946] transition-colors">
                        <div class="text-center md:text-left flex-1">
                            <h3 class="text-4xl font-black text-black tracking-tighter uppercase mb-2">
                                @if($coupon->type == 'percent')
                                    {{ round($coupon->value) }}% <span class="text-[#E63946]">OFF</span>
                                @else
                                    ₹{{ number_format($coupon->value) }} <span class="text-[#E63946]">OFF</span>
                                @endif
                            </h3>
                            <p class="text-gray-500 text-sm font-medium">Valid on orders above ₹{{ number_format($coupon->min_order_amount) }}</p>
                            @if($coupon->category)
                                <span class="inline-block mt-4 text-[10px] font-black uppercase tracking-widest text-[#E63946] bg-red-50 px-3 py-1 rounded-full">
                                    {{ $coupon->category->name }} ONLY
                                </span>
                            @endif
                        </div>
                        
                        <div class="flex flex-col items-center gap-4">
                            <div class="bg-white border-2 border-black rounded-2xl px-8 py-4 shadow-sm group-hover:shadow-xl transition-shadow">
                                <span class="text-2xl font-black tracking-[0.2em] text-black">{{ $coupon->code }}</span>
                            </div>
                            <button onclick="copyCode('{{ $coupon->code }}')" class="text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-black transition-colors flex items-center gap-2">
                                <i class="fa-solid fa-copy"></i> Copy Activation Link
                            </button>
                        </div>
                        
                        {{-- Visual Cutouts --}}
                        <div class="absolute -left-4 top-1/2 -translate-y-1/2 w-8 h-16 bg-white border-r-2 border-dashed border-gray-200 rounded-full hidden md:block"></div>
                        <div class="absolute -right-4 top-1/2 -translate-y-1/2 w-8 h-16 bg-white border-l-2 border-dashed border-gray-200 rounded-full hidden md:block"></div>
                    </div>
                    @endforeach
                </div>
            </section>
            @endif

        </div>
    </div>

    <script>
        function copyCode(code) {
            navigator.clipboard.writeText(code);
            // Assuming showToast is available in layout
            if (typeof showToast === 'function') {
                showToast('Code Copied', 'Promotion code ' + code + ' ready for deployment.', 'success');
            } else {
                alert('Code copied: ' + code);
            }
        }
    </script>
</x-front-layout>
