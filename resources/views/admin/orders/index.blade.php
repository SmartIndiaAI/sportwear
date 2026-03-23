@extends('layouts.admin')

@section('title', 'Order Management')

@section('content')
<div class="mb-8 flex items-center justify-between">
    <div>
        <h3 class="text-white font-black uppercase tracking-widest text-lg">Sales Orders</h3>
        <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">Monitor transaction flow and fulfillment status</p>
    </div>
</div>

<div class="bg-black/30 border border-white/5 rounded-3xl overflow-hidden backdrop-blur-md">
    <table class="w-full text-left">
        <thead>
            <tr class="bg-white/5 text-[10px] font-black uppercase tracking-widest text-gray-400 border-b border-white/5">
                <th class="px-8 py-5">Order #</th>
                <th class="px-8 py-5">Customer</th>
                <th class="px-8 py-5">Value</th>
                <th class="px-8 py-5">Fulfillment</th>
                <th class="px-8 py-5">Payment</th>
                <th class="px-8 py-5">Date</th>
                <th class="px-8 py-5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @forelse($orders as $order)
            <tr class="hover:bg-white/5 transition-colors">
                <td class="px-8 py-5">
                    <span class="text-sm font-black text-white uppercase tracking-tighter">#{{ $order->order_number }}</span>
                </td>
                <td class="px-8 py-5">
                    <p class="text-sm font-bold text-gray-300">{{ $order->user->name }}</p>
                    <p class="text-[10px] text-gray-500 uppercase tracking-widest">{{ $order->user->email }}</p>
                </td>
                <td class="px-8 py-5 text-sm font-black text-white">₹{{ number_format($order->total_amount) }}</td>
                <td class="px-8 py-5">
                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest {{ $order->status === 'pending' ? 'bg-amber-500/10 text-amber-500 border border-amber-500/20' : 'bg-green-500/10 text-green-500 border border-green-500/20' }}">
                        {{ $order->status }}
                    </span>
                </td>
                <td class="px-8 py-5">
                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest {{ $order->payment_status === 'paid' ? 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20' : 'bg-red-500/10 text-red-500 border border-red-500/20' }}">
                        {{ $order->payment_status }}
                    </span>
                </td>
                <td class="px-8 py-5 text-xs text-gray-500 font-bold uppercase">{{ $order->created_at->format('M d, Y') }}</td>
                <td class="px-8 py-5 text-right">
                    <a href="{{ route('admin.orders.show', $order) }}" class="bg-white/5 hover:bg-[#E63946] text-white px-5 py-2.5 rounded-xl text-[10px] uppercase font-black tracking-widest transition-all">
                        Details
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-8 py-20 text-center text-gray-600 text-sm uppercase tracking-widest font-black">No orders found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-8 border-t border-white/5">
        {{ $orders->links() }}
    </div>
</div>
@endsection
