@extends('layouts.admin')

@section('title', 'Refine Segment')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('admin.categories.index') }}" class="text-xs font-black uppercase tracking-widest text-gray-500 hover:text-white transition-all flex items-center gap-2 mb-6">
        <i class="fa-solid fa-arrow-left"></i> Back to Index
    </a>

    <div class="bg-black/30 border border-white/5 rounded-3xl overflow-hidden backdrop-blur-md">
        <div class="p-8 border-b border-white/5 bg-white/5 text-white">
            <h3 class="text-lg font-black uppercase tracking-widest">Edit classification: {{ $category->name }}</h3>
            <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">Update the naming of this inventory segment</p>
        </div>

        <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
            @csrf
            @method('PUT')
            
            <div class="space-y-1.5">
                <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Classification Name</label>
                <input type="text" name="name" value="{{ $category->name }}" required
                    class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946] uppercase">
                @error('name') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-1.5 pt-2">
                <label class="text-[10px] uppercase font-black tracking-widest text-[#E63946]">Parent Category (Optional)</label>
                <select name="parent_id" class="w-full bg-black/50 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946] appearance-none">
                    <option value="">-- None (Top Level Category) --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $category->parent_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                @error('parent_id') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
            <div class="space-y-1.5 pt-2">
                <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Classification Image (Top Level Navigation)</label>
                
                @if($category->image_path)
                <div class="mb-4 relative w-32 h-32 rounded-2xl overflow-hidden border border-white/10 group/preview">
                    <img src="{{ asset($category->image_path) }}" class="w-full h-full object-cover transition-transform group-hover/preview:scale-110">
                    <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover/preview:opacity-100 transition-opacity">
                        <span class="text-[8px] font-black uppercase text-white">Current Asset</span>
                    </div>
                </div>
                @endif

                <div class="relative group/img">
                    <input type="file" name="image" class="w-full bg-black/50 border border-white/10 rounded-xl px-4 py-8 text-[10px] text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-[#E63946] file:text-white hover:file:bg-red-600 transition-all cursor-pointer">
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none opacity-20 group-hover/img:opacity-40 transition-opacity">
                        <i class="fa-solid fa-cloud-arrow-up text-3xl"></i>
                    </div>
                </div>
                <p class="text-[9px] text-gray-500 uppercase tracking-widest leading-relaxed mt-2">Replace the existing asset or upload a new one. Recommended: 500x500px.</p>
                @error('image') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-6 pt-6 border-t border-white/5">
                <div class="flex items-center gap-2 border-b border-yellow-500/20 pb-2">
                    <h4 class="text-[10px] font-black uppercase tracking-widest text-yellow-500">Category Promotion (Optional Offer)</h4>
                </div>

                <div class="space-y-4 bg-white/5 p-6 rounded-2xl border border-white/10">
                    <div class="space-y-1.5">
                        <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Offer Type</label>
                        <select name="offer_type" id="offerTypeSelector" onchange="toggleOfferFields()" 
                            class="w-full bg-black/50 border border-white/10 rounded-xl px-4 py-2 text-xs text-white focus:outline-none focus:border-yellow-500 appearance-none">
                            <option value="discount" {{ ($category->offer && $category->offer->offer_type == 'discount') ? 'selected' : '' }}>Percentage / Fixed Discount</option>
                            <option value="bundle" {{ ($category->offer && $category->offer->offer_type == 'bundle') ? 'selected' : '' }}>Quantity Bundle (e.g. 3 for 999)</option>
                        </select>
                    </div>

                    <div id="discountFields" class="{{ ($category->offer && $category->offer->offer_type == 'bundle') ? 'hidden' : '' }}">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Discount Type</label>
                                <select name="discount_type" class="w-full bg-black/50 border border-white/10 rounded-xl px-4 py-2 text-xs text-white focus:outline-none focus:border-yellow-500 appearance-none">
                                    <option value="percent" {{ ($category->offer && $category->offer->discount_type == 'percent') ? 'selected' : '' }}>Percentage (%)</option>
                                    <option value="fixed" {{ ($category->offer && $category->offer->discount_type == 'fixed') ? 'selected' : '' }}>Fixed Amount (₹)</option>
                                </select>
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Discount Value</label>
                                <input type="number" step="0.01" name="discount_value" value="{{ $category->offer ? $category->offer->discount_value : 0 }}"
                                    class="w-full bg-black/20 border border-white/10 rounded-xl px-4 py-2 text-xs text-white focus:outline-none focus:border-yellow-500">
                            </div>
                        </div>
                        <div class="space-y-1.5 mt-4">
                            <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Minimum Quantity to Trigger</label>
                            <input type="number" name="min_qty" value="{{ $category->offer ? $category->offer->min_qty : 1 }}"
                                class="w-full bg-black/20 border border-white/10 rounded-xl px-4 py-2 text-xs text-white focus:outline-none focus:border-yellow-500">
                        </div>
                    </div>

                    <div id="bundleFields" class="{{ ($category->offer && $category->offer->offer_type == 'bundle') ? '' : 'hidden' }}">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Bundle Quantity (e.g. 3)</label>
                                <input type="number" name="bundle_qty" value="{{ $category->offer ? $category->offer->bundle_qty : '' }}" placeholder="3"
                                    class="w-full bg-black/20 border border-white/10 rounded-xl px-4 py-2 text-xs text-white focus:outline-none focus:border-yellow-500">
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Bundle Price (e.g. 999)</label>
                                <input type="number" step="0.01" name="bundle_price" value="{{ $category->offer ? $category->offer->bundle_price : '' }}" placeholder="999"
                                    class="w-full bg-black/20 border border-white/10 rounded-xl px-4 py-2 text-xs text-white focus:outline-none focus:border-yellow-500">
                            </div>
                        </div>
                        <p class="text-[9px] text-gray-500 uppercase tracking-widest mt-2">Example: Buy 3 items from this category for a total of ₹999.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Offer Title</label>
                            <input type="text" name="offer_title" value="{{ $category->offer ? $category->offer->title : '' }}" placeholder="e.g. 3 for 999 Special"
                                class="w-full bg-black/20 border border-white/10 rounded-xl px-4 py-2 text-xs text-white focus:outline-none focus:border-yellow-500">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Offer Image (Banners)</label>
                            <input type="file" name="offer_image" class="w-full text-[9px] text-gray-500 file:mr-4 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-[9px] file:font-black file:bg-white/10 file:text-white hover:file:bg-white/20">
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Offer Description</label>
                        <textarea name="offer_description" rows="2" placeholder="Describe the promotion details..."
                            class="w-full bg-black/20 border border-white/10 rounded-xl px-4 py-2 text-xs text-white focus:outline-none focus:border-yellow-500">{{ $category->offer ? $category->offer->description : '' }}</textarea>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="offer_is_active" value="1" {{ ($category->offer && $category->offer->is_active) ? 'checked' : '' }} class="accent-yellow-500">
                        <span class="text-[10px] font-black uppercase tracking-widest text-gray-400">Enable this offer</span>
                    </div>
                </div>
            </div>

            <div class="pt-8 flex justify-end">
                <button type="submit" class="bg-[#E63946] text-white px-10 py-4 rounded-xl font-black uppercase tracking-widest text-xs hover:bg-red-600 transition-all shadow-2xl">
                    Save Synchronization
                </button>
            </div>
        </form>
    </div>
</div>
    <script>
        function toggleOfferFields() {
            const type = document.getElementById('offerTypeSelector').value;
            const discountFields = document.getElementById('discountFields');
            const bundleFields = document.getElementById('bundleFields');
            
            if (type === 'bundle') {
                discountFields.classList.add('hidden');
                bundleFields.classList.remove('hidden');
            } else {
                discountFields.classList.remove('hidden');
                bundleFields.classList.add('hidden');
            }
        }
        
        // Run on load to set initial state
        document.addEventListener('DOMContentLoaded', toggleOfferFields);
    </script>
@endsection
