<x-front-layout>

    <div class="bg-gray-50 min-h-screen py-12">
        <div class="max-w-7xl mx-auto px-6">

            <div class="mb-10">
                <h2 class="text-4xl font-black uppercase tracking-tighter text-black">
                    @if($query) Search Results @else Search @endif
                </h2>
                @if($query)
                <p class="text-gray-400 mt-1 text-sm">
                    {{ $products instanceof \Illuminate\Pagination\LengthAwarePaginator ? $products->total() : $products->count() }}
                    results for "<span class="font-bold text-black">{{ $query }}</span>"
                </p>
                @endif
            </div>

            {{-- Search Bar --}}
            <form action="{{ route('search') }}" method="GET" class="flex gap-3 mb-12">
                <input type="text" name="q" value="{{ $query }}" autofocus
                       placeholder="Search products..."
                       class="flex-1 border-2 border-black rounded-xl px-5 py-4 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-black">
                <button type="submit" class="bg-black text-white px-8 py-4 rounded-xl font-black uppercase tracking-widest text-sm hover:bg-[#E63946] transition-colors">
                    <i class="fa-solid fa-magnifying-glass mr-2"></i> Search
                </button>
            </form>

            @if($query && ($products instanceof \Illuminate\Pagination\LengthAwarePaginator ? $products->isEmpty() : $products->isEmpty()))
                <div class="text-center py-24 space-y-4">
                    <i class="fa-solid fa-box-open text-6xl text-gray-200"></i>
                    <h3 class="font-black text-xl uppercase">No products found</h3>
                    <p class="text-gray-400">Try searching with different keywords or browse our collections.</p>
                    <a href="{{ route('collections') }}" class="inline-block mt-4 px-8 py-3 bg-black text-white font-black uppercase tracking-widest rounded-xl hover:bg-[#E63946] transition-colors">
                        Browse All Collections
                    </a>
                </div>
            @elseif($query)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach($products as $product)
                    <a href="{{ route('product.show', $product->slug) }}"
                       class="bg-white border border-gray-100 rounded-xl overflow-hidden hover:shadow-2xl hover:-translate-y-1 transition-all group block">
                        <div class="aspect-[4/3] overflow-hidden bg-gray-50">
                            <img src="{{ $product->primaryImage ? $product->primaryImage->image_path : 'https://placehold.co/400x300' }}"
                                 alt="{{ $product->name }}"
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        </div>
                        <div class="p-5 space-y-1">
                            <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400">{{ $product->category->name }}</span>
                            <h4 class="font-bold text-gray-900 text-sm leading-tight">{{ $product->name }}</h4>
                            <p class="text-lg font-black text-black">₹{{ number_format($product->price) }}</p>
                        </div>
                    </a>
                    @endforeach
                </div>
                <div class="mt-12">{{ $products->appends(['q' => $query])->links() }}</div>
            @else
                <div class="text-center py-24 space-y-4">
                    <i class="fa-solid fa-magnifying-glass text-6xl text-gray-200"></i>
                    <h3 class="font-black text-xl uppercase">What are you looking for?</h3>
                    <p class="text-gray-400">Search for jerseys, t-shirts, shorts, or any sport gear.</p>
                </div>
            @endif

        </div>
    </div>

</x-front-layout>
