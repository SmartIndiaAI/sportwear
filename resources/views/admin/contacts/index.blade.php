@extends('layouts.admin')

@section('title', 'Customer Inquiries & Feedback')

@section('content')
<div class="mb-8">
    <h3 class="text-white font-black uppercase tracking-widest text-lg">Support Helpdesk</h3>
    <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">Review contact form submissions and design requests</p>
</div>

<div class="bg-black/30 border border-white/5 rounded-3xl overflow-hidden backdrop-blur-md">
    <table class="w-full text-left">
        <thead>
            <tr class="bg-white/5 text-[10px] font-black uppercase tracking-widest text-gray-400 border-b border-white/5">
                <th class="px-8 py-5">Sender</th>
                <th class="px-8 py-5">Contact Details</th>
                <th class="px-8 py-5">Subject/Type</th>
                <th class="px-8 py-5">Date</th>
                <th class="px-8 py-5">Status</th>
                <th class="px-8 py-5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @forelse($messages as $msg)
            <tr class="hover:bg-white/5 transition-colors {{ !$msg->is_read ? 'bg-blue-500/5' : 'opacity-60' }}">
                <td class="px-8 py-5">
                    <p class="text-sm font-black text-white uppercase">{{ $msg->name }}</p>
                </td>
                <td class="px-8 py-5">
                    <p class="text-[10px] text-gray-300">{{ $msg->email }}</p>
                    <p class="text-[10px] text-gray-500">{{ $msg->phone }}</p>
                </td>
                <td class="px-8 py-5">
                    <span class="text-[10px] font-black uppercase tracking-widest {{ $msg->type === 'customization' ? 'text-violet-500' : 'text-blue-500' }}">
                        {{ $msg->subject ?? $msg->type }}
                    </span>
                </td>
                <td class="px-8 py-5 text-[10px] text-gray-500 font-bold uppercase">{{ $msg->created_at->format('M d, Y H:i') }}</td>
                <td class="px-8 py-5">
                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest {{ !$msg->is_read ? 'bg-blue-500/10 text-blue-500' : 'bg-gray-500/10 text-gray-500' }}">
                        {{ !$msg->is_read ? 'New' : 'Read' }}
                    </span>
                </td>
                <td class="px-8 py-5 text-right">
                    <a href="{{ route('admin.contacts.show', $msg->id) }}" class="bg-white/5 hover:bg-white/10 text-white px-5 py-2.5 rounded-xl text-[10px] uppercase font-black tracking-widest transition-all">
                        Open Ticket
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-8 py-20 text-center text-gray-600 text-sm uppercase tracking-widest font-black">Inbox is empty</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-8 border-t border-white/5">
        {{ $messages->links() }}
    </div>
</div>
@endsection
