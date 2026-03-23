@extends('layouts.admin')

@section('title', 'Order Log # ' . $order->order_number)

@section('content')
<div class="mb-8">
    <a href="{{ route('admin.orders.index') }}" class="text-xs font-black uppercase tracking-widest text-gray-500 hover:text-white transition-all flex items-center gap-2 mb-4">
        <i class="fa-solid fa-arrow-left"></i> Back to Fleet
    </a>
    <h3 class="text-white font-black uppercase tracking-widest text-lg text-white">Full Transaction Manifest</h3>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Order Items & Manifest -->
    <div class="lg:col-span-2 space-y-8">
        <div class="bg-black/30 border border-white/5 rounded-3xl p-8 backdrop-blur-md">
            <h4 class="text-[10px] font-black uppercase tracking-widest text-gray-500 mb-8 border-b border-white/5 pb-4">Standard Issue Inventory</h4>
            <div class="space-y-6">
                @foreach($order->items as $item)
                <div class="flex items-center gap-6 pb-6 border-b border-white/5 last:border-0">
                    <div class="w-16 h-20 bg-white/5 rounded-xl border border-white/10 overflow-hidden flex-shrink-0">
                        <img src="{{ $item->product->primaryImage ? asset($item->product->primaryImage->image_path) : 'https://placehold.co/100' }}" class="w-full h-full object-contain">
                    </div>
                    <div class="flex-1">
                        <h5 class="font-black text-white uppercase text-sm tracking-tighter">{{ $item->product->name }}</h5>
                        <p class="text-[10px] text-gray-500 uppercase tracking-widest mt-1">
                            {{ $item->variant->size ?? 'NS' }} / {{ $item->variant->color ?? 'NC' }}
                        </p>
                        @if($item->custom_name || $item->custom_number)
                            <div class="mt-2 inline-flex items-center gap-2 bg-red-500/10 border border-red-500/20 px-3 py-1 rounded-lg">
                                <i class="fa-solid fa-shirt text-[10px] text-[#E63946]"></i>
                                <span class="text-[10px] font-black text-white uppercase tracking-widest">
                                    {{ $item->custom_name ?? 'NO NAME' }} / {{ $item->custom_number ?? '00' }}
                                </span>
                            </div>
                        @endif
                        <p class="text-xs font-bold text-gray-400 mt-2">₹{{ number_format($item->price) }} <span class="text-[10px] opacity-40 mx-2">X</span> {{ $item->quantity }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-black text-white text-lg">₹{{ number_format($item->total) }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        
        <div class="bg-black/30 border border-white/5 rounded-3xl p-8 backdrop-blur-md">
            <h4 class="text-[10px] font-black uppercase tracking-widest text-gray-500 mb-8 border-b border-white/5 pb-4">Logistics & Target Data</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 text-sm">
                <div class="space-y-6">
                    <div>
                        <p class="text-[9px] font-black uppercase tracking-widest text-gray-500 mb-2">Subject (Customer)</p>
                        <p class="text-white font-black uppercase text-lg leading-tight">{{ $order->user->name }}</p>
                        <p class="text-[10px] text-[#E63946] font-bold tracking-widest mt-1 uppercase">{{ $order->user->email }}</p>
                    </div>
                </div>
                <div class="space-y-6 border-l border-white/5 pl-8">
                    <div>
                        <p class="text-[9px] font-black uppercase tracking-widest text-gray-500 mb-2">Fulfillment Destination</p>
                        @php $address = json_decode($order->shipping_address, true); @endphp
                        <div class="text-gray-400 leading-relaxed font-bold italic">
                            @if($address)
                                <p class="text-white not-italic">{{ $address['street'] ?? 'N/A' }}</p>
                                <p>{{ $address['city'] ?? '' }}, {{ $address['state'] ?? '' }}</p>
                                <p class="text-[10px] tracking-[0.2em] font-black text-gray-600 mt-2">{{ $address['pincode'] ?? '' }}</p>
                                <div class="mt-4 flex items-center gap-2 text-[#E63946]">
                                    <i class="fa-solid fa-phone text-[10px]"></i>
                                    <span class="text-xs font-black">{{ $address['phone'] ?? 'N/A' }}</span>
                                </div>
                            @else
                                <p class="text-gray-600">No destination telemetry provided.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Management Console -->
    <div class="space-y-8 text-white">
        <div class="bg-black/30 border border-white/5 rounded-3xl p-8 backdrop-blur-md">
            <h4 class="text-[10px] font-black uppercase tracking-widest text-gray-500 mb-8 border-b border-white/5 pb-4">Operational Status</h4>
            <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="space-y-6">
                @csrf
                @method('PATCH')
                
                <div class="space-y-1.5">
                    <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Order Cycle</label>
                    <select name="status" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                        @foreach(['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $s)
                        <option value="{{ $s }}" {{ $order->status == $s ? 'selected' : '' }} class="bg-[#0b0d17]">{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="space-y-1.5">
                    <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Financial Clearance</label>
                    <select name="payment_status" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                        @foreach(['unpaid', 'paid', 'failed', 'refunded'] as $ps)
                        <option value="{{ $ps }}" {{ $order->payment_status == $ps ? 'selected' : '' }} class="bg-[#0b0d17]">{{ ucfirst($ps) }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Logistics Fee (₹)</label>
                        <input type="number" step="0.01" name="shipping_amount" value="{{ $order->shipping_amount }}" 
                            class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">GST Reserve (₹)</label>
                        <input type="number" step="0.01" name="gst_amount" value="{{ $order->gst_amount }}" 
                            class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Tracking ID (AWB)</label>
                        <input type="text" name="tracking_id" value="{{ $order->tracking_id }}" 
                            class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]" placeholder="Ex: EKRT987654321IN">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Shipping Unit ID</label>
                        <input type="text" name="shipping_id" value="{{ $order->shipping_id }}" 
                            class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]" placeholder="Internal reference">
                    </div>
                </div>
                
                <button type="submit" class="w-full bg-[#E63946] text-white py-4 rounded-xl font-black uppercase tracking-widest text-xs shadow-2xl hover:bg-red-600 transition-all">
                    Commit & Synchronize
                </button>
            </form>
        </div>
        
        <div class="bg-gradient-to-br from-gray-900 to-black border border-white/10 p-8 rounded-3xl shadow-2xl relative overflow-hidden group">
            <div class="absolute -top-12 -right-12 w-32 h-32 bg-[#E63946] opacity-10 blur-3xl rounded-full"></div>
            <h4 class="text-[10px] font-black uppercase tracking-widest text-gray-500 mb-6">Financial Ledger</h4>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between items-center">
                    <span class="text-gray-500 font-bold uppercase text-[10px]">Net Artifacts</span>
                    <span class="text-white font-black">₹{{ number_format($order->subtotal) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-500 font-bold uppercase text-[10px]">Voucher Applied</span>
                    <span class="text-red-400 font-black">-₹{{ number_format($order->discount_amount) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-500 font-bold uppercase text-[10px]">Logistics Fee</span>
                    <span class="text-white font-black">₹{{ number_format($order->shipping_amount) }}</span>
                </div>
                <div class="flex justify-between items-center border-b border-white/5 pb-3">
                    <span class="text-gray-500 font-bold uppercase text-[10px]">GST Reserve (18%)</span>
                    <span class="text-white font-black">₹{{ number_format($order->gst_amount) }}</span>
                </div>
                <div class="pt-4 flex justify-between items-center">
                    <span class="text-white font-black uppercase text-xs tracking-widest">Settled Total</span>
                    <span class="text-2xl font-black text-[#E63946] drop-shadow-[0_0_15px_rgba(230,57,70,0.3)]">₹{{ number_format($order->total_amount) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
