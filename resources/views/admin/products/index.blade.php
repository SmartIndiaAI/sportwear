@extends('layouts.admin')

@section('title', 'Product Catalog')

@section('content')
<div class="mb-8 flex items-center justify-between">
    <div>
        <h3 class="text-white font-black uppercase tracking-widest text-lg">Inventory Matrix</h3>
        <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">Manage product variants, stock levels, and visibility</p>
    </div>
    <a href="{{ route('admin.products.create') }}" class="bg-[#E63946] text-white px-8 py-3 rounded-xl font-black uppercase tracking-widest text-xs hover:bg-red-600 transition-all shadow-xl flex items-center gap-2">
        <i class="fa-solid fa-plus"></i> New Product
    </a>
</div>

<div class="bg-black/30 border border-white/5 rounded-3xl overflow-hidden backdrop-blur-md">
    <table class="w-full text-left">
        <thead>
            <tr class="bg-white/5 text-[10px] font-black uppercase tracking-widest text-gray-400 border-b border-white/5">
                <th class="px-8 py-5">Product Assets</th>
                <th class="px-8 py-5">Collection</th>
                <th class="px-8 py-5">Price Point</th>
                <th class="px-8 py-5">Stock</th>
                <th class="px-8 py-5">Active Status</th>
                <th class="px-8 py-5 text-right">Operations</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @forelse($products as $product)
            <tr class="hover:bg-white/5 transition-colors">
                <td class="px-8 py-5">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-white/5 p-1 border border-white/10 overflow-hidden">
                             <img src="{{ $product->primaryImage ? $product->primaryImage->url : 'https://placehold.co/100' }}" class="w-full h-full object-contain">
                        </div>
                        <div>
                            <p class="text-sm font-black text-white uppercase tracking-tighter">{{ $product->name }}</p>
                            <p class="text-[10px] text-gray-500 uppercase tracking-widest mt-0.5">ID: #{{ str_pad($product->id, 5, '0', STR_PAD_LEFT) }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-8 py-5">
                    <span class="text-[10px] font-black uppercase tracking-widest text-gray-400 border border-white/10 px-2 py-1 rounded-md bg-white/5">
                        {{ $product->category->name }}
                    </span>
                </td>
                <td class="px-8 py-5 text-sm font-black text-white">₹{{ number_format($product->price) }}</td>
                <td class="px-8 py-5">
                    <p class="text-sm font-bold {{ $product->stock < 10 ? 'text-amber-500' : 'text-gray-300' }}">{{ $product->stock }} Units</p>
                </td>
                <td class="px-8 py-5">
                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest {{ $product->is_active ? 'bg-green-500/10 text-green-500 border border-green-500/20' : 'bg-red-500/10 text-red-500 border border-red-500/20' }}">
                        {{ $product->is_active ? 'Online' : 'Hidden' }}
                    </span>
                </td>
                <td class="px-8 py-5 text-right">
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('admin.products.edit', $product) }}" class="p-2.5 bg-white/5 hover:bg-white/10 rounded-xl text-gray-400 hover:text-white transition-all"><i class="fa-solid fa-pen-to-square"></i></a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Archive this product?')" class="inline">
                            @csrf @method('DELETE')
                            <button class="p-2.5 bg-white/5 hover:bg-red-500/10 rounded-xl text-gray-500 hover:text-red-500 transition-all"><i class="fa-solid fa-trash-can"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-8 py-20 text-center text-gray-600 text-sm uppercase tracking-widest font-black">No inventory data available</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-8 border-t border-white/5">
        {{ $products->links() }}
    </div>
</div>
@endsection
