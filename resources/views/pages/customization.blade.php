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
        function showToast(title, msg, type='success') {
            const ti = document.getElementById('toast-inner');
            const icon = document.getElementById('toast-icon');
            document.getElementById('toast-title').textContent = title;
            document.getElementById('toast-msg').textContent = msg;
            ti.style.borderColor = type === 'success' ? '#22c55e' : '#E63946';
            icon.className = type === 'success' ? 'fa-solid fa-circle-check text-2xl' : 'fa-solid fa-circle-xmark text-2xl';
            icon.style.color = type === 'success' ? '#22c55e' : '#E63946';
            document.getElementById('toast').classList.remove('translate-x-full', 'opacity-0');
            setTimeout(closeToast, 6000);
        }
        function closeToast() { document.getElementById('toast').classList.add('translate-x-full', 'opacity-0'); }
        @if(session('success')) document.addEventListener('DOMContentLoaded', () => showToast('Request Submitted!', '{{ session("success") }}', 'success')); @endif
    </script>

    {{-- PAGE HERO --}}
    <div class="bg-black text-white py-16 px-12">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center gap-12">
            <div class="flex-1 space-y-4">
                <span class="text-[#E63946] text-xs font-black uppercase tracking-[0.4em]">Custom Jerseys & Kits</span>
                <h1 class="text-5xl font-black uppercase tracking-tighter leading-none">Customization<br><span class="text-gray-400">Studio</span></h1>
                <p class="text-gray-300 leading-relaxed">Add your text, upload your design — we print it and deliver it. 100% in-house production from Tirupur.</p>
            </div>
            <div class="grid grid-cols-2 gap-4 text-center">
                @foreach([['10+','Minimum Order'],['48h','Mockup Ready'],['7-10','Days Delivery'],['100%','Satisfaction']] as [$num,$label])
                <div class="bg-white/5 rounded-2xl p-6">
                    <p class="text-3xl font-black text-[#E63946]">{{ $num }}</p>
                    <p class="text-xs text-gray-400 uppercase tracking-widest mt-1">{{ $label }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- FORM --}}
    <div class="bg-gray-50 py-16 px-12">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-12">

            {{-- FORM --}}
            <div class="lg:col-span-2">
                <h2 class="text-2xl font-black uppercase tracking-tighter text-black mb-8">Submit Your Customization Request</h2>

                <form action="{{ route('customization.submit') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl p-8 border border-gray-100 space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="space-y-1">
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-500">Your Name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" required placeholder="Rajesh Kumar"
                                   class="w-full border-2 border-black rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-black">
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-500">Email Address <span class="text-red-500">*</span></label>
                            <input type="email" name="email" required placeholder="you@team.com"
                                   class="w-full border-2 border-black rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-black">
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-500">Mobile Number <span class="text-red-500">*</span></label>
                            <input type="tel" name="phone" required placeholder="+91 98765 43210"
                                   class="w-full border-2 border-black rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-black">
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-500">Sport / Category <span class="text-red-500">*</span></label>
                            <select name="sport" required class="w-full border-2 border-black rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-black bg-white">
                                <option value="">Select Sport...</option>
                                @foreach(['Cricket','Football','Basketball','Volleyball','Athletics','Gym & Training','Kabaddi','Hockey','Other'] as $s)
                                <option>{{ $s }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-500">Number of Pieces <span class="text-red-500">*</span></label>
                            <input type="number" name="quantity" required min="10" placeholder="Minimum 10"
                                   class="w-full border-2 border-black rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-black">
                        </div>
                        <div class="space-y-1 md:col-span-2">
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-500">Custom Text / Names / Numbers</label>
                            <textarea name="custom_text" rows="3" placeholder="E.g., 'TEAM ROCKETS — Player names: Arjun, Rahul, Priya...'"
                                      class="w-full border-2 border-black rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-black resize-none"></textarea>
                        </div>

                        {{-- Design Upload --}}
                        <div class="space-y-1 md:col-span-2">
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-500">Upload Your Design File</label>
                            <div class="border-2 border-dashed border-black rounded-xl p-8 text-center cursor-pointer hover:bg-gray-50 transition-colors" onclick="document.getElementById('design_upload').click()">
                                <i class="fa-solid fa-cloud-arrow-up text-3xl text-black mb-3 block"></i>
                                <p class="text-sm font-bold text-black">Click to upload your design</p>
                                <p class="text-xs text-gray-400 mt-1">PNG, JPG, or PDF — Max 5MB</p>
                                <p id="file_name" class="text-xs text-green-600 font-bold mt-2 hidden"></p>
                            </div>
                            <input id="design_upload" type="file" name="design_file" accept=".png,.jpg,.jpeg,.pdf" class="hidden"
                                   onchange="document.getElementById('file_name').textContent='✓ '+this.files[0].name; document.getElementById('file_name').classList.remove('hidden')">
                        </div>
                    </div>

                    <button type="submit" class="w-full py-4 bg-black text-white font-black uppercase tracking-widest rounded-xl hover:bg-[#E63946] transition-colors shadow-xl">
                        <i class="fa-solid fa-paper-plane mr-2"></i> Submit Customization Request
                    </button>
                    <p class="text-center text-xs text-gray-400">We'll reply within 24 hours with a quote and digital mockup.</p>
                </form>
            </div>

            {{-- SIDEBAR --}}
            <div class="space-y-6">
                <div class="bg-black text-white p-8 rounded-2xl space-y-4">
                    <h3 class="font-black uppercase tracking-tight text-lg">Need Help?</h3>
                    <p class="text-sm text-gray-300">Our team is available Mon–Sat, 9AM–7PM IST.</p>
                    <a href="https://wa.me/919876543210" target="_blank"
                       class="flex items-center gap-3 bg-green-500 text-white px-6 py-3 rounded-xl font-bold text-sm hover:bg-green-400 transition-colors">
                        <i class="fa-brands fa-whatsapp text-xl"></i> Chat on WhatsApp
                    </a>
                    <a href="{{ route('contact') }}" class="flex items-center gap-3 bg-white/10 text-white px-6 py-3 rounded-xl font-bold text-sm hover:bg-white/20 transition-colors">
                        <i class="fa-solid fa-envelope"></i> Email Us
                    </a>
                </div>

                @if(\App\Models\SystemSetting::get('bulk_pricing_enabled', '0') === '1')
                <div class="bg-[#E63946] text-white p-8 rounded-2xl space-y-3">
                    <h3 class="font-black uppercase tracking-tight text-lg">Bulk Pricing</h3>
                    <div class="flex justify-between text-sm font-bold border-b border-white/20 pb-2">
                        <span>10–24 pcs</span><span>Standard Price</span>
                    </div>
                    <div class="flex justify-between text-sm font-bold border-b border-white/20 pb-2">
                        <span>25–49 pcs</span><span>{{ \App\Models\SystemSetting::get('bulk_tier2_discount', 10) }}% Off</span>
                    </div>
                    <div class="flex justify-between text-sm font-bold border-b border-white/20 pb-2">
                        <span>50–99 pcs</span><span>{{ \App\Models\SystemSetting::get('bulk_tier3_discount', 20) }}% Off</span>
                    </div>
                    <div class="flex justify-between text-sm font-bold border-b border-white/20 pb-2">
                        <span>100+ pcs</span><span>{{ \App\Models\SystemSetting::get('bulk_tier4_discount', 30) }}% Off</span>
                    </div>
                </div>
                @endif

                <div class="bg-gray-50 border-2 border-black p-6 rounded-2xl space-y-2">
                    <h4 class="font-black uppercase text-sm">Accepted File Formats</h4>
                    <ul class="text-sm text-gray-600 space-y-1">
                        <li><i class="fa-solid fa-file-image mr-2 text-black"></i> PNG / JPG — Logo & Images</li>
                        <li><i class="fa-solid fa-file-pdf mr-2 text-black"></i> PDF — Vector Designs</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

</x-front-layout>
