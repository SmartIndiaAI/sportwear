@extends('layouts.admin')

@section('title', 'Logistics Network')

@section('content')
<div class="mb-8 flex items-center justify-between">
    <div>
        <h3 class="text-white font-black uppercase tracking-widest text-lg">Delivery Partners</h3>
        <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">Configure shipping carriers and rates</p>
    </div>
    <a href="{{ route('admin.delivery-partners.create') }}" class="bg-[#E63946] text-white px-8 py-3 rounded-xl font-black uppercase tracking-widest text-xs hover:bg-red-600 transition-all shadow-xl flex items-center gap-2">
        <i class="fa-solid fa-plus"></i> New Carrier
    </a>
</div>

<div class="bg-black/30 border border-white/5 rounded-3xl overflow-hidden backdrop-blur-md">
    <table class="w-full text-left">
        <thead>
            <tr class="bg-white/5 text-[10px] font-black uppercase tracking-widest text-gray-400 border-b border-white/5">
                <th class="px-8 py-5">Carrier Name</th>
                <th class="px-8 py-5">Integration</th>
                <th class="px-8 py-5">Base Rate (INR)</th>
                <th class="px-8 py-5">Est. Delivery</th>
                <th class="px-8 py-5 text-right">Operations</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @forelse($partners as $partner)
            <tr class="hover:bg-white/5 transition-colors">
                <td class="px-8 py-5">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-2 rounded-full {{ $partner->is_active ? 'bg-green-500' : 'bg-red-500' }}"></div>
                        <p class="text-sm font-black text-white uppercase tracking-tighter">{{ $partner->name }}</p>
                    </div>
                </td>
                <td class="px-8 py-5">
                    @if($partner->api_key)
                        <span class="px-3 py-1 bg-green-500/10 text-green-400 text-[10px] font-bold uppercase tracking-widest rounded-lg border border-green-500/20">API Connected</span>
                    @else
                        <span class="px-3 py-1 bg-gray-500/10 text-gray-400 text-[10px] font-bold uppercase tracking-widest rounded-lg border border-gray-500/20">Manual</span>
                    @endif
                </td>
                <td class="px-8 py-5 text-sm font-bold text-gray-400">₹{{ number_format($partner->base_price) }}</td>
                <td class="px-8 py-5 text-xs font-bold text-gray-300">{{ $partner->estimated_days ?? 'N/A' }}</td>
                <td class="px-8 py-5 text-right">
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('admin.delivery-partners.edit', $partner) }}" class="p-2.5 bg-white/5 hover:bg-white/10 rounded-xl text-gray-400 hover:text-white transition-all"><i class="fa-solid fa-pen-to-square"></i></a>
                        <form action="{{ route('admin.delivery-partners.destroy', $partner) }}" method="POST" onsubmit="return confirm('Remove this carrier?')" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2.5 bg-white/5 hover:bg-red-500/10 rounded-xl text-gray-500 hover:text-red-500 transition-all"><i class="fa-solid fa-trash-can"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-8 py-20 text-center text-gray-600 text-sm uppercase tracking-widest font-black">No carriers configured</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($partners->hasPages())
    <div class="p-8 border-t border-white/5">
        {{ $partners->links() }}
    </div>
    @endif
</div>
@endsection
