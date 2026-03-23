@extends('layouts.admin')

@section('title', 'Refine Asset')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('admin.offers.index') }}" class="text-xs font-black uppercase tracking-widest text-gray-500 hover:text-white transition-all flex items-center gap-2 mb-6">
        <i class="fa-solid fa-arrow-left"></i> Back to Hub
    </a>

    <div class="bg-black/30 border border-white/5 rounded-3xl overflow-hidden backdrop-blur-md">
        <div class="p-8 border-b border-white/5 bg-white/5 text-white">
            <h3 class="text-lg font-black uppercase tracking-widest">Update Banner: {{ $offer->title }}</h3>
            <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">Modify promotional details or swap visuals</p>
        </div>

        <form action="{{ route('admin.offers.update', $offer) }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
            @csrf
            @method('PUT')
            
            <div class="space-y-1.5">
                <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Offer Headline</label>
                <input type="text" name="title" value="{{ $offer->title }}" required
                    class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946] uppercase">
            </div>

            <div class="space-y-1.5">
                <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Target Category (Optional)</label>
                <select name="category_id" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                    <option value="" class="bg-[#0b0d17]">All Categories (General Promo)</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $offer->category_id == $cat->id ? 'selected' : '' }} class="bg-[#0b0d17]">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="space-y-1.5">
                <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Sub-headline / Details</label>
                <textarea name="description" rows="3"
                    class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">{{ $offer->description }}</textarea>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div class="space-y-1.5">
                    <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Min. Quantity</label>
                    <input type="number" name="min_qty" value="{{ $offer->min_qty ?? 1 }}" min="1" required
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                </div>
                <div class="space-y-1.5">
                    <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Discount Type</label>
                    <select name="discount_type" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                        <option value="percent" {{ $offer->discount_type == 'percent' ? 'selected' : '' }} class="bg-[#0b0d17]">Percentage (%)</option>
                        <option value="fixed" {{ $offer->discount_type == 'fixed' ? 'selected' : '' }} class="bg-[#0b0d17]">Fixed Amount (₹)</option>
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Discount Value</label>
                    <input type="number" step="0.01" name="discount_value" value="{{ $offer->discount_value ?? 0 }}" min="0" required
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                </div>
            </div>

            <div class="space-y-1.5">
                <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Visual Asset (Banner Image)</label>
                @if($offer->image_path)
                    <div class="mb-4 w-32 h-16 rounded-lg bg-white/5 border border-white/10 overflow-hidden">
                        <img src="{{ asset($offer->image_path) }}" class="w-full h-full object-cover">
                    </div>
                @endif
                <div>
                    <input type="file" name="image" class="text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:uppercase file:tracking-widest file:bg-white/5 file:text-white hover:file:bg-white/10">
                </div>
            </div>

            <div class="space-y-1.5">
                <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Deployment Status</label>
                <select name="is_active" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                    <option value="1" {{ $offer->is_active ? 'selected' : '' }} class="bg-[#0b0d17]">Live (Active)</option>
                    <option value="0" {{ !$offer->is_active ? 'selected' : '' }} class="bg-[#0b0d17]">Draft (Hidden)</option>
                </select>
            </div>

            <div class="pt-8 flex justify-end">
                <button type="submit" class="bg-[#E63946] text-white px-10 py-4 rounded-xl font-black uppercase tracking-widest text-xs hover:bg-red-600 transition-all shadow-2xl">
                    Update Asset
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
