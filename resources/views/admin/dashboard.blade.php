@extends('layouts.admin')

@section('title', 'Administrative Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
    {{-- Stats Cards --}}
    @foreach([
        ['Total Sales', '₹' . number_format($stats['total_sales']), 'fa-indian-rupee-sign', 'from-emerald-500 to-teal-600'],
        ['Pending Orders', $stats['pending_orders'], 'fa-clock', 'from-amber-500 to-orange-600'],
        ['New Messages', $stats['unread_messages'], 'fa-envelope', 'from-blue-500 to-indigo-600'],
        ['Catalog Size', $stats['total_products'], 'fa-box-open', 'from-[#E63946] to-red-400'],
        ['Customer Base', $stats['total_users'], 'fa-users', 'from-violet-500 to-purple-600'],
        ['Total Orders', $stats['total_orders'], 'fa-cart-shopping', 'from-gray-700 to-gray-900']
    ] as [$label, $val, $icon, $gradient])
    <div class="bg-black/30 backdrop-blur-sm border border-white/5 p-8 rounded-3xl relative overflow-hidden group">
        <div class="absolute inset-0 bg-gradient-to-br {{ $gradient }} opacity-0 group-hover:opacity-5 transition-opacity duration-500"></div>
        <div class="flex items-center justify-between relative z-10">
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-gray-500 mb-1">{{ $label }}</p>
                <h3 class="text-3xl font-black text-white">{{ $val }}</h3>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br {{ $gradient }} flex items-center justify-center text-white shadow-xl">
                <i class="fa-solid {{ $icon }} text-xl"></i>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    {{-- Recent Orders --}}
    <div class="bg-black/30 border border-white/5 rounded-3xl p-8 overflow-hidden">
        <div class="flex items-center justify-between mb-8">
            <h4 class="font-black uppercase tracking-widest text-sm text-white flex items-center gap-3">
                <span class="w-2 h-2 rounded-full bg-[#E63946]"></span> Recent Orders
            </h4>
            <a href="{{ route('admin.orders.index') }}" class="text-[10px] uppercase font-black tracking-widest text-[#E63946] hover:underline">View All</a>
        </div>
        <div class="space-y-4">
            @forelse($recentOrders as $order)
            <div class="flex items-center justify-between p-4 bg-white/5 rounded-2xl border border-white/5">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center text-gray-400">
                        <i class="fa-solid fa-file-invoice"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-white uppercase">#{{ $order->order_number }}</p>
                        <p class="text-[10px] text-gray-500">{{ $order->user->name }} • {{ $order->created_at->format('M d, H:i') }}</p>
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest {{ $order->status === 'pending' ? 'bg-amber-500/10 text-amber-500' : 'bg-green-500/10 text-green-500' }}">
                    {{ $order->status }}
                </span>
            </div>
            @empty
            <p class="text-center py-8 text-gray-600 text-sm uppercase tracking-widest">No recent orders</p>
            @endforelse
        </div>
    </div>

    {{-- Recent Messages --}}
    <div class="bg-black/30 border border-white/5 rounded-3xl p-8 overflow-hidden">
        <div class="flex items-center justify-between mb-8">
            <h4 class="font-black uppercase tracking-widest text-sm text-white flex items-center gap-3">
                <span class="w-2 h-2 rounded-full bg-blue-500"></span> Recent Inquiries
            </h4>
            <a href="{{ route('admin.contacts') }}" class="text-[10px] uppercase font-black tracking-widest text-blue-500 hover:underline">Manage Helpdesk</a>
        </div>
        <div class="space-y-4">
            @forelse($recentMessages as $msg)
            <div class="p-4 bg-white/5 rounded-2xl border {{ $msg->is_read ? 'border-white/5 opacity-60' : 'border-blue-500/30' }}">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-sm font-black text-white uppercase tracking-tighter">{{ $msg->name }}</p>
                    <span class="text-[10px] font-black tracking-widest uppercase {{ $msg->type === 'customization' ? 'text-violet-500' : 'text-gray-500' }}">
                        {{ $msg->type }}
                    </span>
                </div>
                <p class="text-xs text-gray-400 line-clamp-1 italic">"{{ $msg->message }}"</p>
            </div>
            @empty
            <p class="text-center py-8 text-gray-600 text-sm uppercase tracking-widest">No recent messages</p>
            @endforelse
        </div>
    </div>
</div>

{{-- Inventory Alerts --}}
<div class="mt-8">
    <div class="bg-black/30 border border-white/5 rounded-3xl p-8 overflow-hidden">
        <div class="flex items-center justify-between mb-8">
            <h4 class="font-black uppercase tracking-widest text-sm text-white flex items-center gap-3">
                <i class="fa-solid fa-triangle-exclamation text-[#E63946]"></i> Critical Inventory Alerts
            </h4>
            <a href="{{ route('admin.products.index') }}" class="text-[10px] uppercase font-black tracking-widest text-gray-500 hover:text-white">Replenish Stock</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($lowStockVariants as $variant)
            <div class="p-4 bg-white/5 rounded-2xl border {{ $variant->stock <= 0 ? 'border-red-500/30' : 'border-amber-500/30' }} flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-white/5 overflow-hidden border border-white/5">
                        <img src="{{ $variant->product->primaryImage ? asset($variant->product->primaryImage->image_path) : 'https://placehold.co/100' }}" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <p class="text-xs font-black text-white uppercase tracking-tighter line-clamp-1">{{ $variant->product->name }}</p>
                        <p class="text-[9px] text-gray-500 font-bold uppercase tracking-widest">
                            {{ $variant->size }} / {{ $variant->color }}
                        </p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm font-black {{ $variant->stock <= 0 ? 'text-[#E63946]' : 'text-amber-500' }}">
                        {{ $variant->stock }}
                    </p>
                    <p class="text-[8px] font-black text-gray-600 uppercase tracking-widest">Units Left</p>
                </div>
            </div>
            @empty
            <div class="col-span-full py-8 text-center bg-white/5 rounded-2xl border border-dashed border-white/10">
                <p class="text-xs font-black text-gray-600 uppercase tracking-widest">Stock Integrity Optimal — All Variants Synchronized</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
