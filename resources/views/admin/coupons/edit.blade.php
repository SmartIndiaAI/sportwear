@extends('layouts.admin')

@section('title', 'Modify Coupon')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('admin.coupons.index') }}" class="text-xs font-black uppercase tracking-widest text-gray-500 hover:text-white transition-all flex items-center gap-2 mb-6">
        <i class="fa-solid fa-arrow-left"></i> Back to Index
    </a>

    <div class="bg-black/30 border border-white/5 rounded-3xl overflow-hidden backdrop-blur-md">
        <div class="p-8 border-b border-white/5 bg-white/5 text-white">
            <h3 class="text-lg font-black uppercase tracking-widest">Edit Voucher: {{ $coupon->code }}</h3>
            <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">Update discount conditions or deactivate code</p>
        </div>

        <form action="{{ route('admin.coupons.update', $coupon) }}" method="POST" class="p-8 space-y-6">
            @csrf
            @method('PUT')
            
            <div class="space-y-1.5">
                <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Coupon Code</label>
                <input type="text" name="code" value="{{ $coupon->code }}" required
                    class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946] uppercase">
                @error('code') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-1.5">
                <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Target Category (Optional)</label>
                <select name="category_id" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                    <option value="" class="bg-[#0b0d17]">All Categories (Storewide)</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $coupon->category_id == $cat->id ? 'selected' : '' }} class="bg-[#0b0d17]">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div class="space-y-1.5">
                    <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Discount Type</label>
                    <select name="type" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                        <option value="fixed" {{ $coupon->type === 'fixed' ? 'selected' : '' }} class="bg-[#0b0d17]">Fixed Amount (₹)</option>
                        <option value="percent" {{ $coupon->type === 'percent' ? 'selected' : '' }} class="bg-[#0b0d17]">Percentage (%)</option>
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Discount Value</label>
                    <input type="number" step="0.01" name="value" value="{{ $coupon->value }}" required
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div class="space-y-1.5">
                    <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Min. Order Amount (₹)</label>
                    <input type="number" step="0.01" name="min_order_amount" value="{{ $coupon->min_order_amount }}"
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                </div>
                <div class="space-y-1.5">
                    <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Total Quantity</label>
                    <input type="number" name="quantity" value="{{ $coupon->quantity }}" required
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                    <p class="text-[9px] text-gray-500 uppercase mt-1">Set to -1 for unlimited usage (Current usages: {{ $coupon->used_count }})</p>
                </div>
            </div>

            <div class="space-y-1.5">
                <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Expiry Date</label>
                <input type="date" name="expires_at" value="{{ $coupon->expires_at ? $coupon->expires_at->format('Y-m-d') : '' }}"
                    class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
            </div>

            <div class="space-y-1.5">
                <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Status</label>
                <select name="is_active" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                    <option value="1" {{ $coupon->is_active ? 'selected' : '' }} class="bg-[#0b0d17]">Active</option>
                    <option value="0" {{ !$coupon->is_active ? 'selected' : '' }} class="bg-[#0b0d17]">Disabled</option>
                </select>
            </div>

            <div class="pt-8 flex justify-end">
                <button type="submit" class="bg-[#E63946] text-white px-10 py-4 rounded-xl font-black uppercase tracking-widest text-xs hover:bg-red-600 transition-all shadow-2xl">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
