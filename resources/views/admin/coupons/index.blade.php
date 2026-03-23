@extends('layouts.admin')

@section('title', 'Promotional Coupons')

@section('content')
<div class="mb-8 flex items-center justify-between">
    <div>
        <h3 class="text-white font-black uppercase tracking-widest text-lg">Active Vouchers</h3>
        <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">Manage discount codes and promotional campaigns</p>
    </div>
    <a href="{{ route('admin.coupons.create') }}" class="bg-[#E63946] text-white px-8 py-3 rounded-xl font-black uppercase tracking-widest text-xs hover:bg-red-600 transition-all shadow-xl flex items-center gap-2">
        <i class="fa-solid fa-plus"></i> Generate Coupon
    </a>
</div>

<div class="bg-black/30 border border-white/5 rounded-3xl overflow-hidden backdrop-blur-md">
    <table class="w-full text-left">
        <thead>
            <tr class="bg-white/5 text-[10px] font-black uppercase tracking-widest text-gray-400 border-b border-white/5">
                <th class="px-8 py-5">Code</th>
                <th class="px-8 py-5">Type</th>
                <th class="px-8 py-5">Value</th>
                <th class="px-8 py-5">Min. Order</th>
                <th class="px-8 py-5">Status</th>
                <th class="px-8 py-5">Target</th>
                <th class="px-8 py-5">Expiry</th>
                <th class="px-8 py-5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @forelse($coupons as $coupon)
            <tr class="hover:bg-white/5 transition-colors">
                <td class="px-8 py-5">
                    <span class="bg-[#E63946]/10 text-[#E63946] px-3 py-1 rounded-lg font-black text-xs border border-[#E63946]/20">
                        {{ $coupon->code }}
                    </span>
                </td>
                <td class="px-8 py-5 text-sm uppercase text-gray-400 font-bold">{{ $coupon->type }}</td>
                <td class="px-8 py-5 text-sm font-black text-white">
                    {{ $coupon->type === 'percent' ? $coupon->value . '%' : '₹' . number_format($coupon->value) }}
                </td>
                <td class="px-8 py-5 text-sm text-gray-400">₹{{ number_format($coupon->min_order_amount) }}</td>
                <td class="px-8 py-5">
                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest {{ $coupon->is_active ? 'bg-green-500/10 text-green-500' : 'bg-red-500/10 text-red-500' }}">
                        {{ $coupon->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td class="px-8 py-5 text-xs text-gray-500">
                    {{ $coupon->category ? $coupon->category->name : 'Storewide' }}
                </td>
                <td class="px-8 py-5 text-xs text-gray-500">
                    {{ $coupon->expires_at ? $coupon->expires_at->format('M d, Y') : 'Never' }}
                </td>
                <td class="px-8 py-5 text-right">
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('admin.coupons.edit', $coupon) }}" class="p-2 hover:bg-white/5 rounded-lg text-gray-400 hover:text-white transition-all"><i class="fa-solid fa-pen-to-square"></i></a>
                        <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST" onsubmit="return confirm('Delete this coupon?')" class="inline">
                            @csrf @method('DELETE')
                            <button class="p-2 hover:bg-red-500/10 rounded-lg text-gray-500 hover:text-red-500 transition-all"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-8 py-20 text-center text-gray-600 text-sm uppercase tracking-widest font-black">No coupons generated yet</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-8 border-t border-white/5">
        {{ $coupons->links() }}
    </div>
</div>
@endsection
