<x-front-layout>

    {{-- ===== TOAST NOTIFICATION SYSTEM ===== --}}
    <div id="toast" class="fixed top-6 right-6 z-[999] translate-x-full opacity-0 transition-all duration-500 ease-in-out">
        <div id="toast-inner" class="flex items-center gap-4 bg-white border-l-4 border-black shadow-2xl rounded-lg px-6 py-4 min-w-[300px]">
            <i id="toast-icon" class="fa-solid fa-circle-info text-2xl text-black"></i>
            <div>
                <p id="toast-title" class="font-bold text-sm text-black uppercase tracking-widest"></p>
                <p id="toast-msg" class="text-xs text-gray-500 mt-0.5"></p>
            </div>
            <button onclick="closeToast()" class="ml-auto text-gray-300 hover:text-black text-xl leading-none">&times;</button>
        </div>
    </div>

    {{-- Session Data for JS --}}
    <div id="session-data" class="hidden" 
         data-success="{{ session('success') }}" 
         data-error="{{ session('error') }}"
         data-errors="{{ $errors->any() ? $errors->first() : '' }}">
    </div>

    <script>
        function showToast(title, msg, type = 'info') {
            const t = document.getElementById('toast');
            const ti = document.getElementById('toast-inner');
            const icon = document.getElementById('toast-icon');
            document.getElementById('toast-title').textContent = title;
            document.getElementById('toast-msg').textContent = msg;
            ti.className = ti.className.replace(/border-\w+-\d+/g, '');
            if (type === 'error') { ti.style.borderColor = '#E63946'; icon.className = 'fa-solid fa-circle-xmark text-2xl'; icon.style.color = '#E63946'; }
            else if (type === 'success') { ti.style.borderColor = '#22c55e'; icon.className = 'fa-solid fa-circle-check text-2xl'; icon.style.color = '#22c55e'; }
            else { ti.style.borderColor = '#000'; icon.className = 'fa-solid fa-circle-info text-2xl'; icon.style.color = '#000'; }
            t.classList.remove('translate-x-full', 'opacity-0');
            setTimeout(closeToast, 4000);
        }
        function closeToast() {
            const t = document.getElementById('toast');
            t.classList.add('translate-x-full', 'opacity-0');
        }
        
        document.addEventListener('DOMContentLoaded', () => {
            const sessionData = document.getElementById('session-data');
            const success = sessionData.getAttribute('data-success');
            const error = sessionData.getAttribute('data-error');
            const errors = sessionData.getAttribute('data-errors');

            if (success) showToast('Success', success, 'success');
            if (error) showToast('Error', error, 'error');
            if (errors) showToast('Incomplete', errors, 'error');
        });
    </script>

    <div class="bg-white py-12">
        <div class="max-w-7xl mx-auto px-6">

            {{-- Breadcrumb --}}
            <nav class="flex items-center gap-2 text-xs text-gray-400 uppercase tracking-widest mb-10">
                <a href="{{ route('home') }}" class="hover:text-black">Home</a>
                <span>/</span>
                <a href="{{ route('collections') }}" class="hover:text-black">Collections</a>
                <span>/</span>
                <span class="text-black font-bold">{{ $product->name }}</span>
            </nav>

            <div class="flex flex-col md:flex-row gap-16">

                {{-- ===== IMAGE COLUMN ===== --}}
                <div class="w-full md:w-1/2 space-y-4">
                    {{-- Main Image - Reduced height --}}
                    <div class="aspect-[4/3] rounded-2xl overflow-hidden bg-gray-100 border border-gray-100">
                        <img id="mainImage"
                             src="{{ $product->primaryImage ? $product->primaryImage->url : 'https://placehold.co/800x600' }}"
                             alt="{{ $product->name }}"
                             class="w-full h-full object-contain">
                    </div>
                    {{-- Thumbnails --}}
                    <div class="grid grid-cols-4 gap-3">
                        @foreach($product->images as $image)
                        <button onclick="document.getElementById('mainImage').src='{{ $image->url }}'"
                                data-color="{{ $image->color }}" data-url="{{ $image->url }}"
                                class="thumb-btn aspect-square rounded-xl overflow-hidden border-2 border-transparent hover:border-black transition-all">
                            <img src="{{ $image->url }}" class="w-full h-full object-cover">
                        </button>
                        @endforeach
                    </div>
                </div>

                {{-- ===== DETAILS COLUMN ===== --}}
                <div class="w-full md:w-1/2 space-y-8">
                    <div class="space-y-2">
                        <span class="text-black bg-gray-100 text-xs font-black px-3 py-1 rounded-full uppercase tracking-widest">{{ $product->category->name }}</span>
                        <h1 class="text-4xl font-black text-black leading-tight mt-3">{{ $product->name }}</h1>
                        <div class="flex items-center gap-4 pt-2">
                            <p class="text-3xl font-black text-black">₹{{ number_format($product->price) }}</p>
                            @if($product->stock > 0)
                                <span class="text-xs font-bold text-green-600 bg-green-50 border border-green-100 px-3 py-1 rounded-full uppercase tracking-widest">In Stock</span>
                            @else
                                <span class="text-xs font-bold text-red-500 bg-red-50 border border-red-100 px-3 py-1 rounded-full uppercase tracking-widest">Out of Stock</span>
                            @endif
                        </div>
                        {{-- Customization Badge --}}
                        @if($product->has_customization)
                            <div class="flex items-center gap-2 mt-2">
                                <span class="inline-flex items-center gap-1.5 text-xs font-bold text-purple-700 bg-purple-50 border border-purple-200 px-3 py-1.5 rounded-full uppercase tracking-wider">
                                    <i class="fa-solid fa-pen-nib text-purple-500"></i>
                                    Customization available at checkout
                                </span>
                            </div>
                        @else
                            <div class="flex items-center gap-2 mt-2">
                                <span class="inline-flex items-center gap-1.5 text-xs font-bold text-gray-400 bg-gray-50 border border-gray-200 px-3 py-1.5 rounded-full uppercase tracking-wider">
                                    <i class="fa-solid fa-ban text-gray-400"></i>
                                    Customization not eligible for this product
                                </span>
                            </div>
                        @endif
                    </div>

                    <p class="text-gray-600 leading-relaxed">{{ $product->description }}</p>

                    {{-- Product Form --}}
                    <form id="productForm" action="{{ route('cart.add') }}" method="POST" class="space-y-8">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="action" id="formAction" value="cart">
                        
                        {{-- Color Selection --}}
                        @php $colors = $product->variants->whereNotNull('color')->unique('color'); @endphp
                        @if($colors->count() > 0)
                        <div class="space-y-3">
                            <h4 class="font-black uppercase text-xs tracking-widest">Select Colour <span class="text-red-500">*</span></h4>
                            <div class="flex flex-wrap gap-4">
                                @foreach($colors as $v)
                                @php
                                    $swatchColor = $v->color_code ?: (str_starts_with($v->color, '#') ? $v->color : null);
                                @endphp
                                <label class="cursor-pointer group flex flex-col items-center gap-1">
                                    <input type="radio" name="color_selection" value="{{ $v->color }}" class="peer hidden" onchange="filterProductByColor('{{ $v->color }}')">
                                    <div class="w-12 h-12 rounded-full border-2 border-gray-200 p-0.5 peer-checked:border-black peer-checked:ring-2 peer-checked:ring-black/20 group-hover:border-gray-400 transition-all">
                                        <div class="w-full h-full rounded-full flex items-center justify-center overflow-hidden shadow-inner" style="background-color: {{ $swatchColor ?? '#6b7280' }}">
                                            @if(!$swatchColor)
                                                <span class="text-[7px] font-black text-white uppercase drop-shadow leading-none text-center px-1">{{ substr($v->color, 0, 3) }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <span class="text-[10px] font-bold text-gray-500 uppercase text-center group-hover:text-black peer-checked:text-black transition-colors max-w-[60px] truncate">{{ $v->color }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>
                        @else
                        {{-- No colors: show a note --}}
                        @php $primaryColor = null; @endphp
                        @endif

                        {{-- Size Selection (MANDATORY) --}}
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <h4 class="font-black uppercase text-xs tracking-widest">Select Size <span class="text-red-500">*</span></h4>
                                @if(\App\Models\SystemSetting::get('size_chart_image'))
                                    <span onclick="openSizeGuide()" class="text-[10px] text-gray-400 font-bold uppercase tracking-widest underline cursor-pointer hover:text-[#E63946] transition-colors">Size Guide</span>
                                @endif
                            </div>
                            
                            @if($product->variants->count() > 0)
                                {{-- Hint for users to select color first --}}
                                @if($colors->count() > 0)
                                    <div id="sizeHint" class="bg-gray-50 border border-dashed border-gray-200 rounded-xl p-4 text-center">
                                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest italic">
                                            <i class="fa-solid fa-palette mr-1"></i> Selection Required: Choose a color above to see available sizes
                                        </p>
                                    </div>
                                @endif

                                <div class="flex flex-wrap gap-3 {{ $colors->count() > 0 ? 'hidden' : '' }}" id="sizeSelectorContainer">
                                    @foreach($product->variants as $variant)
                                    @php
                                        $isOutOfStock = $variant->stock <= 0;
                                    @endphp
                                    <label class="size-option {{ $isOutOfStock ? 'opacity-40 cursor-not-allowed' : 'cursor-pointer' }}" data-color="{{ $variant->color }}">
                                        <input type="radio" name="variant_id" value="{{ $variant->id }}" class="peer hidden" data-stock="{{ $variant->stock }}" {{ $isOutOfStock ? 'disabled' : '' }} onchange="updateMaxQuantity(this)">
                                        <span class="inline-flex min-w-[3.5rem] h-14 px-3 border-2 {{ $isOutOfStock ? 'border-gray-100 bg-gray-50 text-gray-400' : 'border-gray-200 hover:border-black peer-checked:border-black peer-checked:bg-black peer-checked:text-white' }} rounded-xl items-center justify-center font-black text-sm transition-all uppercase relative overflow-hidden">
                                            {{ $variant->size }}
                                            @if($isOutOfStock)
                                                <div class="absolute inset-0 flex items-center justify-center text-red-500 transform -rotate-45 font-bold text-[8px] tracking-widest bg-white/60">OUT</div>
                                            @endif
                                        </span>
                                    </label>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-xs text-gray-400">All sizes available — add to cart to specify.</p>
                            @endif
                        </div>



                        {{-- Quantity --}}
                        <div class="space-y-3">
                            <h4 class="font-black uppercase text-xs tracking-widest">Quantity</h4>
                            <div class="flex items-center border-2 border-gray-200 rounded-xl w-36">
                                <button type="button" onclick="changeQty(-1)" class="w-10 h-12 text-gray-400 hover:text-black font-bold text-xl flex items-center justify-center">−</button>
                                <input type="number" name="quantity" id="qtyInput" value="1" min="1" max="{{ $product->stock }}"
                                       class="w-16 text-center font-bold bg-transparent border-none focus:ring-0 text-lg">
                                <button type="button" onclick="changeQty(1)" class="w-10 h-12 text-gray-400 hover:text-black font-bold text-xl flex items-center justify-center">+</button>
                            </div>
                        </div>

                        {{-- Bulk Pricing Table (Conditional) --}}
                        @if(\App\Models\SystemSetting::get('bulk_pricing_enabled', '0') === '1')
                        <div class="bg-black text-white rounded-2xl p-6 space-y-4 shadow-2xl overflow-hidden relative group">
                            <div class="absolute top-0 right-0 w-32 h-32 bg-[#E63946] blur-[60px] opacity-20 group-hover:opacity-40 transition-opacity"></div>
                            <h4 class="text-xs font-black uppercase tracking-[0.2em] flex items-center gap-2">
                                <i class="fa-solid fa-tags text-[#E63946]"></i> Team & Bulk Discounts
                            </h4>
                            <div class="grid grid-cols-4 gap-2 text-center">
                                @foreach([
                                    ['10–24', 'Standard'],
                                    ['25–49', \App\Models\SystemSetting::get('bulk_tier2_discount', 10).'% OFF'],
                                    ['50–99', \App\Models\SystemSetting::get('bulk_tier3_discount', 20).'% OFF'],
                                    ['100+', \App\Models\SystemSetting::get('bulk_tier4_discount', 30).'% OFF']
                                ] as [$qty, $off])
                                <div class="bg-white/5 rounded-xl py-3 border border-white/5">
                                    <p class="text-[9px] font-black text-gray-400 uppercase mb-1">{{ $qty }}</p>
                                    <p class="text-[10px] font-black text-[#E63946]">{{ $off }}</p>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        {{-- Action Buttons --}}
                        <div class="flex gap-4">
                            <button type="button" onclick="submitForm('addtocart')"
                                    class="flex-[2] py-4 bg-[#E63946] text-white hover:bg-red-600 transition-all font-black uppercase tracking-widest text-sm rounded-xl shadow-xl shadow-red-500/20">
                                <i class="fa-solid fa-cart-shopping mr-2"></i> Add to Cart
                            </button>
                            <button type="button" onclick="submitForm('buynow')"
                                    class="flex-[2] py-4 bg-black text-white hover:bg-red-600 transition-all font-black uppercase tracking-widest text-sm rounded-xl shadow-2xl">
                                <i class="fa-solid fa-bolt mr-2"></i> Buy Now
                            </button>
                            
                            {{-- Wishlist Toggle --}}
                            @auth
                                @php $isInWishlist = auth()->user()->wishlists()->where('product_id', $product->id)->exists(); @endphp
                                <button type="button" onclick="toggleWishlist({{ $product->id }}, this)" 
                                        class="w-14 h-14 border-2 {{ $isInWishlist ? 'bg-[#E63946] border-[#E63946] text-white' : 'border-gray-200 text-gray-400 hover:border-[#E63946] hover:text-[#E63946]' }} rounded-xl flex items-center justify-center transition-all group">
                                    <i class="fa-{{ $isInWishlist ? 'solid' : 'regular' }} fa-heart text-xl group-hover:scale-110 transition-transform"></i>
                                </button>
                            @else
                                <a href="{{ route('login') }}" 
                                   class="w-14 h-14 border-2 border-gray-200 text-gray-400 hover:border-[#E63946] hover:text-[#E63946] rounded-xl flex items-center justify-center transition-all group">
                                    <i class="fa-regular fa-heart text-xl group-hover:scale-110 transition-transform"></i>
                                </a>
                            @endauth
                        </div>
                    </form>

                    {{-- Shipping Info --}}
                    <div class="flex flex-col gap-3 pt-4 border-t border-gray-100">
                        <div class="flex items-center gap-3 text-sm text-gray-500">
                            <i class="fa-solid fa-truck w-5 text-black"></i>
                            <span>Free Shipping on orders above ₹999</span>
                        </div>
                        <div class="flex items-center gap-3 text-sm text-gray-500">
                            <i class="fa-solid fa-rotate-left w-5 text-black"></i>
                            <span>Easy 7-day return & exchange</span>
                        </div>
                        <div class="flex items-center gap-3 text-sm text-gray-500">
                            <i class="fa-solid fa-shield-halved w-5 text-black"></i>
                            <span>Secure checkout with Razorpay</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===== RELATED PRODUCTS (Clickable Cards, No Button) ===== --}}
            @if($relatedProducts->count() > 0)
            <div class="mt-24 space-y-10">
                <h3 class="text-3xl font-black text-black uppercase tracking-tighter">You May Also Like</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach($relatedProducts as $related)
                    <a href="{{ route('product.show', $related->slug) }}"
                       class="bg-white border border-gray-100 rounded-xl overflow-hidden hover:shadow-2xl transition-all hover:-translate-y-1 group block">
                        <div class="aspect-[4/3] overflow-hidden bg-gray-50">
                            <img src="{{ $related->primaryImage ? $related->primaryImage->url : 'https://placehold.co/600x400' }}"
                                 alt="{{ $related->name }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="p-5 space-y-1">
                            <h4 class="font-bold text-gray-900 text-sm">{{ $related->name }}</h4>
                            <p class="text-black font-black">₹{{ number_format($related->price) }}</p>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>

    <script>
        const productImages = @json($product->images->map(fn($i) => ['url' => $i->url, 'color' => $i->color]));

        function filterProductByColor(color) {
            // Show Container & Hide Hint
            const container = document.getElementById('sizeSelectorContainer');
            const hint = document.getElementById('sizeHint');
            if (container) container.classList.remove('hidden');
            if (hint) hint.classList.add('hidden');

            // 1. Filter Sizes
            const sizeOptions = document.querySelectorAll('.size-option');
            let matchedSizeInput = null;
            
            sizeOptions.forEach(opt => {
                const optColor = opt.getAttribute('data-color');
                const input = opt.querySelector('input');
                
                if (!optColor || optColor === color) {
                    opt.classList.remove('hidden');
                    // Auto-select first available size for this color if nothing selected
                    if (!matchedSizeInput && !input.disabled) {
                        matchedSizeInput = input;
                    }
                } else {
                    opt.classList.add('hidden');
                    input.checked = false;
                }
            });

            // 2. Filter Thumbnails & Update Main Image
            const thumbs = document.querySelectorAll('.thumb-btn');
            let firstColorThumbUrl = null;
            
            thumbs.forEach(btn => {
                const btnColor = btn.getAttribute('data-color');
                const btnUrl = btn.getAttribute('data-url');
                
                if (!btnColor || btnColor === color) {
                    btn.classList.remove('hidden');
                    if (!firstColorThumbUrl) firstColorThumbUrl = btnUrl;
                } else {
                    btn.classList.add('hidden');
                }
            });

            // 3. Update Main Image to the first image of this color
            if (firstColorThumbUrl) {
                document.getElementById('mainImage').src = firstColorThumbUrl;
            }
        }

        function updateMaxQuantity(radio) {
            const stock = parseInt(radio.getAttribute('data-stock'));
            const input = document.getElementById('qtyInput');
            input.setAttribute('max', stock);
            if(parseInt(input.value) > stock) {
                input.value = stock;
            }
        }

        function changeQty(delta) {
            const input = document.getElementById('qtyInput');
            let val = parseInt(input.value) + delta;
            let max = parseInt(input.getAttribute('max')) || 999;
            if (val < 1) val = 1;
            if (val > max) val = max;
            input.value = val;
        }

        function submitForm(action) {
            // Validate size selection
            const variants = document.querySelectorAll('input[name="variant_id"]');
            if (variants.length > 0) {
                const selected = document.querySelector('input[name="variant_id"]:checked');
                if (!selected) {
                    showToast('Size Required', 'Please select a size before continuing.', 'error');
                    document.querySelector('.flex.flex-wrap.gap-3').scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return;
                }
            }

            document.getElementById('formAction').value = action;

            if (action === 'buynow') {
                // Change form action to bypass cart and go direct to checkout
                document.getElementById('productForm').action = '{{ route("cart.add") }}';
                // Add a hidden redirect field
                let redirectInput = document.getElementById('redirectToCheckout');
                if (!redirectInput) {
                    redirectInput = document.createElement('input');
                    redirectInput.type = 'hidden';
                    redirectInput.name = 'redirect_checkout';
                    redirectInput.id = 'redirectToCheckout';
                    redirectInput.value = '1';
                    document.getElementById('productForm').appendChild(redirectInput);
                }
            }

            document.getElementById('productForm').submit();
        }
    </script>

    {{-- Size Guide Modal --}}
    @if(\App\Models\SystemSetting::get('size_chart_image'))
    <div id="sizeGuideModal" class="fixed inset-0 z-[100] flex items-center justify-center opacity-0 pointer-events-none transition-opacity duration-300">
        <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" onclick="closeSizeGuide()"></div>
        <div class="relative bg-white rounded-3xl overflow-hidden max-w-4xl w-full mx-4 shadow-2xl transform scale-95 transition-transform duration-300" id="sizeGuideContent">
            <div class="flex justify-between items-center p-6 border-b border-gray-100">
                <h3 class="text-xl font-black uppercase tracking-widest text-[#E63946]">Size Guide</h3>
                <button type="button" onclick="closeSizeGuide()" class="text-gray-400 hover:text-black text-2xl transition-colors">&times;</button>
            </div>
            <div class="p-6">
                <img src="{{ Storage::url(\App\Models\SystemSetting::get('size_chart_image')) }}" alt="Size Chart" class="w-full h-auto mx-auto max-h-[70vh] object-contain">
            </div>
            <div class="p-6 bg-gray-50 border-t border-gray-100 flex justify-end">
                <button type="button" onclick="closeSizeGuide()" class="px-6 py-2 bg-black text-white rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-[#E63946] transition-colors">Close</button>
            </div>
        </div>
    </div>
    <script>
        function openSizeGuide() {
            const modal = document.getElementById('sizeGuideModal');
            const content = document.getElementById('sizeGuideContent');
            if(modal) {
                modal.classList.remove('opacity-0', 'pointer-events-none');
                content.classList.remove('scale-95');
                content.classList.add('scale-100');
                document.body.style.overflow = 'hidden';
            }
        }
        function closeSizeGuide() {
            const modal = document.getElementById('sizeGuideModal');
            const content = document.getElementById('sizeGuideContent');
            if(modal) {
                modal.classList.add('opacity-0', 'pointer-events-none');
                content.classList.remove('scale-100');
                content.classList.add('scale-95');
                document.body.style.overflow = '';
            }
        }
    </script>
    @endif

</x-front-layout>
