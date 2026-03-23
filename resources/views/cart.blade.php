<x-front-layout>
    <div class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="font-poppins text-4xl mb-12">Shopping Cart</h2>
            
            @if(empty($cart))
                <div class="bg-white p-12 rounded-2xl shadow-xl text-center space-y-6">
                    <i class="fa-solid fa-cart-shopping text-6xl text-gray-100"></i>
                    <h3 class="font-poppins text-2xl text-black">Your cart is empty</h3>
                    <p class="text-gray-400">Looks like you haven't added anything to your cart yet.</p>
                    <a href="{{ route('collections') }}" class="inline-block px-12 py-4 bg-black text-white hover:bg-black/90 transition-colors font-poppins text-lg uppercase tracking-widest">Start Shopping</a>
                </div>
            @else
                <div class="flex flex-col lg:flex-row gap-12">
                    <!-- Cart Items -->
                    <div class="flex-1 space-y-4">
                        @foreach($cart as $key => $item)
                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-6">
                            <div class="w-24 h-32 rounded-xl overflow-hidden bg-gray-100 flex-shrink-0">
                                @php
                                    $imgUrl = $item['image'] ?? 'https://placehold.co/400x600';
                                    if ($imgUrl && !str_starts_with($imgUrl, 'http')) {
                                        $imgUrl = asset('storage/' . $imgUrl);
                                    }
                                @endphp
                                <img src="{{ $imgUrl }}" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1 space-y-1">
                                <h4 class="font-inter font-bold text-gray-900">{{ $item['name'] }}</h4>
                                <p class="text-xs text-gray-400 uppercase tracking-widest">{{ $item['variant_name'] }}</p>
                                @if(isset($item['custom_name']) || isset($item['custom_number']))
                                    <div class="mt-1 flex items-center gap-2">
                                        <span class="text-[9px] font-black uppercase bg-[#E63946]/10 text-[#E63946] px-2 py-0.5 rounded border border-[#E63946]/20">
                                            <i class="fa-solid fa-shirt mr-1"></i>
                                            {{ $item['custom_name'] ?? 'NO NAME' }} / {{ $item['custom_number'] ?? '00' }}
                                        </span>
                                    </div>
                                @endif
                                <p class="font-bold text-accent">₹{{ number_format($item['price']) }}</p>
                            </div>
                            <div class="flex items-center border-2 border-gray-100 rounded-xl px-4 py-1">
                                <form action="{{ route('cart.update') }}" method="POST" class="flex items-center">
                                    @csrf
                                    <input type="hidden" name="cart_key" value="{{ $key }}">
                                    <button name="quantity" value="{{ $item['quantity'] - 1 }}" class="text-gray-400 hover:text-black">-</button>
                                    <span class="mx-4 font-bold">{{ $item['quantity'] }}</span>
                                    <button name="quantity" value="{{ $item['quantity'] + 1 }}" class="text-gray-400 hover:text-black">+</button>
                                </form>
                            </div>
                            <div class="text-right min-w-[100px]">
                                <p class="font-bold text-gray-900">₹{{ number_format($item['price'] * $item['quantity']) }}</p>
                                <form action="{{ route('cart.remove') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="cart_key" value="{{ $key }}">
                                    <button type="submit" class="text-xs text-red-500 hover:underline uppercase tracking-widest mt-2">Remove</button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <!-- Order Summary -->
                    <div class="w-full lg:w-96 space-y-6">
                        <div class="bg-white p-8 rounded-2xl shadow-xl border border-gray-100 space-y-6">
                            <h3 class="font-poppins text-xl text-black border-b border-gray-100 pb-4 uppercase tracking-widest font-bold">Summary</h3>
                            
                            <div class="space-y-4 text-sm">
                                <div class="flex justify-between text-gray-600">
                                    <span>Subtotal</span>
                                    <span>₹{{ number_format($subtotal) }}</span>
                                </div>
                                @if($bulk_discount > 0)
                                <div class="flex justify-between text-yellow-600 font-bold italic">
                                    <span>Bulk Discount</span>
                                    <span>-₹{{ number_format($bulk_discount) }}</span>
                                </div>
                                @endif
                                @if(isset($category_offer_discount) && $category_offer_discount > 0)
                                <div class="flex justify-between text-[#E63946] font-bold italic">
                                    <span>Category Offer</span>
                                    <span>-₹{{ number_format($category_offer_discount) }}</span>
                                </div>
                                @endif
                                <div class="flex justify-between text-gray-600">
                                    <span>Estimated Shipping</span>
                                    @if($shipping > 0)
                                        <span>₹{{ number_format($shipping) }}</span>
                                    @else
                                        <span class="text-green-600 font-bold uppercase">Free</span>
                                    @endif
                                </div>
                                <div class="pt-4 border-t border-gray-100 flex justify-between text-xl font-bold text-black font-poppins">
                                    <span>Total</span>
                                    <span>₹{{ number_format($total) }}</span>
                                </div>
                            </div>
                            
                            <a href="{{ route('checkout') }}" class="block w-full py-4 bg-black text-white hover:bg-gray-900 transition-colors rounded-xl font-bold uppercase tracking-widest shadow-xl text-center">
                                Proceed to Checkout →
                            </a>
                        </div>
                    </div>
                    
                    @if($availableCoupons->count() > 0 || $availableOffers->count() > 0)
                    <div class="mt-8 space-y-8">
                        @if($availableOffers->count() > 0)
                        <div>
                            <h4 class="font-poppins text-lg font-bold mb-4 uppercase tracking-widest text-[#E63946] flex items-center gap-2">
                                <i class="fa-solid fa-star"></i> Category Special Offers
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($availableOffers as $offer)
                                    <div class="bg-black text-white p-6 rounded-2xl relative overflow-hidden group border border-white/10">
                                        @if($offer->image_path)
                                            <div class="absolute inset-0 opacity-20 group-hover:opacity-30 transition-opacity">
                                                <img src="{{ asset($offer->image_path) }}" class="w-full h-full object-cover">
                                            </div>
                                        @endif
                                        <div class="relative z-10">
                                            <div class="flex justify-between items-start mb-1">
                                                <span class="text-[#E63946] text-[10px] font-black uppercase tracking-[0.2em] block">{{ $offer->category ? $offer->category->name : 'Limited Time' }}</span>
                                                <span class="bg-[#E63946] text-white text-[8px] font-black uppercase px-2 py-0.5 rounded-full">
                                                    @if($offer->discount_type == 'percent') {{ $offer->discount_value }}% OFF @else ₹{{ number_format($offer->discount_value) }} OFF @endif
                                                </span>
                                            </div>
                                            <h5 class="font-black text-xl uppercase tracking-tighter">{{ $offer->title }}</h5>
                                            <div class="mt-2 flex items-center gap-2">
                                                <span class="text-[9px] font-black uppercase tracking-widest text-gray-400 border border-white/10 px-2 py-1 rounded-lg">
                                                    BUY {{ $offer->min_qty }}+ TO UNLOCK
                                                </span>
                                            </div>
                                            <p class="text-xs text-gray-400 mt-2 line-clamp-2">{{ $offer->description }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        @if($availableCoupons->count() > 0)
                        <div>
                            <h4 class="font-poppins text-lg font-bold mb-4 uppercase tracking-widest text-gray-900 flex items-center gap-2">
                                <i class="fa-solid fa-ticket"></i> Promo Codes
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($availableCoupons as $coupon)
                                    <div class="bg-white border-2 border-dashed border-gray-200 p-6 rounded-2xl relative overflow-hidden group hover:border-black transition-colors">
                                        <div class="flex flex-col items-start gap-3">
                                            <div class="flex items-center gap-2">
                                                <span class="bg-black text-white font-black text-xs uppercase px-4 py-1.5 rounded-lg tracking-wider">{{ $coupon->code }}</span>
                                                <button onclick="copyCode('{{ $coupon->code }}')" class="text-gray-400 hover:text-black transition-colors" title="Copy Code">
                                                    <i class="fa-regular fa-copy"></i>
                                                </button>
                                            </div>
                                            <div>
                                                <p class="text-sm font-black text-gray-900 uppercase">
                                                    @if($coupon->type == 'percent')
                                                        {{ $coupon->value }}% OFF YOUR ORDER
                                                    @else
                                                        FLAT ₹{{ number_format($coupon->value) }} OFF
                                                    @endif
                                                </p>
                                                <p class="text-[10px] text-gray-500 uppercase tracking-widest font-bold mt-1">
                                                    Min. Order: ₹{{ number_format($coupon->min_order_amount) }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>

                    <script>
                        function copyCode(code) {
                            navigator.clipboard.writeText(code);
                            // You could add a small toast here if available
                        }
                    </script>
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-front-layout>
