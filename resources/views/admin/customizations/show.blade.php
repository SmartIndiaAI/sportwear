@extends('layouts.admin')

@section('title', 'Customization Details')

@section('content')
<div class="mb-8">
    <a href="{{ route('admin.customizations') }}" class="text-xs font-black uppercase tracking-widest text-gray-500 hover:text-white transition-all flex items-center gap-2 mb-4">
        <i class="fa-solid fa-arrow-left"></i> Back to Design Hub
    </a>
    <h3 class="text-white font-black uppercase tracking-widest text-lg">Customization Request #{{ $message->id }}</h3>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 space-y-8">
        {{-- Request Content --}}
        <div class="bg-black/30 border border-white/5 rounded-3xl p-8 backdrop-blur-md">
            <div class="flex items-center justify-between mb-8 pb-4 border-b border-white/5">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-violet-500 flex items-center justify-center text-white shadow-lg font-black italic">
                        {{ substr($message->name, 0, 1) }}
                    </div>
                    <div>
                        <h4 class="text-white font-bold">{{ $message->name }}</h4>
                        <p class="text-[10px] text-gray-500 uppercase tracking-widest">{{ $message->created_at->format('F d, Y • H:i') }}</p>
                    </div>
                </div>
                <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest bg-violet-500/10 text-violet-500 border border-violet-500/20">
                    Customization
                </span>
            </div>

            <div class="space-y-6">
                @if($message->subject)
                <div>
                    <p class="text-[10px] font-black uppercase tracking-widest text-gray-500 mb-2">Sport / Concept</p>
                    <p class="text-white font-bold text-lg">{{ $message->subject }}</p>
                </div>
                @endif

                <div>
                    <p class="text-[10px] font-black uppercase tracking-widest text-gray-500 mb-2">Request Details</p>
                    <div class="bg-white/5 p-6 rounded-2xl border border-white/5 text-gray-300 leading-relaxed whitespace-pre-line">{{ $message->message }}</div>
                </div>

                {{-- Design File with Preview & Download --}}
                @if($message->design_file)
                @php
                    $designPath = $message->design_file;
                    if (!str_starts_with($designPath, 'http') && !str_starts_with($designPath, 'storage/')) {
                        $designPath = 'storage/' . $designPath;
                    }
                    $ext = strtolower(pathinfo($designPath, PATHINFO_EXTENSION));
                @endphp
                <div class="space-y-4">
                    <p class="text-[10px] font-black uppercase tracking-widest text-gray-500 mb-2">Attached Design File</p>
                    
                    {{-- Inline Preview for images --}}
                    @if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg']))
                    <div class="bg-white/5 p-4 rounded-2xl border border-white/5 overflow-hidden">
                        <img src="{{ asset($designPath) }}" alt="Design Preview" class="max-w-full max-h-[400px] rounded-xl mx-auto object-contain">
                    </div>
                    @endif

                    {{-- Inline Preview for PDFs --}}
                    @if($ext === 'pdf')
                    <div class="bg-white/5 p-2 rounded-2xl border border-white/5 overflow-hidden">
                        <iframe src="{{ asset($designPath) }}" class="w-full h-[500px] rounded-xl bg-white"></iframe>
                    </div>
                    @endif

                    <div class="flex flex-wrap gap-4">
                        {{-- Preview Button --}}
                        <a href="{{ asset($designPath) }}" target="_blank" class="flex-1 min-w-[200px] flex items-center gap-4 p-5 bg-violet-500/10 border border-violet-500/30 rounded-3xl text-violet-400 hover:bg-violet-500/20 transition-all group">
                            <div class="w-12 h-12 rounded-2xl bg-violet-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                                <i class="fa-solid fa-eye text-xl"></i>
                            </div>
                            <div>
                                <p class="text-xs font-black uppercase tracking-widest">Full Preview</p>
                                <p class="text-[9px] mt-1 opacity-60 uppercase font-bold tracking-tight">Open in new tab</p>
                            </div>
                        </a>

                        {{-- Download Button --}}
                        <a href="{{ asset($designPath) }}" download class="flex-1 min-w-[200px] flex items-center gap-4 p-5 bg-emerald-500/10 border border-emerald-500/30 rounded-3xl text-emerald-400 hover:bg-emerald-500/20 transition-all group">
                            <div class="w-12 h-12 rounded-2xl bg-emerald-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                                <i class="fa-solid fa-download text-xl"></i>
                            </div>
                            <div>
                                <p class="text-xs font-black uppercase tracking-widest">Direct Download</p>
                                <p class="text-[9px] mt-1 opacity-60 uppercase font-bold tracking-tight">Save to your device</p>
                            </div>
                        </a>
                    </div>
                </div>
                @else
                <div>
                    <p class="text-[10px] font-black uppercase tracking-widest text-gray-500 mb-2">Attached Design File</p>
                    <div class="bg-white/5 p-6 rounded-2xl border border-white/5 text-center">
                        <i class="fa-solid fa-file-circle-xmark text-3xl text-gray-600 mb-2"></i>
                        <p class="text-gray-500 text-xs uppercase font-bold tracking-widest">No design file uploaded</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="space-y-8">
        {{-- Contact Card --}}
        <div class="bg-black/30 border border-white/5 rounded-3xl p-8 backdrop-blur-md">
            <h4 class="text-[10px] font-black uppercase tracking-widest text-gray-500 mb-6 flex items-center gap-2">
                <i class="fa-solid fa-address-card text-violet-500"></i> Client Information
            </h4>
            
            <div class="space-y-4">
                <div class="flex items-center gap-4">
                    <div class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center text-gray-400 text-xs">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <div>
                        <p class="text-[9px] font-black uppercase tracking-widest text-gray-600">Email</p>
                        <p class="text-sm text-white font-bold">{{ $message->email }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center text-gray-400 text-xs">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                    <div>
                        <p class="text-[9px] font-black uppercase tracking-widest text-gray-600">Phone</p>
                        <p class="text-sm text-white font-bold">{{ $message->phone ?? 'Not provided' }}</p>
                    </div>
                </div>

                <div class="pt-6 border-t border-white/5 space-y-3">
                    <a href="mailto:{{ $message->email }}" class="w-full flex items-center justify-center gap-2 bg-white/5 hover:bg-white/10 text-white py-3 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all">
                        <i class="fa-solid fa-reply"></i> Reply by Email
                    </a>
                    @if($message->phone)
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $message->phone) }}" target="_blank" class="w-full flex items-center justify-center gap-2 bg-green-500/10 hover:bg-green-500/20 text-green-500 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all">
                        <i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
