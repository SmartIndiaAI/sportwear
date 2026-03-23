@extends('layouts.admin')

@section('title', 'Custom Design Requests')

@section('content')
<div class="mb-8">
    <h3 class="text-white font-black uppercase tracking-widest text-lg">Design Hub</h3>
    <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">Manage unique jersey and teamwear customization requests</p>
</div>

<div class="bg-black/30 border border-white/5 rounded-3xl overflow-hidden backdrop-blur-md">
    <table class="w-full text-left">
        <thead>
            <tr class="bg-white/5 text-[10px] font-black uppercase tracking-widest text-gray-400 border-b border-white/5">
                <th class="px-8 py-5">Client</th>
                <th class="px-8 py-5">Sport / Concept</th>
                <th class="px-8 py-5">Design File</th>
                <th class="px-8 py-5">Submission Date</th>
                <th class="px-8 py-5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @forelse($messages as $msg)
            <tr class="hover:bg-white/5 transition-colors {{ !$msg->is_read ? 'bg-violet-500/5' : 'opacity-60' }}">
                <td class="px-8 py-5">
                    <p class="text-sm font-black text-white uppercase">{{ $msg->name }}</p>
                    <p class="text-[10px] text-gray-500">{{ $msg->email }}</p>
                </td>
                <td class="px-8 py-5">
                    <p class="text-xs text-gray-300 font-bold uppercase">{{ $msg->subject ?? 'Custom Gear' }}</p>
                    <p class="text-[10px] text-gray-500 italic mt-1 line-clamp-1">"{{ $msg->message }}"</p>
                </td>
                <td class="px-8 py-5">
                    @if($msg->design_file)
                        @php
                            $dPath = $msg->design_file;
                            if (!str_starts_with($dPath, 'http') && !str_starts_with($dPath, 'storage/')) {
                                $dPath = 'storage/' . $dPath;
                            }
                        @endphp
                        <a href="{{ asset($dPath) }}" target="_blank" class="text-violet-400 hover:text-white transition-colors flex items-center gap-2 text-[10px] font-black uppercase tracking-widest">
                            <i class="fa-solid fa-file-image text-sm"></i> View File
                        </a>
                    @else
                        <span class="text-gray-600 text-[10px] uppercase font-bold tracking-widest">No File</span>
                    @endif
                </td>
                <td class="px-8 py-5 text-[10px] text-gray-500 font-bold uppercase tracking-widest">{{ $msg->created_at->format('M d, Y') }}</td>
                <td class="px-8 py-5 text-right">
                    <a href="{{ route('admin.customizations.show', $msg->id) }}" class="bg-violet-500/10 hover:bg-violet-500/20 text-violet-400 px-5 py-2.5 rounded-xl text-[10px] uppercase font-black tracking-widest transition-all inline-block border border-violet-500/20">
                        Review Specs
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-8 py-20 text-center text-gray-600 text-sm uppercase tracking-widest font-black">No design requests yet</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-8 border-t border-white/5">
        {{ $messages->links() }}
    </div>
</div>
@endsection
