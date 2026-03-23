<x-front-layout>

    <div class="bg-black text-white py-12 px-12">
        <div class="max-w-7xl mx-auto">
            <span class="text-[#E63946] text-xs font-black uppercase tracking-[0.4em] mb-3 block">Ekart Logistics</span>
            <h1 class="text-5xl font-black uppercase tracking-tighter">Track Your Order</h1>
            <p class="text-gray-400 mt-2">Enter your AWB / Tracking Number below</p>
        </div>
    </div>

    <div class="bg-gray-50 min-h-screen py-16 px-12">
        <div class="max-w-4xl mx-auto">

            {{-- SEARCH BOX --}}
            <form action="{{ route('track.order.submit') }}" method="POST" class="bg-white rounded-2xl p-8 border border-gray-200 shadow-lg mb-10">
                @csrf
                <label class="text-[10px] font-black uppercase tracking-widest text-gray-500 block mb-2">AWB / Tracking Number</label>
                <div class="flex gap-4">
                    <input type="text" name="awb" value="{{ $awb ?? old('awb') }}" required
                           placeholder="Enter tracking number e.g. 1234567890"
                           class="flex-1 border-2 border-black rounded-xl px-5 py-4 text-sm font-bold focus:outline-none focus:ring-2 focus:ring-black placeholder-gray-300">
                    <button type="submit" class="bg-black text-white px-8 py-4 rounded-xl font-black uppercase tracking-widest text-sm hover:bg-[#E63946] transition-colors whitespace-nowrap">
                        <i class="fa-solid fa-magnifying-glass mr-2"></i> Track
                    </button>
                </div>
                <p class="text-xs text-gray-400 mt-3">You can find your AWB number in your order confirmation email or SMS.</p>
            </form>

            @if(isset($demoStatus))
            {{-- TRACKING RESULT --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-lg overflow-hidden">
                {{-- Status Banner --}}
                <div class="bg-black text-white p-6 flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-widest mb-1">AWB Number</p>
                        <p class="font-black text-xl tracking-widest">{{ $demoStatus['awb'] }}</p>
                    </div>
                    <div class="text-right">
                        <span class="inline-block bg-green-500 text-white text-xs font-black px-4 py-2 rounded-full uppercase tracking-widest">
                            {{ $demoStatus['status'] }}
                        </span>
                        <p class="text-xs text-gray-400 mt-2">Est. Delivery: <span class="text-white font-bold">{{ $demoStatus['eta'] }}</span></p>
                    </div>
                </div>

                {{-- Timeline --}}
                <div class="p-8">
                    <h3 class="font-black uppercase text-sm tracking-widest mb-8 text-gray-500">Shipment Timeline</h3>
                    <ol class="relative border-l-2 border-black ml-4 space-y-8">
                        @foreach($demoStatus['timeline'] as $i => $event)
                        <li class="ml-8">
                            <div class="absolute -left-[9px] w-4 h-4 rounded-full {{ $i === count($demoStatus['timeline']) - 1 ? 'bg-[#E63946] ring-4 ring-red-100' : ($event['time'] === 'Pending' ? 'bg-gray-200 border-2 border-gray-300' : 'bg-black') }}"></div>
                            <div class="{{ $event['time'] === 'Pending' ? 'opacity-40' : '' }}">
                                <h4 class="font-black text-sm uppercase tracking-tight text-black">{{ $event['status'] }}</h4>
                                <p class="text-xs text-gray-500 mt-0.5"><i class="fa-solid fa-location-dot mr-1"></i>{{ $event['location'] }}</p>
                                <p class="text-xs text-gray-400 mt-0.5"><i class="fa-regular fa-clock mr-1"></i>{{ $event['time'] }}</p>
                            </div>
                        </li>
                        @endforeach
                    </ol>
                </div>

                {{-- Info --}}
                <div class="border-t border-gray-100 p-6 grid grid-cols-3 gap-6 text-center text-sm">
                    <div>
                        <p class="text-gray-400 text-xs uppercase tracking-widest">Carrier</p>
                        <p class="font-black mt-1">{{ $demoStatus['partner'] ?? 'Ekart Logistics' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs uppercase tracking-widest">Current Location</p>
                        <p class="font-black mt-1">{{ $demoStatus['location'] }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs uppercase tracking-widest">Status</p>
                        <p class="font-black mt-1 text-green-600">{{ $demoStatus['status'] }}</p>
                    </div>
                </div>
            </div>
            @else
            {{-- Empty state --}}
            <div class="text-center py-16 space-y-4">
                <div class="w-24 h-24 bg-gray-100 rounded-3xl flex items-center justify-center mx-auto">
                    <i class="fa-solid fa-truck text-4xl text-gray-300"></i>
                </div>
                <h3 class="font-black text-xl uppercase tracking-tight">Enter Your Tracking Number</h3>
                <p class="text-gray-400 text-sm max-w-md mx-auto">Your AWB number is sent to you via email and SMS once your order is shipped from our warehouse.</p>
                <a href="{{ route('contact') }}" class="inline-block mt-4 border-2 border-black px-8 py-3 font-black text-sm uppercase tracking-widest hover:bg-black hover:text-white transition-colors rounded-xl">
                    Can't find your AWB? Contact Us
                </a>
            </div>
            @endif

        </div>
    </div>

</x-front-layout>
