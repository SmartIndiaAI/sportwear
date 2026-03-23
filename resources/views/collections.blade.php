<x-front-layout>
    <div class="bg-gray-50 py-12 min-h-screen">
        {{-- Main Categories (Homepage Style) --}}
        <section class="py-12 bg-white mb-12 border-b border-gray-100">
            <div class="max-w-7xl mx-auto px-8">
                <div class="flex flex-wrap justify-center gap-8 md:gap-16">
                    @php
                        $mainCategories = \App\Models\Category::whereNull('parent_id')->where('is_active', true)->get();
                    @endphp
                    @foreach($mainCategories as $cat)
                    <a href="{{ route('collections', ['category' => $cat->slug]) }}" class="flex flex-col items-center group">
                        <div class="w-20 h-20 md:w-28 md:h-28 rounded-full overflow-hidden border-2 border-transparent group-hover:border-[#E63946] transition-all duration-500 shadow-xl mb-4 bg-gray-50">
                            <img src="{{ $cat->image_path ? asset($cat->image_path) : 'https://placehold.co/400x400/0b0d17/white?text=' . urlencode($cat->name) }}"
                                 alt="{{ $cat->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        </div>
                        <span class="text-[9px] font-black uppercase tracking-widest text-[#0b0d17] group-hover:text-[#E63946] transition-colors {{ request('category') == $cat->slug ? 'text-[#E63946]' : '' }}">{{ $cat->name }}</span>
                    </a>
                    @endforeach
                </div>
            </div>
        </section>

        <div class="max-w-7xl mx-auto px-6">

            {{-- Header Row --}}
            <div class="flex items-center justify-between mb-12">
                <h2 class="text-4xl font-black uppercase tracking-tighter text-black">All Collections</h2>
                <span class="text-sm text-gray-400 font-bold uppercase tracking-widest">{{ $products->total() }} Articles Found</span>
            </div>

            <div class="flex flex-col lg:flex-row gap-12">
                {{-- Sidebar Filters --}}
                <aside class="w-full lg:w-64 flex-shrink-0 space-y-10">
                    {{-- Categories --}}
                    <div>
                        <h4 class="font-black uppercase text-[10px] tracking-widest mb-4 text-[#E63946]">Department</h4>
                        <div class="space-y-4">
                            @foreach($categories as $mainCat)
                            <div class="space-y-2">
                                <a href="{{ route('collections', ['category' => $mainCat->slug]) }}" 
                                   class="text-sm font-black uppercase tracking-widest hover:text-[#E63946] transition-colors {{ request('category') == $mainCat->slug ? 'text-[#E63946]' : 'text-black' }}">
                                    {{ $mainCat->name }}
                                </a>
                                @if($mainCat->children->count() > 0)
                                <ul class="pl-4 space-y-1 border-l border-gray-100 ml-1">
                                    @foreach($mainCat->children as $sub)
                                    <li>
                                        <a href="{{ route('collections', ['category' => $sub->slug]) }}" 
                                           class="text-xs text-gray-400 hover:text-black transition-colors {{ request('category') == $sub->slug ? 'text-black font-bold' : '' }}">
                                            {{ $sub->name }}
                                        </a>
                                    </li>
                                    @endforeach
                                </ul>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Price Range --}}
                    <div>
                        <h4 class="font-black uppercase text-[10px] tracking-widest mb-4 text-gray-400">Price Range</h4>
                        <form action="{{ route('collections') }}" method="GET" class="space-y-4">
                            @foreach(request()->except(['min_price', 'max_price', 'page']) as $k => $v)
                                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                            @endforeach
                            <div class="grid grid-cols-2 gap-2">
                                <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="w-full bg-white border border-gray-200 rounded-lg px-3 py-2 text-xs focus:border-black focus:ring-0">
                                <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="w-full bg-white border border-gray-200 rounded-lg px-3 py-2 text-xs focus:border-black focus:ring-0">
                            </div>
                            <button type="submit" class="w-full py-2 bg-black text-white text-[10px] font-black uppercase tracking-widest rounded-lg hover:bg-[#E63946] transition-colors">Apply Price</button>
                        </form>
                    </div>

                    {{-- Sizes --}}
                    <div>
                        <h4 class="font-black uppercase text-[10px] tracking-widest mb-4 text-gray-400">Size</h4>
                        <div class="flex flex-wrap gap-2">
                            @foreach($availableSizes as $size)
                            <a href="{{ route('collections', array_merge(request()->query(), ['size' => $size])) }}"
                               class="w-10 h-10 border-2 {{ request('size') == $size ? 'bg-black text-white border-black' : 'border-gray-200 text-gray-600 hover:border-black shadow-sm' }} rounded-xl text-[10px] font-black flex items-center justify-center transition-all uppercase">
                                {{ $size }}
                            </a>
                            @endforeach
                        </div>
                    </div>

                    {{-- Colors --}}
                    @if($availableColors->count() > 0)
                    <div>
                        <h4 class="font-black uppercase text-[10px] tracking-widest mb-4 text-gray-400">Colors</h4>
                        <div class="flex flex-wrap gap-3">
                            @foreach($availableColors as $color)
                            <a href="{{ route('collections', array_merge(request()->query(), ['color' => $color])) }}"
                               title="{{ $color }}"
                               class="group flex flex-col items-center gap-1">
                                <div class="w-8 h-8 rounded-full border-2 {{ request('color') == $color ? 'border-black scale-110 shadow-lg' : 'border-gray-100 group-hover:border-gray-300' }} p-0.5 transition-all">
                                    <div class="w-full h-full rounded-full flex items-center justify-center overflow-hidden" style="background-color: {{ str_starts_with($color, '#') ? $color : 'gray' }}">
                                        @if(!str_starts_with($color, '#'))
                                            <span class="text-[5px] font-black text-white uppercase">{{ substr($color, 0, 2) }}</span>
                                        @endif
                                    </div>
                                </div>
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if(request()->anyFilled(['category', 'size', 'color', 'min_price', 'max_price']))
                    <a href="{{ route('collections') }}" class="block text-center py-3 border-2 border-dashed border-gray-200 text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-black hover:border-black transition-all rounded-xl">
                        <i class="fa-solid fa-rotate-left mr-2"></i> Clear All Filters
                    </a>
                    @endif
                </aside>

                {{-- Product Grid --}}
                <div class="flex-1">
                    @if($products->isEmpty())
                        <div class="text-center py-24 space-y-4">
                            <i class="fa-solid fa-box-open text-5xl text-gray-200"></i>
                            <p class="text-gray-400">No products found. Try a different filter.</p>
                        </div>
                    @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($products as $product)
                        {{-- Product Card --}}
                        <div class="bg-white border border-gray-100 rounded-xl overflow-hidden hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 group relative">
                            {{-- Image Link --}}
                            <a href="{{ route('product.show', $product->slug) }}" class="block">
                                <div class="relative aspect-[4/3] overflow-hidden bg-gray-50">
                                    <img src="{{ $product->primaryImage ? $product->primaryImage->url : 'https://placehold.co/600x400' }}"
                                         alt="{{ $product->name }}"
                                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-colors duration-500"></div>
                                </div>
                            </a>

                    <div class="absolute top-4 left-4 z-10 transition-all scale-90 group-hover:scale-100 opacity-0 group-hover:opacity-100">
                        @php $isInWishlist = auth()->check() && auth()->user()->wishlists()->where('product_id', $product->id)->exists(); @endphp
                        <button onclick="toggleWishlist({{ $product->id }}, this)" 
                                class="w-10 h-10 border-2 {{ $isInWishlist ? 'bg-[#E63946] border-[#E63946] text-white' : 'bg-white/90 border-transparent text-gray-400 hover:text-[#E63946]' }} rounded-full flex items-center justify-center transition-all shadow-lg shadow-black/10">
                            <i class="fa-{{ $isInWishlist ? 'solid' : 'regular' }} fa-heart text-sm"></i>
                        </button>
                    </div>

                            {{-- Quick Add to Cart --}}
                            <form action="{{ route('cart.add') }}" method="POST" class="absolute top-4 right-4 z-10">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                @if($product->variants->count() > 0)
                                    <input type="hidden" name="variant_id" value="{{ $product->variants->first()->id }}">
                                @endif
                                <button type="submit" class="w-10 h-10 bg-white/90 rounded-full flex items-center justify-center text-black hover:bg-black hover:text-white transition-all shadow-lg scale-90 group-hover:scale-100 opacity-0 group-hover:opacity-100" title="Quick Add to Cart">
                                    <i class="fa-solid fa-cart-plus"></i>
                                </button>
                            </form>

                            {{-- Card Details --}}
                            <a href="{{ route('product.show', $product->slug) }}" class="p-6 space-y-1 block">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400">{{ $product->category->name }}</span>
                                <h4 class="font-bold text-gray-900 text-base leading-tight">{{ $product->name }}</h4>
                                <p class="text-lg font-black text-black">₹{{ number_format($product->price) }}</p>
                                <p class="text-[10px] text-indigo-600 font-bold uppercase tracking-widest">Choose options →</p>
                            </a>
                        </div>
                        @endforeach
                    </div>
                    @endif

                    <div class="mt-12">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        // Use global toggleWishlist from front-layout
    </script>
</x-front-layout>
