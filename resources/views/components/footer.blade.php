<footer class="bg-black text-white pt-16 pb-8 px-12">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-12 border-b border-gray-800 pb-12">

        {{-- Brand --}}
        <div>
            @php $logoUrl = \App\Models\SystemSetting::get('site_logo') ? Storage::url(\App\Models\SystemSetting::get('site_logo')) : asset('images/logo.jpeg'); @endphp
            <img src="{{ $logoUrl }}" alt="IM-GOAT Logo" class="h-10 mb-4 object-contain rounded-lg">
            <p class="text-xs text-gray-400 leading-relaxed">Premium sports jerseys and custom teamwear designed for comfort, performance, and style.</p>
        </div>

        {{-- Quick Links --}}
        <div>
            <h4 class="font-bold mb-6 text-sm uppercase tracking-widest">Quick Links</h4>
            <ul class="text-xs text-gray-400 space-y-3">
                <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a></li>
                <li><a href="{{ route('collections') }}" class="hover:text-white transition-colors">Shop</a></li>
                <li><a href="{{ route('collections') }}" class="hover:text-white transition-colors">Collections</a></li>
                <li><a href="{{ route('track.order') }}" class="hover:text-white transition-colors">Track Order</a></li>
            </ul>
        </div>

        {{-- Support --}}
        <div>
            <h4 class="font-bold mb-6 text-sm uppercase tracking-widest">Support</h4>
            <ul class="text-xs text-gray-400 space-y-3">
                <li><a href="{{ route('contact') }}" class="hover:text-white transition-colors">Contact Us</a></li>
                <li><a href="#" class="hover:text-white transition-colors">Shipping Policy</a></li>
                <li><a href="#" class="hover:text-white transition-colors">Return Policy</a></li>
                <li><a href="#" class="hover:text-white transition-colors">Privacy Policy</a></li>
            </ul>
        </div>

        {{-- Contact --}}
        <div>
            <h4 class="font-bold mb-6 text-sm uppercase tracking-widest">Contact</h4>
            <ul class="text-xs text-gray-400 space-y-4">
                <li class="flex items-start gap-3">
                    <i class="fa-solid fa-location-dot mt-0.5 flex-shrink-0"></i>
                    <span>{{ \App\Models\SystemSetting::get('office_address', 'No 58, 5th Main Road, K R Pura Extension, Bengaluru, Karnataka 560036') }}</span>
                </li>
                <li class="flex items-center gap-3">
                    <i class="fa-solid fa-phone flex-shrink-0"></i>
                    <span>{{ \App\Models\SystemSetting::get('contact_phone', '+91 98765 43210') }}</span>
                </li>
                <li class="flex items-center gap-3">
                    <i class="fa-solid fa-envelope flex-shrink-0"></i>
                    <span>{{ \App\Models\SystemSetting::get('contact_email', 'support@im-goat.com') }}</span>
                </li>
            </ul>
            <div class="mt-6 flex space-x-4 text-gray-400">
                <i class="fa-brands fa-facebook hover:text-white cursor-pointer transition-colors"></i>
                <a href="{{ \App\Models\SystemSetting::get('instagram_url', '#') }}" target="_blank" class="hover:text-white transition-colors">
                    <i class="fa-brands fa-instagram"></i>
                </a>
            </div>
        </div>

    </div>
    <p class="text-center text-[10px] text-gray-500 mt-8">&copy; {{ date('Y') }} IM-GOAT All rights reserved.</p>
</footer>
