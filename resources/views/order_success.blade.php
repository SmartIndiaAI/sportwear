<x-front-layout>
    <div class="min-h-[70vh] flex items-center justify-center py-24 px-6">
        <div class="max-w-xl w-full bg-white p-12 rounded-3xl shadow-2xl border border-gray-100 text-center space-y-8 animate-fade-in">
            <div class="w-24 h-24 bg-green-50 text-green-500 rounded-full flex items-center justify-center text-5xl mx-auto shadow-inner">
                <i class="fa-solid fa-check"></i>
            </div>
            
            <div class="space-y-4">
                <h2 class="font-poppins text-4xl text-black">Order Placed!</h2>
                <p class="text-gray-400">Thank you for shopping with IM Goat. Your order <span class="text-black font-bold">#{{ $order->order_number }}</span> has been placed successfully.</p>
            </div>
            
            <div class="bg-gray-50 p-6 rounded-2xl text-left space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500 uppercase tracking-widest font-bold text-[10px]">Payment Status</span>
                    <span class="text-green-600 font-bold uppercase tracking-widest text-[10px]">{{ $order->payment_status }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500 uppercase tracking-widest font-bold text-[10px]">Estimated Delivery</span>
                    <span class="text-black font-bold">3-5 Working Days</span>
                </div>
            </div>
            
            <div class="pt-4 flex flex-col sm:flex-row gap-4">
                <a href="{{ route('home') }}" class="flex-1 py-4 bg-black text-white rounded-xl font-bold uppercase tracking-widest text-xs hover:bg-black/90 transition-all shadow-xl">Back to Home</a>
                <a href="{{ route('track.order') }}" class="flex-1 py-4 border-2 border-gray-100 text-gray-500 rounded-xl font-bold uppercase tracking-widest text-xs hover:border-black hover:text-black transition-all">Track Order</a>
            </div>
        </div>
    </div>
</x-front-layout>
