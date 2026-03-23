@extends('layouts.admin')

@section('title', 'Generate Coupon')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('admin.coupons.index') }}" class="text-xs font-black uppercase tracking-widest text-gray-500 hover:text-white transition-all flex items-center gap-2 mb-6">
        <i class="fa-solid fa-arrow-left"></i> Back to Index
    </a>

    <div class="bg-black/30 border border-white/5 rounded-3xl overflow-hidden backdrop-blur-md">
        <div class="p-8 border-b border-white/5 bg-white/5">
            <h3 class="text-lg font-black uppercase tracking-widest text-white">Coupon Creator</h3>
            <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">Configure discount parameters and validity</p>
        </div>

        <form action="{{ route('admin.coupons.store') }}" method="POST" class="p-8 space-y-6">
            @csrf
            
            <div class="space-y-1.5">
                <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Coupon Code</label>
                <input type="text" name="code" required placeholder="e.g. SUMMER50"
                    class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946] uppercase">
                @error('code') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-1.5">
                <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Target Category (Optional)</label>
                <select name="category_id" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                    <option value="" class="bg-[#0b0d17]">All Categories (Storewide)</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" class="bg-[#0b0d17]">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div class="space-y-1.5">
                    <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Discount Type</label>
                    <select name="type" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                        <option value="fixed" class="bg-[#0b0d17]">Fixed Amount (₹)</option>
                        <option value="percent" class="bg-[#0b0d17]">Percentage (%)</option>
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Discount Value</label>
                    <input type="number" step="0.01" name="value" required
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div class="space-y-1.5">
                    <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Min. Order Amount (₹)</label>
                    <input type="number" step="0.01" name="min_order_amount" value="0"
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                </div>
                <div class="space-y-1.5">
                    <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Total Quantity</label>
                    <input type="number" name="quantity" value="-1" required
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                    <p class="text-[9px] text-gray-500 uppercase mt-1">Set to -1 for unlimited usage</p>
                </div>
            </div>

            <div class="space-y-1.5">
                <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Expiry Date</label>
                <input type="date" name="expires_at"
                    class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
            </div>

            <div class="pt-8 flex justify-end">
                <button type="submit" class="bg-[#E63946] text-white px-10 py-4 rounded-xl font-black uppercase tracking-widest text-xs hover:bg-red-600 transition-all shadow-2xl">
                    Deploy Coupon
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
