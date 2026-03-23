<x-front-layout>
    <div class="bg-gray-50 min-h-screen text-gray-900 py-12 px-6">
        <div class="max-w-7xl mx-auto">
            
            {{-- Header --}}
            <div class="mb-12 flex flex-col md:flex-row justify-between items-end gap-6 border-b border-gray-200 pb-8">
                <div>
                    <span class="text-[#E63946] text-xs font-black uppercase tracking-[0.4em]">User Hub</span>
                    <h1 class="text-5xl font-black uppercase tracking-tighter leading-none mt-2 text-black">
                        Welcome,<br><span class="text-gray-400">{{ auth()->user()->name }}</span>
                    </h1>
                </div>
                <div class="flex gap-4">
                    <div class="bg-white border border-gray-200 shadow-sm rounded-2xl px-6 py-4 text-center">
                        <p class="text-2xl font-black text-[#E63946]">{{ $orders->count() }}</p>
                        <p class="text-[10px] text-gray-400 uppercase font-bold tracking-widest mt-1">Total Orders</p>
                    </div>
                    <div class="bg-white border border-gray-200 shadow-sm rounded-2xl px-6 py-4 text-center">
                        <p class="text-2xl font-black text-[#E63946]">{{ $customizations->count() }}</p>
                        <p class="text-[10px] text-gray-400 uppercase font-bold tracking-widest mt-1">Requests</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-12">
                
                {{-- Sidebar Navigation --}}
                <div class="lg:col-span-1 space-y-2">
                    <button onclick="switchTab('overview')" class="tab-btn w-full text-left px-6 py-4 rounded-xl font-black uppercase tracking-widest text-xs transition-all bg-[#E63946] text-white shadow-lg shadow-red-500/20" data-tab="overview">
                        <i class="fa-solid fa-grid-2 mr-2"></i> Overview
                    </button>
                    <button onclick="switchTab('orders')" class="tab-btn w-full text-left px-6 py-4 rounded-xl font-black uppercase tracking-widest text-xs transition-all hover:bg-white text-gray-500" data-tab="orders">
                        <i class="fa-solid fa-bag-shopping mr-2"></i> My Orders
                    </button>
                    <button onclick="switchTab('customs')" class="tab-btn w-full text-left px-6 py-4 rounded-xl font-black uppercase tracking-widest text-xs transition-all hover:bg-white text-gray-500" data-tab="customs">
                        <i class="fa-solid fa-palette mr-2"></i> Customizations
                    </button>
                    <button onclick="switchTab('wishlist')" class="tab-btn w-full text-left px-6 py-4 rounded-xl font-black uppercase tracking-widest text-xs transition-all hover:bg-white text-gray-500" data-tab="wishlist">
                        <i class="fa-solid fa-heart mr-2 text-[#E63946]"></i> My Wishlist
                    </button>
                    <form method="POST" action="{{ route('logout') }}" class="mt-8 pt-8 border-t border-gray-200">
                        @csrf
                        <button type="submit" class="w-full text-left px-6 py-4 rounded-xl font-black uppercase tracking-widest text-xs text-gray-400 hover:text-[#E63946] transition-colors">
                            <i class="fa-solid fa-right-from-bracket mr-2"></i> Termination (Logout)
                        </button>
                    </form>
                </div>

                {{-- Main Content --}}
                <div class="lg:col-span-3">
                    
                    {{-- TAB: OVERVIEW --}}
                    <div id="tab-overview" class="tab-content space-y-8">
                        <div class="bg-white border border-gray-200 shadow-sm rounded-3xl p-8">
                            <h3 class="text-xl font-black uppercase tracking-tight mb-6 text-black">Recent Activity</h3>
                            @if($orders->isEmpty() && $customizations->isEmpty())
                                <div class="text-center py-12 opacity-30">
                                    <i class="fa-solid fa-ghost text-6xl mb-4 text-gray-300"></i>
                                    <p class="uppercase font-bold tracking-widest text-sm text-gray-400">No recent signals detected.</p>
                                </div>
                            @else
                                <div class="space-y-4">
                                    @foreach($orders->take(3) as $order)
                                    <div class="flex items-center justify-between bg-gray-50 p-4 rounded-2xl border border-gray-100 transition-hover hover:border-[#E63946]/30">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 bg-white rounded-full border border-gray-200 flex items-center justify-center text-[#E63946] shadow-sm">
                                                <i class="fa-solid fa-box"></i>
                                            </div>
                                            <div>
                                                <p class="font-bold text-sm uppercase tracking-tight text-black">Order #{{ $order->order_number }}</p>
                                                <p class="text-[10px] text-gray-400">{{ $order->created_at->format('M d, Y') }}</p>
                                            </div>
                                        </div>
                                        <span class="text-[10px] font-black uppercase px-3 py-1 bg-white border border-gray-200 rounded-lg shadow-sm text-gray-600">{{ $order->status }}</span>
                                    </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <a href="{{ route('collections') }}" class="group bg-gradient-to-br from-[#E63946] to-red-600 p-8 rounded-3xl transition-transform hover:scale-[1.02] shadow-xl shadow-red-500/20">
                                <h4 class="text-2xl font-black uppercase tracking-tighter leading-none mb-2 text-white">New Season<br>Drops</h4>
                                <p class="text-xs text-white/60 mb-6 font-bold uppercase tracking-widest">Explore latest kits</p>
                                <span class="bg-black/20 text-white px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-widest">Browse Now <i class="fa-solid fa-arrow-right ml-1 transition-transform group-hover:translate-x-1"></i></span>
                            </a>
                            <a href="{{ route('customization') }}" class="group bg-white border border-gray-200 p-8 rounded-3xl transition-transform hover:scale-[1.02] shadow-sm">
                                <h4 class="text-2xl font-black uppercase tracking-tighter leading-none mb-2 text-black">Studio<br>Custom</h4>
                                <p class="text-xs text-gray-400 mb-6 font-bold uppercase tracking-widest">Bulk orders & designs</p>
                                <span class="bg-gray-100 text-black px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-widest">Open Studio <i class="fa-solid fa-arrow-right ml-1 transition-transform group-hover:translate-x-1 text-[#E63946]"></i></span>
                            </a>
                            <a href="{{ route('wishlist.index') }}" class="group bg-white border border-gray-200 p-8 rounded-3xl transition-transform hover:scale-[1.02] shadow-sm">
                                <h4 class="text-2xl font-black uppercase tracking-tighter leading-none mb-2 text-black">Saved<br>Favorites</h4>
                                <p class="text-xs text-gray-400 mb-6 font-bold uppercase tracking-widest">{{ auth()->user()->wishlists()->count() }} items bookmarked</p>
                                <span class="bg-gray-100 text-black px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-widest">View Wishlist <i class="fa-solid fa-heart ml-1 transition-transform group-hover:scale-110 text-[#E63946]"></i></span>
                            </a>
                        </div>
                    </div>

                    {{-- TAB: ORDERS --}}
                    <div id="tab-orders" class="tab-content hidden animate-in fade-in slide-in-from-bottom-4 duration-500">
                        <div class="bg-white border border-gray-200 shadow-sm rounded-3xl overflow-hidden">
                            <div class="p-8 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                                <h3 class="text-xl font-black uppercase tracking-tight text-black">Order History</h3>
                                <span class="text-[10px] text-gray-400 uppercase font-bold tracking-widest">{{ $orders->count() }} Records Matrixed</span>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-left">
                                    <thead class="bg-gray-50 text-[10px] uppercase font-black tracking-widest text-gray-400 border-b border-gray-200">
                                        <tr>
                                            <th class="px-8 py-5">Ident (ID)</th>
                                            <th class="px-8 py-5">Date</th>
                                            <th class="px-8 py-5">Status</th>
                                            <th class="px-8 py-5">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @forelse($orders as $order)
                                        <tr class="hover:bg-gray-50 transition-colors group cursor-pointer" onclick="toggleOrderDetails('{{ $order->order_number }}')">
                                            <td class="px-8 py-6 font-black text-sm text-black">
                                                <div class="flex items-center gap-3">
                                                    <i class="fa-solid fa-chevron-right text-[10px] text-gray-300 transition-transform duration-300" id="icon-{{ $order->order_number }}"></i>
                                                    #{{ $order->order_number }}
                                                </div>
                                            </td>
                                            <td class="px-8 py-6 text-sm text-gray-500">{{ $order->created_at->format('d M Y') }}</td>
                                            <td class="px-8 py-6">
                                                @php
                                                    $statusColor = match($order->status) {
                                                        'delivered' => 'text-green-600 bg-green-50 border-green-100',
                                                        'cancelled' => 'text-red-600 bg-red-50 border-red-100',
                                                        'shipped'   => 'text-blue-600 bg-blue-50 border-blue-100',
                                                        default     => 'text-yellow-600 bg-yellow-50 border-yellow-100'
                                                    };
                                                @endphp
                                                <span class="text-[9px] font-black uppercase px-3 py-1.5 rounded-md border {{ $statusColor }}">
                                                    {{ $order->status }}
                                                </span>
                                            </td>
                                            <td class="px-8 py-6 font-black text-black">₹{{ number_format($order->total_amount, 2) }}</td></tr>
                                        <tr id="details-{{ $order->order_number }}" class="hidden bg-gray-50/50">
                                            <td colspan="4" class="px-8 py-10 border-b border-gray-100">
                                                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                                                    {{-- Left: Products List --}}
                                                    <div class="lg:col-span-7 space-y-6">
                                                        <div class="flex items-center justify-between border-b border-gray-200 pb-4">
                                                            <h4 class="text-[11px] font-black uppercase tracking-[0.2em] text-black">Ordered Items</h4>
                                                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">{{ $order->items->count() }} Items</span>
                                                        </div>
                                                        <div class="space-y-4">
                                                            @foreach($order->items as $item)
                                                            <div class="flex items-center justify-between bg-white p-5 rounded-2xl border border-gray-200 shadow-sm transition-transform hover:scale-[1.01]">
                                                                <div class="flex items-center gap-5">
                                                                    <div class="w-16 h-16 bg-gray-100 rounded-xl flex items-center justify-center overflow-hidden border border-gray-100 flex-shrink-0">
                                                                        @php
                                                                            $primaryImage = $item->product->images->where('is_primary', true)->first();
                                                                        @endphp
                                                                        @if($primaryImage)
                                                                            <img src="{{ $primaryImage->url }}" class="w-full h-full object-cover">
                                                                        @else
                                                                            <i class="fa-solid fa-image text-gray-300"></i>
                                                                        @endif
                                                                    </div>
                                                                    <div class="space-y-1">
                                                                        <p class="font-black text-sm text-black uppercase tracking-tight">{{ $item->product->name }}</p>
                                                                        <div class="flex items-center gap-2">
                                                                            <span class="text-[10px] font-black bg-gray-100 text-gray-500 px-2 py-0.5 rounded uppercase tracking-widest">Size: {{ $item->variant->size ?? 'N/A' }}</span>
                                                                            <span class="text-[10px] font-black bg-gray-100 text-gray-500 px-2 py-0.5 rounded uppercase tracking-widest">Color: {{ $item->variant->color ?? 'N/A' }}</span>
                                                                        </div>
                                                                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1">
                                                                            QTY: {{ $item->quantity }} × ₹{{ number_format($item->price, 2) }}
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                                <div class="text-right">
                                                                    <p class="font-black text-sm text-black">₹{{ number_format($item->total, 2) }}</p>
                                                                </div>
                                                            </div>
                                                            @endforeach
                                                        </div>
                                                    </div>

                                                    {{-- Right: Order Summary & Meta --}}
                                                    <div class="lg:col-span-5 space-y-8">
                                                        {{-- Price Breakdown --}}
                                                        <div class="bg-white p-8 rounded-3xl border-2 border-black shadow-[8px_8px_0px_0px_rgba(0,0,0,1)]">
                                                            <h4 class="text-[11px] font-black uppercase tracking-[0.2em] text-black mb-6 border-b border-gray-100 pb-4">Order Calculation</h4>
                                                            <div class="space-y-4">
                                                                <div class="flex justify-between items-center text-xs font-bold text-gray-500 uppercase tracking-widest">
                                                                    <span>Subtotal</span>
                                                                    <span class="text-black">₹{{ number_format($order->subtotal, 2) }}</span>
                                                                </div>
                                                                <div class="flex justify-between items-center text-xs font-bold text-gray-500 uppercase tracking-widest">
                                                                    <span>Shipping</span>
                                                                    @if($order->shipping_amount > 0)
                                                                        <span class="text-black">₹{{ number_format($order->shipping_amount, 2) }}</span>
                                                                    @else
                                                                        <span class="text-green-600 font-black">FREE</span>
                                                                    @endif
                                                                </div>
                                                                <div class="flex justify-between items-center text-xs font-bold text-gray-500 uppercase tracking-widest">
                                                                    <span>GST (18%)</span>
                                                                    <span class="text-black">₹{{ number_format($order->gst_amount, 2) }}</span>
                                                                </div>
                                                                <div class="pt-4 border-t border-gray-100 flex justify-between items-center text-lg font-black text-black">
                                                                    <span class="uppercase tracking-tighter">Net Total</span>
                                                                    <span class="text-2xl text-[#E63946]">₹{{ number_format($order->total_amount, 2) }}</span>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        {{-- Meta Details --}}
                                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 px-4">
                                                            <div>
                                                                <h4 class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Order Date</h4>
                                                                <p class="text-xs font-black text-black uppercase">{{ $order->created_at->format('d M Y, h:i A') }}</p>
                                                            </div>
                                                            <div>
                                                                <h4 class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Payment Type</h4>
                                                                <div class="flex items-center gap-2">
                                                                    <span class="text-xs font-black text-black uppercase">{{ str_replace('_', ' ', $order->payment_method) }}</span>
                                                                    <span class="text-[9px] font-black uppercase px-2 py-0.5 rounded bg-blue-50 text-blue-600 border border-blue-100">{{ $order->payment_status }}</span>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="flex flex-col sm:flex-row gap-4 pt-4">
                                                            @if($order->status !== 'pending' && $order->status !== 'cancelled')
                                                            <a href="{{ route('track.order') }}" class="flex-1 inline-flex items-center justify-center gap-3 bg-black text-white text-[10px] font-black uppercase tracking-[0.2em] px-8 py-5 rounded-xl hover:bg-[#E63946] transition-all group active:scale-95 shadow-xl">
                                                                <i class="fa-solid fa-truck-fast group-hover:animate-bounce"></i> Track My G.O.A.T
                                                            </a>
                                                            @endif
                                                            <a href="{{ route('order.success', $order->order_number) }}" class="flex-1 inline-flex items-center justify-center gap-3 border-2 border-gray-100 text-black text-[10px] font-black uppercase tracking-[0.2em] px-8 py-5 rounded-xl hover:border-black transition-all active:scale-95">
                                                                <i class="fa-solid fa-file-invoice"></i> Full Invoice
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>

                                        @empty
                                        <tr><td colspan="4" class="px-8 py-20 text-center opacity-30 font-bold uppercase tracking-widest text-sm text-gray-400">No transaction detected.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- TAB: CUSTOMIZATIONS --}}
                    <div id="tab-customs" class="tab-content hidden animate-in fade-in slide-in-from-bottom-4 duration-500">
                        <div class="bg-white border border-gray-200 shadow-sm rounded-3xl overflow-hidden p-8">
                            <div class="flex items-center justify-between mb-8 border-b border-gray-100 pb-4">
                                <h3 class="text-xl font-black uppercase tracking-tight text-black">Studio Requests</h3>
                                <span class="text-[10px] text-gray-400 uppercase font-bold tracking-widest">{{ $customizations->count() }} Designs Manifested</span>
                            </div>
                            
                            @if($customizations->isEmpty())
                                <div class="text-center py-20 opacity-30">
                                    <i class="fa-solid fa-palette text-6xl mb-4 text-gray-300"></i>
                                    <p class="uppercase font-bold tracking-widest text-sm text-gray-400">No custom designs found.</p>
                                    <a href="{{ route('customization') }}" class="mt-6 inline-block bg-black text-white px-6 py-3 rounded-xl font-black uppercase tracking-widest text-[10px] hover:bg-[#E63946] transition-all">Start Custom Project</a>
                                </div>
                            @else
                                <div class="space-y-6">
                                    @foreach($customizations as $custom)
                                        <div class="bg-gray-50 border border-gray-100 rounded-3xl p-6 transition-all hover:border-[#E63946]/30">
                                            <div class="flex flex-col md:flex-row justify-between gap-6">
                                                <div class="space-y-4 flex-1">
                                                    <div class="flex items-center gap-3">
                                                        <span class="text-[10px] font-black uppercase tracking-widest px-3 py-1 bg-[#E63946] text-white rounded-lg shadow-lg shadow-red-500/10">Inquiry #{{ $custom->id }}</span>
                                                        <span class="text-[10px] font-black uppercase tracking-widest text-gray-400">{{ $custom->created_at->format('M d, Y') }}</span>
                                                    </div>
                                                    <h4 class="text-lg font-black uppercase tracking-tight text-black">{{ $custom->subject }}</h4>
                                                    <div class="bg-white p-5 rounded-2xl border border-gray-200 text-sm italic text-gray-600 leading-relaxed whitespace-pre-line">
                                                        "{{ $custom->message }}"
                                                    </div>
                                                </div>
                                                
                                                <div class="md:w-64 space-y-4">
                                                    @if($custom->design_file)
                                                    @php
                                                        $designPath = $custom->design_file;
                                                        if (!str_starts_with($designPath, 'http') && !str_starts_with($designPath, 'storage/')) {
                                                            $designPath = 'storage/' . $designPath;
                                                        }
                                                    @endphp
                                                    <div class="bg-white p-4 rounded-2xl border border-gray-200">
                                                        <p class="text-[9px] font-black uppercase tracking-widest text-gray-400 mb-2">Technical Design</p>
                                                        <a href="{{ asset($designPath) }}" target="_blank" class="flex items-center gap-3 group">
                                                            <div class="w-10 h-10 bg-gray-100 rounded-xl flex items-center justify-center text-gray-400 group-hover:bg-[#E63946] group-hover:text-white transition-all">
                                                                <i class="fa-solid fa-file-pdf"></i>
                                                            </div>
                                                            <span class="text-[10px] font-black uppercase tracking-widest text-black group-hover:text-[#E63946] transition-all">Download File</span>
                                                        </a>
                                                    </div>
                                                    @endif
                                                    
                                                    <div class="bg-white p-4 rounded-2xl border border-gray-200">
                                                        <p class="text-[9px] font-black uppercase tracking-widest text-gray-400 mb-2">Current Status</p>
                                                        <div class="flex items-center gap-2">
                                                            <div class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></div>
                                                            <span class="text-[10px] font-black uppercase tracking-widest text-blue-500">Processing Signal</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- TAB: WISHLIST --}}
                    <div id="tab-wishlist" class="tab-content hidden animate-in fade-in slide-in-from-bottom-4 duration-500">
                        <div class="bg-white border border-gray-200 shadow-sm rounded-3xl overflow-hidden p-8">
                            <div class="flex items-center justify-between mb-8 border-b border-gray-100 pb-4">
                                <h3 class="text-xl font-black uppercase tracking-tight text-black">Saved Favorites</h3>
                                <span class="text-[10px] text-gray-400 uppercase font-bold tracking-widest">{{ $wishlists->count() }} Items Vaulted</span>
                            </div>
                            
                            @if($wishlists->isEmpty())
                                <div class="text-center py-20 opacity-30">
                                    <i class="fa-regular fa-heart text-6xl mb-4 text-gray-300"></i>
                                    <p class="uppercase font-bold tracking-widest text-sm text-gray-400">No items in your vault.</p>
                                    <a href="{{ route('collections') }}" class="mt-6 inline-block bg-[#E63946] text-white px-6 py-3 rounded-xl font-black uppercase tracking-widest text-[10px] hover:bg-red-600 transition-all">Explore Gear</a>
                                </div>
                            @else
                                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                                    @foreach($wishlists as $wishlist)
                                        <div class="group relative bg-gray-50 rounded-2xl overflow-hidden border border-gray-100 transition-all hover:shadow-lg" id="wishlist-item-{{ $wishlist->product_id }}">
                                            <div class="aspect-[4/5] overflow-hidden relative">
                                                <img src="{{ $wishlist->product->primaryImage ? $wishlist->product->primaryImage->url : 'https://placehold.co/400x500/f3f4f6/0b0d17?text='.$wishlist->product->name }}" 
                                                     class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                                
                                                <button onclick="dashboardToggleWishlist({{ $wishlist->product_id }})" class="absolute top-3 right-3 z-20 w-8 h-8 bg-white/10 backdrop-blur-md border border-white/20 rounded-full flex items-center justify-center text-[#E63946] hover:bg-[#E63946] hover:text-white transition-all">
                                                    <i class="fa-solid fa-heart"></i>
                                                </button>
                                                <a href="{{ route('product.show', $wishlist->product->slug) }}" class="absolute inset-0 z-10"></a>
                                            </div>
                                            <div class="p-4">
                                                <div class="flex justify-between items-start mb-1">
                                                    <h4 class="text-[11px] font-black uppercase text-black tracking-tight truncate flex-1">{{ $wishlist->product->name }}</h4>
                                                    <p class="text-[11px] font-black text-[#E63946]">₹{{ number_format($wishlist->product->price) }}</p>
                                                </div>
                                                <p class="text-[9px] text-gray-400 uppercase font-black tracking-widest">{{ $wishlist->product->category ? $wishlist->product->category->name : 'Kit' }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>

    <script>
        function toggleOrderDetails(orderId) {
            const el = document.getElementById('details-' + orderId);
            const rowIcon = document.getElementById('row-icon-' + orderId);
            const btnIcon = document.getElementById('btn-icon-' + orderId);
            
            if (el.classList.contains('hidden')) {
                el.classList.remove('hidden');
                if(rowIcon) rowIcon.classList.add('rotate-90');
                if(btnIcon) btnIcon.className = 'fa-solid fa-minus ml-1 transition-transform duration-300 rotate-180';
            } else {
                el.classList.add('hidden');
                if(rowIcon) rowIcon.classList.remove('rotate-90');
                if(btnIcon) btnIcon.className = 'fa-solid fa-plus ml-1 transition-transform duration-300';
            }
        }

        function switchTab(tab) {
            // Hide all
            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('bg-[#E63946]', 'text-white', 'shadow-lg', 'shadow-red-500/20');
                btn.classList.add('hover:bg-white', 'text-gray-500');
            });

            // Show target
            document.getElementById('tab-' + tab).classList.remove('hidden');
            const activeBtn = document.querySelector(`.tab-btn[data-tab="${tab}"]`);
            activeBtn.classList.remove('hover:bg-white', 'text-gray-500');
            activeBtn.classList.add('bg-[#E63946]', 'text-white', 'shadow-lg', 'shadow-red-500/20');
        }

        function dashboardToggleWishlist(productId) {
            fetch(`/wishlist/${productId}/toggle`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'removed') {
                    const item = document.getElementById(`wishlist-item-${productId}`);
                    if (item) {
                        item.style.opacity = '0';
                        item.style.transform = 'scale(0.9)';
                        setTimeout(() => item.remove(), 300);
                    }
                }
            });
        }
    </script>
</x-front-layout>
