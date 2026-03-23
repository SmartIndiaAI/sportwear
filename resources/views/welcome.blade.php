<x-front-layout>

    {{-- ===== HERO ===== --}}
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <style>
        .swiper-button-next, .swiper-button-prev {
            color: white !important;
            transition: all 0.3s ease;
        }
        .swiper-button-next:hover, .swiper-button-prev:hover {
            color: #E63946 !important;
            transform: scale(1.1);
        }
        .swiper-pagination-bullet {
            background: white !important;
            opacity: 0.5;
        }
        .swiper-pagination-bullet-active {
            background: #E63946 !important;
            opacity: 1;
        }
    </style>

    @php
        $slides = json_decode(\App\Models\SystemSetting::get('home_sliders', '[]'), true);
        usort($slides, fn($a, $b) => $a['order'] <=> $b['order']);
    @endphp

    <div class="swiper heroSwiper h-[600px] w-full relative">
        <div class="swiper-wrapper">
            @foreach($slides as $slide)
            <div class="swiper-slide relative flex items-center justify-center text-center overflow-hidden">
                <div class="absolute inset-0 z-0">
                    <img src="{{ Storage::url($slide['image']) }}" class="w-full h-full object-cover" alt="Hero Slide">
                    <div class="absolute inset-0 bg-black/20"></div> {{-- Lighter overlay --}}
                </div>
            </div>
            @endforeach
        </div>
        <!-- Pagination & Navigation -->
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next hidden md:flex"></div>
        <div class="swiper-button-prev hidden md:flex"></div>
    </div>

    {{-- ===== CATEGORIES ===== --}}
    <section class="py-16 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                @php 
                    $homeCats = json_decode(\App\Models\SystemSetting::get('homepage_categories', '[]'), true);
                @endphp
                @foreach($homeCats as $cat)
                <a href="{{ $cat['link'] ?? '#' }}" class="flex flex-col items-center group">
                    <div class="w-32 h-32 md:w-48 md:h-48 rounded-full overflow-hidden border-2 border-transparent group-hover:border-black transition-all duration-500 shadow-xl mb-6">
                        <img src="{{ isset($cat['image']) ? Storage::url($cat['image']) : 'https://placehold.co/400x400/0b0d17/white?text=' . urlencode($cat['label'] ?? 'Category') }}" 
                             alt="{{ $cat['label'] ?? '' }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    </div>
                    <span class="text-sm font-black uppercase tracking-widest text-[#0b0d17] group-hover:text-[#E63946] transition-colors">{{ $cat['label'] ?? '' }}</span>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== FEATURED SECTION ===== --}}
    <section class="py-20 bg-gray-50 overflow-hidden">
        <div class="max-w-7xl mx-auto px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-black uppercase tracking-tighter text-[#0b0d17] mb-6">Featured</h2>
                
                {{-- Tabs --}}
                <div class="flex items-center justify-center gap-8 border-b border-gray-200 inline-flex">
                    <button onclick="switchTab('new-arrivals')" id="tab-new" class="pb-3 text-sm font-black uppercase tracking-widest border-b-2 border-black transition-all">New Arrivals</button>
                    <button onclick="switchTab('best-sellers')" id="tab-best" class="pb-3 text-sm font-black uppercase tracking-widest border-b-2 border-transparent text-gray-400 hover:text-black transition-all">Best Sellers</button>
                </div>
            </div>

            {{-- New Arrivals Grid --}}
            <div id="new-arrivals" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @forelse($newArrivals as $product)
                <div class="bg-white rounded-2xl overflow-hidden hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 group relative">
                    {{-- Quick Actions --}}
                    <div class="absolute top-4 right-4 z-10 flex flex-col gap-2">
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            @if($product->variants->count() > 0)
                                <input type="hidden" name="variant_id" value="{{ $product->variants->first()->id }}">
                            @endif
                            <button type="submit" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-md hover:bg-black hover:text-white transition-all group/btn" title="Quick Add to Cart">
                                <i class="fa-solid fa-cart-shopping group-hover/btn:scale-110 transition-transform"></i>
                            </button>
                        </form>
                        
                        @php $inWishlist = auth()->check() && auth()->user()->wishlists()->where('product_id', $product->id)->exists(); @endphp
                        <button onclick="toggleWishlist({{ $product->id }}, this)" 
                                class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-md hover:bg-black hover:text-white transition-all group/wish {{ $inWishlist ? 'text-red-500' : 'text-gray-400' }}" 
                                title="Add to Wishlist">
                            <i class="{{ $inWishlist ? 'fa-solid' : 'fa-regular' }} fa-heart group-hover/wish:scale-110 transition-transform"></i>
                        </button>
                    </div>

                    <a href="{{ route('product.show', $product->slug) }}" class="block">
                        <div class="aspect-[4/5] overflow-hidden bg-gray-100">
                            <img src="{{ $product->primaryImage ? $product->primaryImage->url : 'https://placehold.co/400x500/f3f4f6/0b0d17?text='.$product->name }}" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                        </div>
                        <div class="p-6">
                            <h3 class="text-sm font-bold text-gray-500 mb-1">{{ $product->name }}</h3>
                            <p class="text-xl font-black text-[#0b0d17]">₹{{ number_format($product->price) }}</p>
                        </div>
                    </a>
                </div>
                @empty
                    <p class="col-span-full text-center text-gray-400">Fresh stock coming soon!</p>
                @endforelse
            </div>

            {{-- Best Sellers Grid --}}
            <div id="best-sellers" class="hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @forelse($bestSellers as $product)
                <div class="bg-white rounded-2xl overflow-hidden hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 group relative">
                    {{-- Quick Add To Cart --}}
                    <form action="{{ route('cart.add') }}" method="POST" class="absolute top-4 right-4 z-10">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        @if($product->variants->count() > 0)
                            <input type="hidden" name="variant_id" value="{{ $product->variants->first()->id }}">
                        @endif
                        <button type="submit" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-md hover:bg-black hover:text-white transition-all group/btn" title="Quick Add to Cart">
                            <i class="fa-solid fa-cart-shopping group-hover/btn:scale-110 transition-transform"></i>
                        </button>
                    </form>

                    <a href="{{ route('product.show', $product->slug) }}" class="block">
                        <div class="aspect-[4/5] overflow-hidden bg-gray-100">
                            <img src="{{ $product->primaryImage ? $product->primaryImage->image_path : 'https://placehold.co/400x500/f3f4f6/0b0d17?text='.$product->name }}" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                        </div>
                        <div class="p-6">
                            <h3 class="text-sm font-bold text-gray-500 mb-1">{{ $product->name }}</h3>
                            <p class="text-xl font-black text-[#0b0d17]">₹{{ number_format($product->price) }}</p>
                        </div>
                    </a>
                </div>
                @empty
                    <p class="col-span-full text-center text-gray-400">Our best deals are waiting for you!</p>
                @endforelse
            </div>

            {{-- See All Products Button --}}
            <div class="mt-16 text-center">
                <a href="{{ route('collections') }}" class="inline-block border-2 border-black px-10 py-3 rounded-full text-sm font-black uppercase tracking-widest hover:bg-black hover:text-white transition-all duration-300">
                    See All Products
                </a>
            </div>
        </div>
    </section>
    
    {{-- ===== DYNAMIC HOME TABLE ===== --}}
    @php
        $tableConfig = json_decode(\App\Models\SystemSetting::get('home_dynamic_table', '{"rows":0,"cols":0,"data":[]}'), true);
    @endphp

    @if($tableConfig['rows'] > 0)
    <section class="py-12 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-8">
            <div class="overflow-x-auto">
                <table class="border-collapse border-4 border-[#E63946] shadow-2xl w-full" style="table-layout:fixed;">
                    <colgroup>
                        @for($c = 0; $c < $tableConfig['cols']; $c++)<col style="width:240px;">@endfor
                    </colgroup>
                    <tbody>
                        @for($r = 0; $r < $tableConfig['rows']; $r++)
                        <tr class="border-b-2 border-[#E63946]/30">
                            @for($c = 0; $c < $tableConfig['cols']; $c++)
                            <td class="border-r-2 border-[#E63946]/30 px-5 py-4 text-center align-middle">
                                <span class="text-sm font-black uppercase tracking-widest text-[#0b0d17] leading-snug break-words">
                                    {{ $tableConfig['data'][$r . '_' . $c] ?? '' }}
                                </span>
                            </td>
                            @endfor
                        </tr>
                        @endfor
                    </tbody>
                </table>
            </div>
        </div>
    </section>
    @endif

    <script>
        function switchTab(tab) {
            const tabs = ['new-arrivals', 'best-sellers'];
            tabs.forEach(t => {
                document.getElementById(t).classList.add('hidden');
                document.getElementById(t).classList.remove('grid');
                
                let btnId = 'tab-' + (t === 'new-arrivals' ? 'new' : 'best');
                document.getElementById(btnId).classList.remove('border-black');
                document.getElementById(btnId).classList.add('text-gray-400', 'border-transparent');
            });
            
            document.getElementById(tab).classList.remove('hidden');
            document.getElementById(tab).classList.add('grid');
            
            let activeBtnId = 'tab-' + (tab === 'new-arrivals' ? 'new' : 'best');
            document.getElementById(activeBtnId).classList.remove('text-gray-400', 'border-transparent');
            document.getElementById(activeBtnId).classList.add('border-black');
        }
    </script>

    {{-- ===== TEAMWEAR BANNER ===== --}}
    <section class="relative h-[400px] flex items-center justify-center text-center text-white overflow-hidden">
        @php $bannerBg = \App\Models\SystemSetting::get('home_footer_banner_bg') ? Storage::url(\App\Models\SystemSetting::get('home_footer_banner_bg')) : 'https://images.unsplash.com/photo-1517466787929-bc90951d0974?auto=format&fit=crop&q=80&w=2000'; @endphp
        <img src="{{ $bannerBg }}"
             class="absolute inset-0 w-full h-full object-cover brightness-50" alt="Cyclists">
        <div class="relative z-10 px-6 max-w-3xl animate-up">
            <h2 class="text-3xl font-bold mb-4">Outfit Your Team with Personalized Jerseys!</h2>
            <p class="text-sm mb-8 leading-relaxed text-gray-200">
                Whether you're a sports team, a company, or a group of friends, IM Goat offers special discounts
                and custom solutions for team orders. Enjoy bulk pricing, unique team designs, and personalized
                jerseys that unite your group like never before.
            </p>
            <a href="https://wa.me/919876543210" target="_blank"
               class="inline-block bg-white text-black px-8 py-3 rounded-full font-bold text-sm shadow-lg hover:bg-gray-200 transition-colors">
                Enquire on WhatsApp
            </a>
        </div>
        </div>
    </section>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const swiper = new Swiper('.heroSwiper', {
                loop: true,
                effect: 'fade',
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                on: {
                    init: function () {
                        setTimeout(() => { triggerAnimations(this.slides[this.activeIndex]); }, 100);
                    },
                    slideChangeTransitionStart: function () {
                        this.slides.forEach(slide => {
                            const elements = slide.querySelectorAll('.animate-up');
                            elements.forEach(el => {
                                el.style.animation = 'none';
                                el.style.opacity = '0';
                            });
                        });
                    },
                    slideChangeTransitionEnd: function () {
                        triggerAnimations(this.slides[this.activeIndex]);
                    }
                }
            });

            function triggerAnimations(slide) {
                const elements = slide.querySelectorAll('.animate-up');
                elements.forEach(el => {
                    el.style.animation = ''; // Restores CSS animation
                });
            }
        });
    </script>

    {{-- PROMO BANNER POPUP (3 seconds delay) --}}
    @php
        $promoBanners = json_decode(\App\Models\SystemSetting::get('promo_banners', '[]'), true);
        usort($promoBanners, fn($a, $b) => $a['order'] <=> $b['order']);
    @endphp

    @if(count($promoBanners) > 0)
    <div id="promoBannerModal" class="fixed inset-0 z-[100] flex items-center justify-center opacity-0 pointer-events-none transition-opacity duration-500">
        <div class="absolute inset-0 bg-black/80 backdrop-blur-md" onclick="closePromoBanner()"></div>
        <div class="relative bg-black rounded-[40px] overflow-hidden shadow-[0_0_100px_rgba(230,57,70,0.3)] transform scale-95 transition-all duration-500 w-[90%] md:w-[700px] h-[500px] border border-white/10" id="promoBannerContent">
            
            <button type="button" onclick="closePromoBanner()" class="absolute top-6 right-6 z-[110] bg-white text-black hover:bg-[#E63946] hover:text-white w-10 h-10 rounded-full flex items-center justify-center transition-all shadow-2xl group/close" title="Dismiss">
                <i class="fa-solid fa-xmark text-lg group-hover/close:rotate-90 transition-transform"></i>
            </button>

            <!-- Popup Swiper -->
            <div class="swiper popupSwiper w-full h-full">
                <div class="swiper-wrapper">
                    @foreach($promoBanners as $banner)
                    <div class="swiper-slide w-full h-full">
                        <a href="{{ $banner['link'] ?? '#' }}" class="block w-full h-full">
                            <img src="{{ isset($banner['image']) ? Storage::url($banner['image']) : 'https://placehold.co/1200x800/0b0d17/white?text=PROMO' }}" 
                                 class="w-full h-full object-cover opacity-90 hover:opacity-100 transition-opacity" alt="Promotional Banner">
                        </a>
                    </div>
                    @endforeach
                </div>
                <!-- Pagination -->
                <div class="swiper-pagination"></div>
            </div>

        </div>
    </div>

    <script>
        function closePromoBanner() {
            const modal = document.getElementById('promoBannerModal');
            const content = document.getElementById('promoBannerContent');
            if(modal) {
                modal.classList.add('opacity-0', 'pointer-events-none');
                content.classList.remove('scale-100');
                content.classList.add('scale-95');
                document.body.style.overflow = '';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            // Initialize Popup Swiper
            new Swiper('.popupSwiper', {
                loop: true,
                autoplay: { delay: 4000, disableOnInteraction: false },
                pagination: { el: '.popupSwiper .swiper-pagination', clickable: true },
            });

            // Show Popup after 3 seconds
            setTimeout(function() {
                const modal = document.getElementById('promoBannerModal');
                const content = document.getElementById('promoBannerContent');
                if(modal) {
                    modal.classList.remove('opacity-0', 'pointer-events-none');
                    content.classList.remove('scale-95');
                    content.classList.add('scale-100');
                    document.body.style.overflow = 'hidden';
                }
            }, 3000);
        });
    </script>
    @endif
</x-front-layout>
