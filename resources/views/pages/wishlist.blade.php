<x-front-layout>
<div class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-8">
        <div class="mb-10 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-black uppercase tracking-tighter text-black">Your Wishlist</h1>
                <p class="text-gray-400 text-sm mt-2 uppercase tracking-widest font-black">Saved products for future purchase</p>
            </div>
            <a href="{{ route('collections') }}" class="text-[#E63946] font-bold text-sm uppercase tracking-widest flex items-center gap-2 hover:text-red-400 transition-colors">
                <i class="fa-solid fa-arrow-left"></i> Continue Shopping
            </a>
        </div>

        @if($wishlists->isEmpty())
        <div class="bg-white border border-gray-100 rounded-3xl p-16 text-center shadow-xl">
            <div class="w-24 h-24 bg-[#E63946]/10 text-[#E63946] rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fa-regular fa-heart text-4xl"></i>
            </div>
            <h3 class="text-black font-black text-xl uppercase tracking-widest mb-2">Wishlist is Empty</h3>
            <p class="text-gray-400 mb-8 max-w-md mx-auto italic">You haven't saved any items yet. Start exploring our collections to find your perfect gear.</p>
            <a href="{{ route('collections') }}" class="inline-block bg-black text-white px-8 py-4 rounded-xl font-black uppercase tracking-widest text-sm hover:bg-[#E63946] transition-all shadow-xl hover:-translate-y-1">
                Explore Collections
            </a>
        </div>
        @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($wishlists as $wishlist)
                <div class="group relative" id="wishlist-item-{{ $wishlist->product_id }}">
                    <!-- Product Card wrapper -->
                    <div class="aspect-[4/5] bg-white rounded-3xl overflow-hidden relative shadow-sm hover:shadow-2xl transition-all duration-500">
                        <a href="{{ route('product.show', $wishlist->product->slug) }}" class="absolute inset-0 z-10"></a>
                        
                        <!-- Image -->
                        <img src="{{ $wishlist->product->primaryImage ? $wishlist->product->primaryImage->url : 'https://placehold.co/600x800' }}" 
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        
                        <!-- Remove from Wishlist Button -->
                        <button onclick="toggleWishlist({{ $wishlist->product_id }}, this).then(() => removeItem({{ $wishlist->product_id }}))" 
                                class="absolute top-4 right-4 z-20 w-10 h-10 bg-white/90 backdrop-blur-md border border-gray-100 rounded-full flex items-center justify-center text-[#E63946] hover:bg-[#E63946] hover:border-[#E63946] hover:text-white transition-all shadow-xl">
                            <i class="fa-solid fa-heart"></i>
                        </button>
                    </div>

                    <!-- Details -->
                    <div class="mt-4 px-2">
                        <div class="flex justify-between items-start gap-4 mb-1">
                            <a href="{{ route('product.show', $wishlist->product->slug) }}" class="text-black font-black uppercase text-sm tracking-widest hover:text-[#E63946] transition-colors line-clamp-1">
                                {{ $wishlist->product->name }}
                            </a>
                            <span class="text-[#E63946] font-black tracking-widest text-sm">₹{{ number_format($wishlist->product->price) }}</span>
                        </div>
                        <p class="text-[9px] text-gray-400 uppercase tracking-widest font-black">{{ $wishlist->product->category ? $wishlist->product->category->name : 'Uncategorized' }}</p>
                    </div>
                </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

<script>
    function removeItem(productId) {
        const item = document.getElementById(`wishlist-item-${productId}`);
        if (item) {
            item.style.opacity = '0';
            item.style.transform = 'scale(0.9)';
            setTimeout(() => {
                item.remove();
                if (document.querySelectorAll('[id^="wishlist-item-"]').length === 0) {
                    window.location.reload();
                }
            }, 300);
        }
    }
</script>
</x-front-layout>
