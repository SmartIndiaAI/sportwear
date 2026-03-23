<x-front-layout>

    {{-- TOAST --}}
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
        function closeToast() { document.getElementById('toast').classList.add('translate-x-full', 'opacity-0'); }
        @if(session('success')) document.addEventListener('DOMContentLoaded', () => {
            const ti = document.getElementById('toast-inner');
            ti.style.borderColor = '#22c55e';
            document.getElementById('toast-title').textContent = 'Message Sent!';
            document.getElementById('toast-msg').textContent = '{{ session("success") }}';
            document.getElementById('toast').classList.remove('translate-x-full', 'opacity-0');
            setTimeout(closeToast, 6000);
        }); @endif
    </script>

    {{-- HEADER BAND --}}
    <div class="bg-black text-white py-16 px-12">
        <div class="max-w-7xl mx-auto flex items-center gap-12">
            <div class="flex-1">
                <span class="text-[#E63946] text-xs font-black uppercase tracking-[0.4em] mb-3 block">Get In Touch</span>
                <h1 class="text-5xl font-black uppercase tracking-tighter">Contact Us</h1>
                <p class="text-gray-400 mt-2 text-lg">We reply within 24 hours. Always.</p>
            </div>
            <img src="{{ asset('images/logo.jpeg') }}" alt="IM-GOAT" class="h-20 w-20 object-contain rounded-xl opacity-80">
        </div>
    </div>

    <div class="bg-gray-50 py-16 px-12">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-12">

            {{-- FORM --}}
            <div class="lg:col-span-2">
                <form action="{{ route('contact.submit') }}" method="POST" class="bg-white rounded-2xl p-8 border border-gray-100 space-y-6">
                    @csrf
                    <h2 class="font-black text-2xl uppercase tracking-tighter text-black border-b border-gray-100 pb-4">Send Us a Message</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="space-y-1">
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-500">Full Name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" required placeholder="Rajesh Kumar" value="{{ old('name') }}"
                                   class="w-full border-2 border-black rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-black">
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-500">Email Address <span class="text-red-500">*</span></label>
                            <input type="email" name="email" required placeholder="you@example.com" value="{{ old('email') }}"
                                   class="w-full border-2 border-black rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-black">
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-500">Mobile (Optional)</label>
                            <input type="tel" name="phone" placeholder="+91 98765 43210" value="{{ old('phone') }}"
                                   class="w-full border-2 border-black rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-black">
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-500">Subject <span class="text-red-500">*</span></label>
                            <select name="subject" required class="w-full border-2 border-black rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-black bg-white">
                                <option value="">Select a topic...</option>
                                @foreach(['Order Query','Customization Enquiry','Bulk Order','Return / Exchange','Product Enquiry','Other'] as $s)
                                <option {{ old('subject') == $s ? 'selected' : '' }}>{{ $s }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-1 md:col-span-2">
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-500">Your Message <span class="text-red-500">*</span></label>
                            <textarea name="message" required rows="5" placeholder="Tell us how we can help you..."
                                      class="w-full border-2 border-black rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-black resize-none">{{ old('message') }}</textarea>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-4 bg-black text-white font-black uppercase tracking-widest rounded-xl hover:bg-[#E63946] transition-colors shadow-xl">
                        <i class="fa-solid fa-paper-plane mr-2"></i> Send Message
                    </button>
                </form>
            </div>

            {{-- CONTACT INFO --}}
            <div class="space-y-6">
                @foreach([
                    ['fa-location-dot','Our Address', \App\Models\SystemSetting::get('office_address', 'No 58, 5th Main Road, K R Pura Extension, Bengaluru, Karnataka 560036')],
                    ['fa-phone','Phone / WhatsApp', \App\Models\SystemSetting::get('contact_phone', '+91 98765 43210')],
                    ['fa-envelope','Email', \App\Models\SystemSetting::get('contact_email', 'support@im-goat.com')],
                    ['fa-clock','Business Hours','Mon – Sat: 9:00 AM – 7:00 PM IST'],
                ] as [$icon, $label, $val])
                <div class="bg-white border-2 border-black rounded-2xl p-6 flex items-start gap-4">
                    <div class="w-10 h-10 bg-black rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5">
                        <i class="fa-solid {{ $icon }} text-white text-sm"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-1">{{ $label }}</p>
                        <p class="text-sm font-bold text-black">{{ $val }}</p>
                    </div>
                </div>
                @endforeach

                <a href="https://wa.me/919876543210" target="_blank"
                   class="flex items-center justify-center gap-3 bg-green-500 text-white w-full py-4 rounded-2xl font-black uppercase tracking-widest text-sm hover:bg-green-400 transition-colors shadow-xl">
                    <i class="fa-brands fa-whatsapp text-2xl"></i> Chat on WhatsApp
                </a>

                <div class="bg-black text-white p-6 rounded-2xl space-y-3">
                    <p class="font-black text-sm uppercase tracking-widest">Follow Us</p>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 bg-white/10 hover:bg-[#E63946] rounded-xl flex items-center justify-center transition-colors"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="w-10 h-10 bg-white/10 hover:bg-[#E63946] rounded-xl flex items-center justify-center transition-colors"><i class="fa-brands fa-facebook"></i></a>
                        <a href="#" class="w-10 h-10 bg-white/10 hover:bg-[#E63946] rounded-xl flex items-center justify-center transition-colors"><i class="fa-brands fa-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-front-layout>
