@extends('layouts.admin')

@section('title', 'Marketing Banners')

@section('content')
<div class="mb-8 flex items-center justify-between">
    <div>
        <h3 class="text-white font-black uppercase tracking-widest text-lg">Promotional Offers</h3>
        <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">Control visibility of seasonal banners and offer alerts</p>
    </div>
    <a href="{{ route('admin.offers.create') }}" class="bg-[#E63946] text-white px-8 py-3 rounded-xl font-black uppercase tracking-widest text-xs hover:bg-red-600 transition-all shadow-xl flex items-center gap-2">
        <i class="fa-solid fa-plus"></i> New Banner
    </a>
</div>

<div class="bg-black/30 border border-white/5 rounded-3xl overflow-hidden backdrop-blur-md">
    <table class="w-full text-left">
        <thead>
            <tr class="bg-white/5 text-[10px] font-black uppercase tracking-widest text-gray-400 border-b border-white/5">
                <th class="px-8 py-5">Visual Asset</th>
                <th class="px-8 py-5">Offer Headline</th>
                <th class="px-8 py-5">Status</th>
                <th class="px-8 py-5">Target</th>
                <th class="px-8 py-5">Date Created</th>
                <th class="px-8 py-5 text-right">Operations</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @forelse($offers as $offer)
            <tr class="hover:bg-white/5 transition-colors">
                <td class="px-8 py-5">
                    <div class="w-24 h-12 rounded-lg bg-white/5 border border-white/10 overflow-hidden">
                        @if($offer->image_path)
                            <img src="{{ asset($offer->image_path) }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-[8px] text-gray-600 uppercase font-black">No Image</div>
                        @endif
                    </div>
                </td>
                <td class="px-8 py-5">
                    <p class="text-sm font-black text-white uppercase tracking-tighter">{{ $offer->title }}</p>
                    <p class="text-[10px] text-gray-500 mt-1 line-clamp-1 italic">"{{ $offer->description }}"</p>
                </td>
                <td class="px-8 py-5">
                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest {{ $offer->is_active ? 'bg-green-500/10 text-green-500 border border-green-500/20' : 'bg-red-500/10 text-red-500 border border-red-500/20' }}">
                        {{ $offer->is_active ? 'Live' : 'Draft' }}
                    </span>
                </td>
                <td class="px-8 py-5 text-[10px] text-gray-500 font-bold uppercase tracking-widest">
                    {{ $offer->category ? $offer->category->name : 'General Promo' }}
                </td>
                <td class="px-8 py-5 text-[10px] text-gray-500 font-bold uppercase tracking-widest">{{ $offer->created_at->format('M d, Y') }}</td>
                <td class="px-8 py-5 text-right">
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('admin.offers.edit', $offer) }}" class="p-2.5 bg-white/5 hover:bg-white/10 rounded-xl text-gray-400 hover:text-white transition-all"><i class="fa-solid fa-pen-to-square"></i></a>
                        <form action="{{ route('admin.offers.destroy', $offer) }}" method="POST" onsubmit="return confirm('Delete this banner?')" class="inline">
                            @csrf @method('DELETE')
                            <button class="p-2.5 bg-white/5 hover:bg-red-500/10 rounded-xl text-gray-500 hover:text-red-500 transition-all"><i class="fa-solid fa-trash-can"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-8 py-20 text-center text-gray-600 text-sm uppercase tracking-widest font-black">No marketing assets deployed</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-8 border-t border-white/5">
        {{ $offers->links() }}
    </div>
</div>
@endsection
