<x-front-layout>

    {{-- ===== TOAST NOTIFICATION SYSTEM ===== --}}
    <div id="toast" class="fixed top-6 right-6 z-[999] translate-x-full opacity-0 transition-all duration-500 ease-in-out">
        <div id="toast-inner" class="flex items-center gap-4 bg-white border-l-4 shadow-2xl rounded-lg px-6 py-4 min-w-[320px]" style="border-color:#E63946">
            <i id="toast-icon" class="fa-solid fa-circle-xmark text-2xl" style="color:#E63946"></i>
            <div>
                <p id="toast-title" class="font-black text-[10px] text-black uppercase tracking-widest"></p>
                <p id="toast-msg" class="text-[11px] text-gray-500 mt-1 font-medium"></p>
            </div>
            <button onclick="closeToast()" class="ml-auto text-gray-300 hover:text-black transition-colors">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    </div>

    <script>
        function showToast(title, msg, type='error') {
            const t = document.getElementById('toast');
            const ti = document.getElementById('toast-inner');
            const icon = document.getElementById('toast-icon');
            document.getElementById('toast-title').textContent = title;
            document.getElementById('toast-msg').textContent = msg;
            if (type === 'success') {
                ti.style.borderColor = '#22c55e'; icon.className = 'fa-solid fa-circle-check text-2xl'; icon.style.color = '#22c55e';
            } else {
                ti.style.borderColor = '#E63946'; icon.className = 'fa-solid fa-circle-xmark text-2xl'; icon.style.color = '#E63946';
            }
            t.classList.remove('translate-x-full', 'opacity-0');
            setTimeout(closeToast, 5000);
        }
        function closeToast() {
            document.getElementById('toast').classList.add('translate-x-full', 'opacity-0');
        }
    </script>

    <div class="bg-gray-50 min-h-screen py-8 md:py-16">
        <div class="max-w-7xl mx-auto px-4 md:px-6">

            {{-- Header & Breadcrumb --}}
            <div class="mb-12">
                <nav class="flex items-center gap-2 text-[10px] text-gray-400 font-black uppercase tracking-widest mb-4">
                    <a href="{{ route('cart') }}" class="hover:text-black transition-colors">Cart</a>
                    <i class="fa-solid fa-chevron-right text-[8px]"></i>
                    <span class="text-black">Checkout</span>
                </nav>
                <h2 class="text-5xl font-black uppercase tracking-tighter text-black">Final Step</h2>
            </div>

            <form id="checkoutForm" class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start" novalidate>
                @csrf

                {{-- LEFT COLUMN: INPUTS --}}
                <div class="lg:col-span-7 space-y-8">
                    
                    {{-- 1. SHIPPING INFO CARD --}}
                    <div class="bg-white rounded-3xl border border-gray-100 p-8 shadow-sm space-y-8 relative overflow-hidden group">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gray-50 rounded-bl-full -mr-16 -mt-16 group-hover:bg-gray-100 transition-colors"></div>
                        
                        <div class="flex items-center gap-4 border-b border-gray-50 pb-6 relative z-10">
                            <div class="w-12 h-12 bg-black text-white rounded-2xl flex items-center justify-center text-xl shadow-lg shadow-black/10">
                                <i class="fa-solid fa-truck-fast"></i>
                            </div>
                            <div>
                                <h3 class="font-black text-lg uppercase tracking-tight text-black">Shipping Method</h3>
                                <p class="text-[10px] text-gray-400 font-black uppercase tracking-widest">Where should we send your gear?</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 relative z-10">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 pl-1">Full Name</label>
                                <input id="f_name" type="text" name="name" required placeholder="Rajesh Kumar"
                                       class="w-full bg-gray-50 border-2 border-transparent rounded-2xl px-5 py-3 text-sm font-bold focus:bg-white focus:border-black transition-all outline-none">
                            </div>

                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 pl-1">Email Address</label>
                                <input id="f_email" type="email" name="email" required placeholder="you@domain.com"
                                       class="w-full bg-gray-50 border-2 border-transparent rounded-2xl px-5 py-3 text-sm font-bold focus:bg-white focus:border-black transition-all outline-none">
                            </div>

                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 pl-1">Mobile Number</label>
                                <input id="f_phone" type="tel" name="phone" required placeholder="+91 00000 00000" maxlength="13"
                                       class="w-full bg-gray-50 border-2 border-transparent rounded-2xl px-5 py-3 text-sm font-bold focus:bg-white focus:border-black transition-all outline-none">
                            </div>

                            <div class="space-y-2 md:col-span-2">
                                <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 pl-1">Complete Address</label>
                                <textarea id="f_address" name="address" required rows="3" placeholder="Apartment, Street, Landmark..."
                                          class="w-full bg-gray-50 border-2 border-transparent rounded-2xl px-5 py-3 text-sm font-bold focus:bg-white focus:border-black transition-all outline-none resize-none"></textarea>
                            </div>

                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 pl-1">City</label>
                                <input id="f_city" type="text" name="city" required placeholder="City"
                                       class="w-full bg-gray-50 border-2 border-transparent rounded-2xl px-5 py-3 text-sm font-bold focus:bg-white focus:border-black transition-all outline-none">
                            </div>

                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 pl-1">State</label>
                                <input id="f_state" type="text" name="state" required placeholder="State"
                                       class="w-full bg-gray-50 border-2 border-transparent rounded-2xl px-5 py-3 text-sm font-bold focus:bg-white focus:border-black transition-all outline-none">
                            </div>

                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 pl-1">PIN Code</label>
                                <input id="f_pincode" type="text" name="pincode" required placeholder="000 000" maxlength="6"
                                       class="w-full bg-gray-50 border-2 border-transparent rounded-2xl px-5 py-3 text-sm font-bold focus:bg-white focus:border-black transition-all outline-none">
                            </div>
                        </div>
                    </div>

                    {{-- 2. JERSEY PERSONALIZATION CARD (only if cart has customizable items) --}}
                    @php $customizableItems = collect($cart)->filter(fn($item) => !empty($item['has_customization'])); @endphp
                    @if($customizableItems->count() > 0)
                    <div class="bg-black rounded-3xl p-8 shadow-2xl space-y-8 relative overflow-hidden">
                        {{-- Design Backdrop --}}
                        <div class="absolute top-0 right-0 w-[400px] h-[400px] bg-[#E63946] opacity-10 blur-[100px] -mr-48 -mt-48"></div>
                        
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 border-b border-white/10 pb-6 relative z-10">
                            <div>
                                <h3 class="font-black text-lg uppercase tracking-tight text-[#E63946]">Jersey Personalization</h3>
                                <p class="text-[10px] text-gray-500 font-black uppercase tracking-widest mt-1">Add custom names and numbers to your gear?</p>
                            </div>
                            
                            <div class="flex bg-white/5 p-1.5 rounded-2xl border border-white/10">
                                <label class="flex-1 cursor-pointer">
                                    <input type="radio" name="opt_personalization" value="1" class="hidden peer" onchange="togglePersonalizationInputs(true)">
                                    <div class="px-6 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest text-gray-500 peer-checked:bg-[#E63946] peer-checked:text-white transition-all text-center">Yes, Custom</div>
                                </label>
                                <label class="flex-1 cursor-pointer">
                                    <input type="radio" name="opt_personalization" value="0" checked class="hidden peer" onchange="togglePersonalizationInputs(false)">
                                    <div class="px-6 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest text-gray-500 peer-checked:bg-white/10 peer-checked:text-white transition-all text-center">No, Plain</div>
                                </label>
                            </div>
                        </div>

                        <div id="personalizationInputs" class="hidden grid grid-cols-1 md:grid-cols-2 gap-4 animate-in fade-in slide-in-from-top-4 duration-500 relative z-10">
                            @foreach($cart as $index => $item)
                            @if(!empty($item['has_customization']))
                            <div class="bg-white/5 border border-white/5 rounded-2xl p-6 hover:bg-white/[0.08] transition-colors group/item">
                                <div class="flex items-center justify-between mb-4 pb-2 border-b border-white/10">
                                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-[0.2em] flex items-center gap-2">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#E63946]"></span> {{ $item['name'] }}
                                    </p>
                                    <span class="text-[8px] font-bold text-[#E63946] uppercase bg-[#E63946]/10 px-2 py-0.5 rounded-full">Qty: {{ $item['quantity'] }}</span>
                                </div>
                                <div class="grid grid-cols-1 gap-4">
                                    <div class="space-y-1">
                                        <label class="text-[8px] font-black text-gray-500 uppercase pl-1">Name(s)</label>
                                        <input type="text" name="personalization[{{ $index }}][name]" placeholder="e.g. RONALDO{{ $item['quantity'] > 1 ? ', MESSI...' : '' }}" 
                                            class="w-full bg-black/40 border border-white/10 rounded-xl px-4 py-3 text-xs font-black uppercase focus:border-[#E63946] transition-all outline-none text-white placeholder-gray-800">
                                    </div>
                                    <div class="space-y-1">
                                        <label class="text-[8px] font-black text-gray-500 uppercase pl-1">Number(s)</label>
                                        <input type="text" name="personalization[{{ $index }}][number]" placeholder="e.g. 7{{ $item['quantity'] > 1 ? ', 10...' : '' }}"
                                            class="w-full bg-black/40 border border-white/10 rounded-xl px-4 py-3 text-xs font-black uppercase focus:border-[#E63946] transition-all outline-none text-white placeholder-gray-800">
                                    </div>
                                    <input type="hidden" name="personalization[{{ $index }}][cart_key]" value="{{ $index }}">
                                </div>
                                @if($item['quantity'] > 1)
                                <p class="text-[7px] text-gray-600 font-bold uppercase mt-3 italic">* Separate with commas for multiple items</p>
                                @endif
                            </div>
                            @endif
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- 3. PROMO & OFFERS (LEFT BOTTOM) --}}
                    @if($availableOffers->count() > 0 || $availableCoupons->count() > 0)
                    <div class="space-y-6">
                        @if($availableOffers->count() > 0)
                        <div class="space-y-4">
                            <h4 class="text-[10px] font-black uppercase tracking-widest text-black flex items-center gap-2 px-2">
                                <i class="fa-solid fa-fire text-[#E63946]"></i> Active Discounts
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($availableOffers as $offer)
                                <a href="{{ $offer->category ? route('collections', ['category' => $offer->category->id]) : route('collections') }}" 
                                   class="bg-white border border-gray-100 p-6 rounded-3xl flex items-start justify-between group hover:shadow-xl hover:border-[#E63946] transition-all">
                                    <div class="space-y-2">
                                        <div class="flex items-center gap-2">
                                            <span class="text-[8px] font-black uppercase tracking-[0.2em] text-[#E63946]">{{ $offer->category ? $offer->category->name : 'Global' }}</span>
                                            <span class="text-[8px] font-black bg-[#E63946] text-white px-2 py-0.5 rounded-full">{{ $offer->discount_percent }}% OFF</span>
                                        </div>
                                        <h5 class="text-xs font-black uppercase leading-tight">{{ $offer->title }}</h5>
                                        <p class="text-[9px] font-bold text-gray-400 uppercase">Buy {{ $offer->min_quantity }}+ to unlock</p>
                                    </div>
                                    <i class="fa-solid fa-arrow-right text-gray-200 group-hover:text-[#E63946] transition-colors mt-1"></i>
                                </a>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        @if($availableCoupons->count() > 0)
                        <div class="space-y-4">
                            <h4 class="text-[10px] font-black uppercase tracking-widest text-black flex items-center gap-2 px-2">
                                <i class="fa-solid fa-ticket"></i> Your Coupons
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($availableCoupons as $coupon)
                                <div class="bg-white border-2 border-dashed border-gray-200 p-6 rounded-3xl hover:border-black transition-all group">
                                    <div class="flex items-center justify-between mb-4">
                                        <div class="flex items-center gap-2">
                                            <span class="bg-black text-white px-3 py-1.5 rounded-xl text-[10px] font-black tracking-widest uppercase">{{ $coupon->code }}</span>
                                            <button type="button" onclick="navigator.clipboard.writeText('{{ $coupon->code }}'); showToast('Copied', 'Code copied', 'success')" 
                                                    class="text-gray-300 hover:text-black transition-colors"><i class="fa-regular fa-copy"></i></button>
                                        </div>
                                        <button type="button" onclick="document.getElementById('couponCode').value='{{ $coupon->code }}'; applyCoupon();"
                                                class="bg-[#E63946] text-white px-4 py-1.5 rounded-xl text-[9px] font-black uppercase shadow-lg shadow-red-500/20 hover:scale-105 transition-transform">Apply</button>
                                    </div>
                                    <p class="text-[11px] font-black uppercase leading-tight">@if($coupon->type == 'percent') {{ $coupon->value }}% @else ₹{{ number_format($coupon->value) }} @endif Off on Min. ₹{{ number_format($coupon->min_spend) }}</p>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                    @endif
                </div>

                {{-- RIGHT COLUMN: STICKY SUMMARY --}}
                <div class="lg:col-span-12 xl:col-span-5 lg:sticky lg:top-8 space-y-8">
                    
                    <div class="bg-white rounded-[2rem] border border-gray-100 shadow-xl overflow-hidden">
                        {{-- SUMMARY HEADER --}}
                        <div class="bg-black p-8 text-white relative">
                            <div class="absolute top-0 right-0 w-32 h-32 bg-[#E63946] opacity-20 blur-[60px] -mr-16 -mt-16"></div>
                            <h3 class="font-black text-xl uppercase tracking-tighter relative z-10">Order Summary</h3>
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-1 relative z-10">{{ count($cart) }} Items for secure checkout</p>
                        </div>

                        <div class="p-8 space-y-8">
                            {{-- Item List --}}
                            <div class="space-y-4 max-h-48 overflow-y-auto pr-2 custom-scrollbar">
                                @foreach($cart as $item)
                                <div class="flex items-center gap-4">
                                    <div class="w-14 h-14 bg-gray-50 rounded-2xl border border-gray-100 flex-shrink-0 overflow-hidden">
                                        <img src="{{ $item['image'] ?? 'https://placehold.co/100x100' }}" class="w-full h-full object-cover">
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="text-[11px] font-black uppercase tracking-tight leading-none mb-1">{{ $item['name'] }}</h4>
                                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Qty: {{ $item['quantity'] }}</p>
                                    </div>
                                    <p class="font-black text-sm text-black">₹{{ number_format($item['price'] * $item['quantity']) }}</p>
                                </div>
                                @endforeach
                            </div>

                            {{-- Payment & Delivery Options --}}
                            <div class="space-y-6 pt-8 border-t border-gray-50">
                                {{-- Delivery --}}
                                <div class="space-y-4">
                                    <h4 class="text-[10px] font-black uppercase tracking-widest text-gray-400 pl-1">Delivery Partner</h4>
                                    <div class="grid grid-cols-1 gap-3">
                                        @foreach($deliveryPartners as $index => $partner)
                                        <label class="delivery-option flex items-center gap-4 p-4 border-2 {{ $index === 0 ? 'border-black bg-gray-50' : 'border-gray-100' }} rounded-2xl cursor-pointer transition-all hover:bg-gray-50" id="label-dp-{{ $partner->id }}">
                                            <input type="radio" name="delivery_partner_id" value="{{ $partner->id }}" {{ $index === 0 ? 'checked' : '' }} class="hidden" onchange="toggleDelivery({{ $partner->id }}, {{ $partner->base_price }})">
                                            <div class="w-5 h-5 border-2 {{ $index === 0 ? 'border-black' : 'border-gray-200' }} rounded-full flex items-center justify-center" id="circle-dp-{{ $partner->id }}">
                                                <div class="w-2.5 h-2.5 bg-black rounded-full {{ $index === 0 ? '' : 'opacity-0' }}" id="dot-dp-{{ $partner->id }}"></div>
                                            </div>
                                            <div class="flex-1">
                                                <p class="text-[11px] font-black uppercase leading-none mb-1">{{ $partner->name }}</p>
                                                <p class="text-[9px] text-gray-400 font-bold tracking-widest uppercase">{{ $partner->estimated_days ?? '7-10 Days' }}</p>
                                            </div>
                                            <span class="font-black text-xs text-black">₹{{ number_format($partner->base_price) }}</span>
                                        </label>
                                        @endforeach
                                    </div>
                                </div>

                                {{-- Payment --}}
                                <div class="space-y-4">
                                    <h4 class="text-[10px] font-black uppercase tracking-widest text-gray-400 pl-1">Payment Method</h4>
                                    <div class="grid grid-cols-1 gap-3">
                                        <label class="payment-option flex items-center gap-4 p-4 border-2 border-black bg-gray-50 rounded-2xl cursor-pointer transition-all" id="label-rzp">
                                            <input type="radio" name="payment_method" value="razorpay" checked class="hidden" onchange="togglePayment('razorpay')">
                                            <div class="w-5 h-5 border-2 border-black rounded-full flex items-center justify-center">
                                                <div class="w-2.5 h-2.5 bg-black rounded-full" id="dot-rzp"></div>
                                            </div>
                                            <div class="flex-1">
                                                <p class="text-[11px] font-black uppercase leading-none mb-1">Pay Online</p>
                                                <p class="text-[9px] text-gray-400 font-bold uppercase tracking-widest">Card, UPI, Netbanking</p>
                                            </div>
                                            <i class="fa-solid fa-credit-card text-gray-300"></i>
                                        </label>

                                        @if(\App\Models\SystemSetting::get('cod_enabled', '1') == '1')
                                        <label class="payment-option flex items-center gap-4 p-4 border-2 border-gray-100 rounded-2xl cursor-pointer transition-all" id="label-cod">
                                            <input type="radio" name="payment_method" value="cod" class="hidden" onchange="togglePayment('cod')">
                                            <div class="w-5 h-5 border-2 border-gray-200 rounded-full flex items-center justify-center">
                                                <div class="w-2.5 h-2.5 bg-black rounded-full opacity-0" id="dot-cod"></div>
                                            </div>
                                            <div class="flex-1">
                                                <p class="text-[11px] font-black uppercase leading-none mb-1">Cash on Delivery</p>
                                                <p class="text-[9px] text-gray-400 font-bold uppercase tracking-widest">Pay when received</p>
                                            </div>
                                            <i class="fa-solid fa-truck-fast text-gray-300"></i>
                                        </label>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- Financial Breakdown --}}
                            <div class="space-y-3 pt-8 border-t border-gray-50">
                                {{-- Apply Coupon Box --}}
                                <div class="flex gap-2 mb-6">
                                    <input type="text" id="couponCode" placeholder="PROMO CODE" 
                                           onkeydown="if(event.key === 'Enter') { event.preventDefault(); applyCoupon(); }"
                                           class="flex-1 bg-gray-50 border-2 border-transparent rounded-xl px-4 py-3 text-xs font-black uppercase focus:bg-white focus:border-black transition-all outline-none">
                                    <button type="button" onclick="applyCoupon()" 
                                            class="bg-black text-white px-6 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-[#E63946] transition-all">Apply</button>
                                </div>

                                <div class="flex justify-between text-[11px] font-bold text-gray-400 uppercase tracking-widest">
                                    <span>Subtotal</span><span>₹{{ number_format($subtotal) }}</span>
                                </div>
                                @if($bulk_discount > 0)
                                <div class="flex justify-between text-[11px] font-black text-yellow-600 uppercase tracking-widest">
                                    <span>Bulk Discount</span><span>−₹{{ number_format($bulk_discount) }}</span>
                                </div>
                                @endif
                                @if(isset($category_offer_discount) && $category_offer_discount > 0)
                                <div class="flex justify-between text-[11px] font-black text-[#E63946] uppercase tracking-widest">
                                    <span>Category Offer</span><span>−₹{{ number_format($category_offer_discount) }}</span>
                                </div>
                                @endif
                                @if($coupon_discount > 0)
                                <div class="flex justify-between text-[11px] font-black text-green-600 uppercase tracking-widest">
                                    <div class="flex items-center gap-2">
                                        <span>Coupon ({{ session('applied_coupon') }})</span>
                                        <button onclick="removeCoupon()" class="text-xs text-red-500 hover:scale-110 transition-transform"><i class="fa-solid fa-circle-xmark"></i></button>
                                    </div>
                                    <span>−₹{{ number_format($coupon_discount) }}</span>
                                </div>
                                @endif
                                <div class="flex justify-between text-[11px] font-bold text-gray-400 uppercase tracking-widest">
                                    <?php $tax_rate = \App\Models\SystemSetting::get('tax_rate', 12); ?>
                                    <span>GST ({{ $tax_rate }}%)</span><span>₹{{ number_format($tax) }}</span>
                                </div>
                                <div class="flex justify-between text-[11px] font-bold text-gray-400 uppercase tracking-widest pb-4">
                                    <span>Shipping</span><span id="display-shipping-fee">₹{{ number_format($shipping) }}</span>
                                </div>
                                <div class="pt-6 border-t border-black flex justify-between items-baseline">
                                    <span class="text-xs font-black uppercase tracking-[0.2em] text-gray-400">Total Amount</span>
                                    <span class="text-4xl font-black text-black tracking-tighter" id="display-total">₹{{ number_format($total) }}</span>
                                </div>
                            </div>

                            {{-- Final Action --}}
                            <div class="space-y-4 pt-4">
                                <button type="button" id="payButton"
                                        class="w-full py-5 bg-[#E63946] text-white hover:bg-black transition-all rounded-[1.5rem] font-black uppercase tracking-widest shadow-2xl shadow-red-500/20 flex items-center justify-center gap-3 text-sm">
                                    <i class="fa-solid fa-lock" id="payIcon"></i>
                                    <span id="payText">Pay Securely Now</span>
                                </button>
                                <p class="text-[9px] text-center text-gray-400 font-bold uppercase tracking-widest flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-shield-halved text-black"></i> Secure Order via Razorpay / Direct Encrypted Tunnel
                                </p>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('cart') }}" class="block text-center text-xs font-black uppercase text-gray-400 hover:text-black tracking-widest transition-colors mb-20 md:mb-0">
                        ← Back to Cart
                    </a>
                </div>
            </form>
        </div>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #000; border-radius: 10px; }
    </style>

    <script>
        let currentTotal = {{ $total }};
        let currentShipping = {{ $shipping }};

        function togglePayment(method) {
            const labels = {
                'razorpay': { l: 'label-rzp', d: 'dot-rzp' },
                @if(\App\Models\SystemSetting::get('cod_enabled', '1') == '1')
                'cod':      { l: 'label-cod', d: 'dot-cod' }
                @endif
            };

            Object.keys(labels).forEach(m => {
                const el = document.getElementById(labels[m].l);
                if(el){
                    el.classList.remove('border-black', 'bg-gray-50');
                    el.classList.add('border-gray-100');
                    document.getElementById(labels[m].d).classList.add('opacity-0');
                }
            });

            document.getElementById(labels[method].l).classList.remove('border-gray-100');
            document.getElementById(labels[method].l).classList.add('border-black', 'bg-gray-50');
            document.getElementById(labels[method].d).classList.remove('opacity-0');

            const payText = document.getElementById('payText');
            const payIcon = document.getElementById('payIcon');
            const payBtn = document.getElementById('payButton');
            
            if (method === 'cod') {
                payText.textContent = 'Confirm COD Order';
                payIcon.className = 'fa-solid fa-check-double';
                payBtn.className = payBtn.className.replace('bg-[#E63946]', 'bg-black');
            } else {
                payText.textContent = 'Pay Securely Now';
                payIcon.className = 'fa-solid fa-lock';
                payBtn.className = payBtn.className.replace('bg-black', 'bg-[#E63946]');
            }
        }

        function toggleDelivery(partnerId, originalPrice) {
            const allOptions = document.querySelectorAll('.delivery-option');
            allOptions.forEach(opt => {
                const idExt = opt.id.replace('label-dp-', '');
                opt.classList.remove('border-black', 'bg-gray-50');
                opt.classList.add('border-gray-100');
                document.getElementById('circle-dp-' + idExt).classList.remove('border-black');
                document.getElementById('circle-dp-' + idExt).classList.add('border-gray-200');
                document.getElementById('dot-dp-' + idExt).classList.add('opacity-0');
            });

            document.getElementById('label-dp-' + partnerId).classList.remove('border-gray-100');
            document.getElementById('label-dp-' + partnerId).classList.add('border-black', 'bg-gray-50');
            document.getElementById('circle-dp-' + partnerId).classList.remove('border-gray-200');
            document.getElementById('circle-dp-' + partnerId).classList.add('border-black');
            document.getElementById('dot-dp-' + partnerId).classList.remove('opacity-0');

            const newTotal = (currentTotal - currentShipping) + originalPrice;
            document.getElementById('display-shipping-fee').textContent = originalPrice > 0 ? '₹' + originalPrice.toLocaleString() : 'FREE';
            document.getElementById('display-total').textContent = '₹' + newTotal.toLocaleString();
        }

        function togglePersonalizationInputs(show) {
            const container = document.getElementById('personalizationInputs');
            if (show) { container.classList.remove('hidden'); } 
            else { container.classList.add('hidden'); }
        }

        // Coupon Actions
        async function applyCoupon() {
            const code = document.getElementById('couponCode').value.trim();
            if(!code) return showToast('Error', 'Enter a promo code.');
            try {
                const res = await fetch("{{ route('coupon.apply') }}", {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ code })
                });
                const data = await res.json();
                if(data.success) {
                    showToast('Success', data.message, 'success');
                    setTimeout(() => window.location.reload(), 1000);
                } else { showToast('Coupon Error', data.message || 'Invalid.'); }
            } catch(e) { showToast('Error', 'Network issue.'); }
        }

        async function removeCoupon() {
            try {
                await fetch("{{ route('coupon.remove') }}", { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } });
                window.location.reload();
            } catch(e) { showToast('Error', 'Failed to remove.'); }
        }
    </script>

    {{-- Razorpay Logic --}}
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        const fields = [
            { id: 'f_name',    label: 'Full Name' },
            { id: 'f_email',   label: 'Email Address' },
            { id: 'f_phone',   label: 'Mobile Number' },
            { id: 'f_address', label: 'Address' },
            { id: 'f_city',    label: 'City' },
            { id: 'f_state',   label: 'State' },
            { id: 'f_pincode', label: 'PIN Code' },
        ];

        document.getElementById('payButton').onclick = async function() {
            for (const f of fields) {
                const el = document.getElementById(f.id);
                if (!el.value.trim()) {
                    showToast(f.label + ' Required', 'Please complete all shipping details.');
                    el.classList.add('!border-red-500');
                    el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    el.focus();
                    return;
                }
            }
            
            const btn = this;
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Processing...';

            try {
                const formData = new FormData(document.getElementById('checkoutForm'));
                const res = await fetch("{{ route('place.order') }}", {
                    method: 'POST', body: formData,
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                });
                const data = await res.json();

                if (data.redirect) { window.location.href = data.redirect; return; }

                if (data.rzp_order_id) {
                    const rzp = new Razorpay({
                        key: data.key, amount: data.amount, currency: 'INR',
                        name: 'IM Goat Innovations',
                        description: 'Order #' + data.order_number,
                        order_id: data.rzp_order_id,
                        handler: async function(response) {
                            const vRes = await fetch("{{ route('payment.verify') }}", {
                                method: 'POST',
                                body: JSON.stringify({ ...response, order_id: data.order_id }),
                                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                            });
                            const vData = await vRes.json();
                            if (vData.success) {
                                window.location.href = "{{ url('/order/success') }}/" + data.order_number;
                            } else { showToast('Verification Failed', 'Payment verified failed.'); }
                        },
                        prefill: {
                            name: document.getElementById('f_name').value,
                            email: document.getElementById('f_email').value,
                            contact: document.getElementById('f_phone').value
                        },
                        theme: { color: '#000000' }
                    });
                    rzp.open();
                } else {
                    showToast('Order Failed', data.error || 'Check fields.');
                }
            } catch(err) {
                showToast('Network Error', 'Connection failed.');
                console.error(err);
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-lock"></i><span>Pay Securely Now</span>';
            }
        };
    </script>

</x-front-layout>
