@extends('layouts.admin')

@section('title', 'Engineer New Product')

@section('content')
<div class="max-w-4xl">
    <a href="{{ route('admin.products.index') }}" class="text-xs font-black uppercase tracking-widest text-gray-500 hover:text-white transition-all flex items-center gap-2 mb-6">
        <i class="fa-solid fa-arrow-left"></i> Back to Catalog
    </a>

    <div class="bg-black/30 border border-white/5 rounded-3xl overflow-hidden backdrop-blur-md text-white">
        <div class="p-8 border-b border-white/5 bg-white/5">
            <h3 class="text-lg font-black uppercase tracking-widest">Inventory Addition</h3>
            <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">Configure technical specs and visual assets for a new SKU</p>
        </div>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-8">
            @csrf

            @if($errors->any())
            <div class="bg-red-500/10 border border-red-500/30 rounded-2xl p-6">
                <h4 class="text-xs font-black uppercase tracking-widest text-red-400 mb-3"><i class="fa-solid fa-triangle-exclamation mr-2"></i>Validation Errors</h4>
                <ul class="space-y-1">
                    @foreach($errors->all() as $error)
                    <li class="text-xs text-red-300">• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                {{-- Basic Info --}}
                <div class="space-y-6">
                    <div class="space-y-1.5">
                        <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Product Designation</label>
                        <input type="text" name="name" required placeholder="e.g. ELITE PERFORMANCE JERSEY"
                            class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946] uppercase">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="text-[10px] uppercase font-black tracking-widest text-[#E63946]">Main Category</label>
                            <select id="main_category" onchange="filterSubCategories(this.value)" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                                <option value="" class="bg-[#0b0d17]">Select Main Category</option>
                                @foreach($categories->whereNull('parent_id') as $cat)
                                    <option value="{{ $cat->id }}" class="bg-[#0b0d17]">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Sub Category</label>
                            <select name="category_id" id="sub_category" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                                <option value="" class="bg-[#0b0d17]">Select Sub Category</option>
                                @foreach($categories->whereNotNull('parent_id') as $sub)
                                    <option value="{{ $sub->id }}" data-parent="{{ $sub->parent_id }}" class="bg-[#0b0d17] hidden sub-opt">{{ $sub->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1">
                        <div class="space-y-1.5">
                            <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Price (INR)</label>
                            <input type="number" name="price" required 
                                class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                        </div>
                    </div>
                </div>

                {{-- Description, Flags & Sizes --}}
                <div class="space-y-6">
                    <div class="space-y-1.5">
                        <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Technical Description</label>
                        <textarea name="description" rows="5" placeholder="Fabric details, fit, and style guide..."
                            class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">{{ old('description') }}</textarea>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Visual Asset (Primary Image)</label>
                        <div class="mt-2">
                            <input type="file" name="primary_image" required
                                class="text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:uppercase file:tracking-widest file:bg-white/5 file:text-white hover:file:bg-white/10">
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Available Sizes</label>
                        <div class="grid grid-cols-5 gap-2 mt-2">
                            @foreach($sizes as $size)
                            <label class="flex flex-col items-center gap-2 p-3 bg-white/5 border border-white/10 rounded-xl cursor-pointer hover:bg-white/10 transition-all group">
                                <input type="checkbox" name="sizes[]" value="{{ $size }}" checked
                                    class="w-4 h-4 rounded border-white/10 bg-black/20 text-[#E63946] focus:ring-0">
                                <span class="text-[10px] font-black uppercase tracking-widest text-gray-400 group-hover:text-white">{{ $size }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Color & Image Variants (Optional) --}}
                    <div class="space-y-4 pt-4 border-t border-white/5">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" id="enableColors" onchange="toggleColorSection()" class="sr-only peer">
                                    <div class="w-9 h-5 bg-white/10 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-gray-400 after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#E63946] peer-checked:after:bg-white"></div>
                                </label>
                                <h4 class="text-[10px] font-black uppercase tracking-widest text-gray-400">Color Variations & Galleries <span class="text-gray-600">(Optional)</span></h4>
                            </div>
                            <button type="button" onclick="addColorRow()" id="addColorBtn" class="text-[10px] bg-white/10 hover:bg-white/20 px-3 py-1 rounded-full border border-white/10 transition-all font-black uppercase tracking-widest hidden">
                                + Add Color
                            </button>
                        </div>
                        
                        <p class="text-[9px] text-gray-600 uppercase tracking-widest" id="colorHint">Leave disabled for standard/single-color products</p>
                        
                        <div id="colorContainer" class="space-y-4 hidden">
                            {{-- Color rows will be added dynamically --}}
                        </div>
                    </div>

                    {{-- Merchandising Flags --}}
                    <div class="space-y-4 pt-4 border-t border-white/5">
                        <h4 class="text-[10px] font-black uppercase tracking-widest text-[#E63946]">Promotion & Status</h4>
                        <div class="grid grid-cols-2 gap-4">
                            <label class="flex items-center gap-3 bg-white/5 p-4 rounded-xl border border-white/10 cursor-pointer hover:bg-white/10 transition-colors">
                                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="rounded border-white/20 bg-black/40 text-[#E63946] focus:ring-[#E63946]">
                                <span class="text-xs font-bold text-gray-300">Featured Product</span>
                            </label>
                            <label class="flex items-center gap-3 bg-white/5 p-4 rounded-xl border border-white/10 cursor-pointer hover:bg-white/10 transition-colors">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="rounded border-white/20 bg-black/40 text-green-500 focus:ring-green-500">
                                <span class="text-xs font-bold text-gray-300">Live Status</span>
                            </label>
                            <label class="flex items-center gap-3 bg-white/5 p-4 rounded-xl border border-white/10 cursor-pointer hover:bg-white/10 transition-colors">
                                <input type="checkbox" name="is_new_arrival" value="1" {{ old('is_new_arrival') ? 'checked' : '' }} class="rounded border-white/20 bg-black/40 text-blue-500 focus:ring-blue-500">
                                <span class="text-xs font-bold text-gray-300">New Arrival</span>
                            </label>
                            <label class="flex items-center gap-3 bg-white/5 p-4 rounded-xl border border-white/10 cursor-pointer hover:bg-white/10 transition-colors">
                                <input type="checkbox" name="is_best_seller" value="1" {{ old('is_best_seller') ? 'checked' : '' }} class="rounded border-white/20 bg-black/40 text-yellow-500 focus:ring-yellow-500">
                                <span class="text-xs font-bold text-gray-300">Best Seller</span>
                            </label>
                            <label class="flex items-center gap-3 bg-white/5 p-4 rounded-xl border border-white/10 cursor-pointer hover:bg-white/10 transition-colors">
                                <input type="checkbox" name="has_customization" value="1" {{ old('has_customization') ? 'checked' : '' }} class="rounded border-white/20 bg-black/40 text-purple-500 focus:ring-purple-500">
                                <span class="text-xs font-bold text-gray-300">Customization</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-8 border-t border-white/5 flex justify-end">
                <button type="submit" class="bg-[#E63946] text-white px-10 py-4 rounded-xl font-black uppercase tracking-widest text-xs hover:bg-red-600 transition-all shadow-2xl">
                    Deploy to Catalog
                </button>
            </div>
        </form>
    </div>
</div>
    <script>
        let colorCount = 0;

        function toggleColorSection() {
            const enabled = document.getElementById('enableColors').checked;
            const container = document.getElementById('colorContainer');
            const addBtn = document.getElementById('addColorBtn');
            const hint = document.getElementById('colorHint');
            
            if (enabled) {
                container.classList.remove('hidden');
                addBtn.classList.remove('hidden');
                hint.classList.add('hidden');
                if (container.children.length === 0) {
                    addColorRow();
                }
            } else {
                container.classList.add('hidden');
                addBtn.classList.add('hidden');
                hint.classList.remove('hidden');
                container.innerHTML = '';
                colorCount = 0;
            }
        }

        function addColorRow() {
            const container = document.getElementById('colorContainer');
            const row = document.createElement('div');
            row.className = 'color-row bg-white/5 p-4 rounded-2xl border border-white/10 space-y-4 relative';
            row.innerHTML = `
                <button type="button" onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-gray-500 hover:text-white transition-colors">
                    <i class="fa-solid fa-times text-xs"></i>
                </button>
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-[8px] uppercase font-black tracking-widest text-gray-400">Color Palette</label>
                        <div class="flex gap-2">
                            <input type="color" name="variation_colors[]" value="#E63946" class="w-10 h-10 rounded-lg bg-transparent border-none cursor-pointer">
                            <input type="text" name="variation_color_names[]" placeholder="Color Name (e.g. Home Red)" required class="flex-1 bg-black/20 border border-white/10 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-[#E63946]">
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[8px] uppercase font-black tracking-widest text-gray-400">Color Assets (Multiple Images)</label>
                        <input type="file" name="variation_images[${colorCount}][]" multiple class="text-[10px] text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-[8px] file:font-black file:uppercase file:bg-white/10 file:text-white hover:file:bg-white/20">
                    </div>
                </div>
            `;
            container.appendChild(row);
            colorCount++;
        }

        function filterSubCategories(parentId) {
            const subSelect = document.getElementById('sub_category');
            const options = subSelect.querySelectorAll('.sub-opt');
            
            subSelect.value = "";
            options.forEach(opt => {
                if (opt.getAttribute('data-parent') === parentId) {
                    opt.classList.remove('hidden');
                } else {
                    opt.classList.add('hidden');
                }
            });
        }
    </script>
@endsection
