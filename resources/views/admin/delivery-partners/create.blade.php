@extends('layouts.admin')

@section('title', 'Onboard Carrier')

@section('content')
<div class="max-w-3xl">
    <a href="{{ route('admin.delivery-partners.index') }}" class="text-xs font-black uppercase tracking-widest text-gray-500 hover:text-white transition-all flex items-center gap-2 mb-6">
        <i class="fa-solid fa-arrow-left"></i> Back to Fleet
    </a>

    <div class="bg-black/30 border border-white/5 rounded-3xl overflow-hidden backdrop-blur-md">
        <div class="p-8 border-b border-white/5 bg-white/5 text-white">
            <h3 class="text-lg font-black uppercase tracking-widest">Network Addition</h3>
            <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">Configure technical specs for a new logistics partner</p>
        </div>

        <form action="{{ route('admin.delivery-partners.store') }}" method="POST" class="p-8 space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-1.5 md:col-span-2">
                    <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Carrier Designation (Name)</label>
                    <input type="text" name="name" required placeholder="e.g. EKart Logistics" value="{{ old('name') }}"
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                    @error('name') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-1.5 border-t border-white/5 pt-6 md:col-span-2">
                    <h4 class="text-[10px] uppercase font-black tracking-widest text-[#E63946] mb-4">API Configuration (Optional)</h4>
                </div>

                <div class="space-y-1.5">
                    <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">API Key / Token</label>
                    <input type="text" name="api_key" placeholder="e.g. EKART_69b3..." value="{{ old('api_key') }}"
                        class="w-full bg-black/50 border border-white/10 rounded-xl px-4 py-3 text-sm text-gray-300 focus:outline-none focus:border-[#E63946] font-mono">
                    @error('api_key') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-1.5">
                    <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Endpoint URL</label>
                    <input type="url" name="api_url" placeholder="https://api.ekart.com/v1" value="{{ old('api_url') }}"
                        class="w-full bg-black/50 border border-white/10 rounded-xl px-4 py-3 text-sm text-gray-300 focus:outline-none focus:border-[#E63946] font-mono">
                    @error('api_url') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-1.5 md:col-span-2 border-t border-white/5 pt-6">
                    <h4 class="text-[10px] uppercase font-black tracking-widest text-[#E63946] mb-4">Service Details</h4>
                </div>

                <div class="space-y-1.5">
                    <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Base Rate (INR)</label>
                    <input type="number" name="base_price" required placeholder="0" value="{{ old('base_price', 0) }}"
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                    @error('base_price') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-1.5">
                    <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Estimated Delivery</label>
                    <input type="text" name="estimated_days" placeholder="e.g. 3-5 Working Days" value="{{ old('estimated_days') }}"
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                    @error('estimated_days') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                </div>
                
                <div class="space-y-1.5 md:col-span-2">
                    <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Tracking URL Format Placeholder (Use {tracking_number})</label>
                    <input type="text" name="tracking_url_format" placeholder="https://ekart.com/track/{tracking_number}" value="{{ old('tracking_url_format') }}"
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946] font-mono">
                    <p class="text-[10px] text-gray-600 mt-1">If set, this will be provided to the user upon order shipping.</p>
                </div>

                <div class="md:col-span-2 pt-2">
                    <label class="flex items-center gap-3 bg-white/5 p-4 rounded-xl border border-white/10 cursor-pointer hover:bg-white/10 transition-colors">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="rounded border-white/20 bg-black/40 text-[#E63946] focus:ring-[#E63946]">
                        <span class="text-xs font-bold text-gray-300">Operational on checkout</span>
                    </label>
                </div>
            </div>

            <div class="pt-8 flex justify-end">
                <button type="submit" class="bg-[#E63946] text-white px-10 py-4 rounded-xl font-black uppercase tracking-widest text-xs hover:bg-red-600 transition-all shadow-2xl">
                    Onboard Carrier
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
