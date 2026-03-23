@extends('layouts.admin')

@section('title', 'Category Architecture')

@section('content')
<div class="mb-8 flex items-center justify-between">
    <div>
        <h3 class="text-white font-black uppercase tracking-widest text-lg">Product Classifications</h3>
        <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">Organize your inventory into navigable segments</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="bg-[#E63946] text-white px-8 py-3 rounded-xl font-black uppercase tracking-widest text-xs hover:bg-red-600 transition-all shadow-xl flex items-center gap-2">
        <i class="fa-solid fa-plus"></i> New segment
    </a>
</div>

<div class="bg-black/30 border border-white/5 rounded-3xl overflow-hidden backdrop-blur-md">
    <table class="w-full text-left">
        <thead>
            <tr class="bg-white/5 text-[10px] font-black uppercase tracking-widest text-gray-400 border-b border-white/5">
                <th class="px-8 py-5">Classification Name</th>
                <th class="px-8 py-5">URL Slug</th>
                <th class="px-8 py-5">Product Density</th>
                <th class="px-8 py-5 text-right">Operations</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @forelse($categories as $cat)
            <tr class="hover:bg-white/5 transition-colors">
                <td class="px-8 py-5">
                    <p class="text-sm font-black text-white uppercase tracking-tighter flex items-center gap-1.5">
                        @if($cat->parent)
                            <span class="text-gray-500 font-normal">{{ $cat->parent->name }} <i class="fa-solid fa-chevron-right text-[8px] mx-0.5 opacity-50"></i></span>
                        @endif
                        {{ $cat->name }}
                    </p>
                </td>
                <td class="px-8 py-5 text-xs text-gray-500 font-bold">/collections?category={{ $cat->slug }}</td>
                <td class="px-8 py-5 text-sm font-bold text-gray-400">{{ $cat->products_count ?? $cat->products()->count() }} SKU's</td>
                <td class="px-8 py-5 text-right">
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('admin.categories.edit', $cat) }}" class="p-2.5 bg-white/5 hover:bg-white/10 rounded-xl text-gray-400 hover:text-white transition-all"><i class="fa-solid fa-pen-to-square"></i></a>
                        <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Archive this category?')" class="inline">
                            @csrf @method('DELETE')
                            <button class="p-2.5 bg-white/5 hover:bg-red-500/10 rounded-xl text-gray-500 hover:text-red-500 transition-all"><i class="fa-solid fa-trash-can"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-8 py-20 text-center text-gray-600 text-sm uppercase tracking-widest font-black">No classifications defined</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-8 border-t border-white/5">
        {{ $categories->links() }}
    </div>
</div>
@endsection
