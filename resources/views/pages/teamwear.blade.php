<x-front-layout>

    {{-- TOAST SYSTEM --}}
    <div id="toast" class="fixed top-6 right-6 z-[999] translate-x-full opacity-0 transition-all duration-500">
        <div id="toast-inner" class="flex items-center gap-4 bg-white border-l-4 shadow-2xl rounded-lg px-6 py-4 min-w-[300px]" style="border-color:#22c55e">
            <i id="toast-icon" class="fa-solid fa-circle-check text-2xl" style="color:#22c55e"></i>
            <div>
                <p id="toast-title" class="font-bold text-sm text-black uppercase tracking-widest"></p>
                <p id="toast-msg" class="text-xs text-gray-500 mt-0.5"></p>
            </div>
            <button onclick="closeToast()" class="ml-auto text-gray-300 hover:text-black text-xl">&times;</button>
        </div>
    </div>
    <script>
        function showToast(title, msg, type='success') {
            const ti = document.getElementById('toast-inner');
            const icon = document.getElementById('toast-icon');
            document.getElementById('toast-title').textContent = title;
            document.getElementById('toast-msg').textContent = msg;
            ti.style.borderColor = type === 'success' ? '#22c55e' : '#E63946';
            icon.className = type === 'success' ? 'fa-solid fa-circle-check text-2xl' : 'fa-solid fa-circle-xmark text-2xl';
            icon.style.color = type === 'success' ? '#22c55e' : '#E63946';
            document.getElementById('toast').classList.remove('translate-x-full', 'opacity-0');
            setTimeout(closeToast, 5000);
        }
        function closeToast() { document.getElementById('toast').classList.add('translate-x-full', 'opacity-0'); }
        @if(session('success')) document.addEventListener('DOMContentLoaded', () => showToast('Success', '{{ session("success") }}', 'success')); @endif
    </script>

    {{-- HERO --}}
    <section class="h-[480px] relative flex items-center overflow-hidden"
             style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('{{ \App\Models\SystemSetting::get('teamwear_hero_bg') ? Storage::url(\App\Models\SystemSetting::get('teamwear_hero_bg')) : 'https://images.unsplash.com/photo-1601925228008-14a5cc6e5b84?auto=format&fit=crop&q=80&w=2000' }}') center/cover no-repeat;">
        <div class="max-w-7xl mx-auto px-12 w-full">
            <span class="text-[#E63946] text-xs font-black uppercase tracking-[0.4em] mb-4 block">Custom Team Orders</span>
            <h1 class="text-white text-6xl font-black uppercase leading-none tracking-tighter mb-4">Build Your<br><span class="text-[#E63946]">Team Kit</span></h1>
            <p class="text-gray-300 text-lg max-w-xl mb-8">Bulk orders, custom branding, and premium sublimation printing for your team, club, or brand — all from our factory in Tirupur.</p>
            <div class="flex gap-4 flex-wrap">
                <a href="{{ route('customization') }}" class="bg-white text-black px-8 py-4 font-black uppercase tracking-widest text-sm hover:bg-[#E63946] hover:text-white transition-all rounded-lg shadow-2xl">Customize Now</a>
                <a href="https://wa.me/919876543210" target="_blank" class="border-2 border-white text-white px-8 py-4 font-black uppercase tracking-widest text-sm hover:bg-white hover:text-black transition-all rounded-lg">WhatsApp Us</a>
            </div>
        </div>
    </section>

    {{-- WHY TEAMWEAR --}}
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-12">
            <h2 class="text-4xl font-black uppercase tracking-tighter text-black mb-16 text-center">Why Choose IM Goat Teamwear?</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                @foreach([
                    ['fa-palette','Custom Branding','Your logo, colors, and name on every piece — sublimation printing that lasts.'],
                    ['fa-boxes-stacked','Bulk Pricing','Order 10+ pieces and get up to 30% off. Volume tiers available.'],
                    ['fa-truck-fast','Fast Delivery','Manufacturing done in Tirupur — delivery across India in 7–10 working days.'],
                    ['fa-star','Premium Quality','Performance fabrics used by professional sports teams across South India.'],
                ] as [$icon, $title, $desc])
                <div class="bg-gray-50 p-8 rounded-2xl border-b-4 border-black hover:border-[#E63946] transition-colors group">
                    <div class="w-14 h-14 bg-black group-hover:bg-[#E63946] rounded-xl flex items-center justify-center mb-5 transition-colors">
                        <i class="fa-solid {{ $icon }} text-white text-xl"></i>
                    </div>
                    <h3 class="font-black text-lg mb-2 uppercase tracking-tight">{{ $title }}</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">{{ $desc }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SPORTS WE COVER --}}
    <section class="py-20 bg-black text-white">
        <div class="max-w-7xl mx-auto px-12">
            <h2 class="text-4xl font-black uppercase tracking-tighter mb-16 text-center">Sports We Cover</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
                @foreach([
                    ['fa-cricket-bat-ball','Cricket'],['fa-futbol','Football'],
                    ['fa-basketball','Basketball'],['fa-volleyball','Volleyball'],
                    ['fa-person-running','Athletics'],['fa-dumbbell','Gym & Training'],
                ] as [$icon, $sport])
                <div class="bg-white/10 hover:bg-[#E63946] transition-colors p-6 rounded-2xl text-center group cursor-pointer">
                    <i class="fa-solid {{ $icon }} text-3xl mb-3 block group-hover:scale-110 transition-transform"></i>
                    <span class="text-xs font-black uppercase tracking-widest">{{ $sport }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- PROCESS --}}
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-12">
            <h2 class="text-4xl font-black uppercase tracking-tighter text-black mb-16 text-center">How It Works</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative">
                @foreach([
                    ['01','Submit Request','Fill the customization form with your team details and design preferences.'],
                    ['02','Get Quote','Our team sends you a detailed quote within 24 hours. No hidden costs.'],
                    ['03','Approve Design','Review the digital mockup and approve. Changes are FREE.'],
                    ['04','Delivered','Your team kits are shipped from Tirupur to your doorstep.'],
                ] as [$step, $title, $desc])
                <div class="relative text-center">
                    <div class="w-16 h-16 bg-black text-white rounded-2xl flex items-center justify-center text-2xl font-black mx-auto mb-4">{{ $step }}</div>
                    <h4 class="font-black text-base uppercase tracking-tight mb-2">{{ $title }}</h4>
                    <p class="text-sm text-gray-500 leading-relaxed">{{ $desc }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- PRODUCTS --}}
    @if($teamProducts->count() > 0)
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-12">
            <h2 class="text-4xl font-black uppercase tracking-tighter text-black mb-12 text-center">Shop Team Products</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($teamProducts as $product)
                <a href="{{ route('product.show', $product->slug) }}"
                   class="bg-white border border-gray-100 rounded-xl overflow-hidden hover:shadow-2xl hover:-translate-y-1 transition-all group block">
                    <div class="aspect-[4/3] overflow-hidden bg-gray-50">
                        <img src="{{ $product->primaryImage ? $product->primaryImage->image_path : 'https://placehold.co/400x300' }}"
                             alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    </div>
                    <div class="p-5">
                        <h4 class="font-bold text-sm">{{ $product->name }}</h4>
                        <p class="font-black text-lg text-black mt-1">₹{{ number_format($product->price) }}</p>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- CTA --}}
    <section class="py-20 bg-[#E63946] text-white text-center">
        <div class="max-w-3xl mx-auto px-12 space-y-6">
            <h2 class="text-4xl font-black uppercase tracking-tighter">Ready to Kit Your Team?</h2>
            <p class="text-lg opacity-90">Minimum order is just 10 pieces. No design experience needed — our team handles everything for you.</p>
            <a href="{{ route('customization') }}"
               class="inline-block bg-white text-black px-10 py-4 font-black uppercase tracking-widest text-sm rounded-xl hover:bg-gray-100 transition-colors shadow-2xl">
                Start Your Order
            </a>
        </div>
    </section>

</x-front-layout>
