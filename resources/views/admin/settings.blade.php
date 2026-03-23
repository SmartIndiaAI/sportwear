@extends('layouts.admin')

@section('title', 'Corporate Identity & Systems')

@section('content')
<div class="max-w-4xl">
    <div class="bg-black/30 border border-white/5 rounded-3xl overflow-hidden backdrop-blur-md">
        <div class="p-8 border-b border-white/5 bg-white/5">
            <h3 class="text-lg font-black uppercase tracking-widest text-white">Website Configuration</h3>
            <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">Control phone numbers, emails, and global contact details</p>
        </div>

        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-8">
            @csrf

            {{-- Visual Assets & Branding --}}
            <div class="space-y-6 pt-8 border-t border-white/5">
                <h4 class="text-[10px] font-black uppercase tracking-widest text-purple-500 border-b border-purple-500/20 pb-2">Visual Assets & Branding</h4>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    {{-- Logo --}}
                    <div class="space-y-2">
                        <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Site Logo <span class="text-blue-500 font-bold ml-1">(Recommended: 200x200px / Transparent PNG)</span></label>
                        <div class="flex items-center gap-4 bg-white/5 p-4 rounded-xl border border-white/10">
                            @if(isset($settings['site_logo']))
                                <img src="{{ Storage::url($settings['site_logo']) }}" class="h-10 w-10 object-contain rounded bg-black/40">
                            @endif
                            <input type="file" name="site_logo" class="text-[10px] text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-[#E63946] file:text-white hover:file:bg-red-600">
                        </div>
                    </div>

                    {{-- Size Chart Image --}}
                    <div class="space-y-2">
                        <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Size Chart Image <span class="text-blue-500 font-bold ml-1">(Standard: 800x1000px)</span></label>
                        <div class="flex flex-col gap-2 bg-white/5 p-4 rounded-xl border border-white/10">
                            @if(isset($settings['size_chart_image']))
                                <img src="{{ Storage::url($settings['size_chart_image']) }}" class="h-16 w-full object-contain rounded">
                            @endif
                            <input type="file" name="size_chart_image" class="text-[10px] text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-white/10 file:text-white hover:file:bg-white/20">
                        </div>
                    </div>

                    {{-- Teamwear Hero --}}
                    <div class="space-y-2">
                        <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Teamwear Hero Background <span class="text-blue-500 font-bold ml-1">(1920x800px)</span></label>
                        <div class="flex flex-col gap-2 bg-white/5 p-4 rounded-xl border border-white/10">
                            @if(isset($settings['teamwear_hero_bg']))
                                <img src="{{ Storage::url($settings['teamwear_hero_bg']) }}" class="h-16 w-full object-cover rounded">
                            @endif
                            <input type="file" name="teamwear_hero_bg" class="text-[10px] text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-white/10 file:text-white hover:file:bg-white/20">
                        </div>
                    </div>

                    {{-- Offers Hero --}}
                         <div class="space-y-2">
                        <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Offers Hub Hero Background <span class="text-blue-500 font-bold ml-1">(1920x800px)</span></label>
                        <div class="flex flex-col gap-2 bg-white/5 p-4 rounded-xl border border-white/10">
                            @if(isset($settings['offers_hero_bg']))
                                <img src="{{ Storage::url($settings['offers_hero_bg']) }}" class="h-16 w-full object-cover rounded">
                            @endif
                            <input type="file" name="offers_hero_bg" class="text-[10px] text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-white/10 file:text-white hover:file:bg-white/20">
                        </div>
                    </div>
                </div>

                {{-- Hero Slides Configuration --}}
                <div class="space-y-6 pt-6 border-t border-white/5">
                    <div class="flex items-center justify-between border-b border-blue-500/20 pb-2">
                        <h4 class="text-[10px] font-black uppercase tracking-widest text-blue-500">Hero Slider Configuration <span class="ml-2 text-gray-500 font-bold">(Recommended: 1920x600px)</span></h4>
                        <button type="button" onclick="addSlide()" class="bg-blue-600 text-white text-[9px] font-black uppercase px-3 py-1.5 rounded-lg hover:bg-blue-500 transition-colors shadow-lg">
                            <i class="fa-solid fa-plus mr-1"></i> Add Slide
                        </button>
                    </div>
                    
                    <div id="sliders-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @php $sliders = json_decode($settings['home_sliders'] ?? '[]', true); @endphp
                        @foreach($sliders as $i => $slide)
                        <div class="slide-card space-y-4 bg-white/5 p-6 rounded-2xl border border-white/10 relative group">
                            <button type="button" onclick="removeRow(this)" class="absolute -top-2 -right-2 w-6 h-6 bg-red-600 text-white rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity shadow-lg">
                                <i class="fa-solid fa-xmark text-[10px]"></i>
                            </button>
                            
                            <div class="flex items-center justify-between border-b border-white/10 pb-2 mb-4">
                                <h5 class="text-[11px] font-black text-white uppercase tracking-widest text-blue-400">Slide Instance</h5>
                                <div class="flex items-center gap-2">
                                    <label class="text-[9px] font-bold text-gray-500 uppercase tracking-widest">Order:</label>
                                    <input type="number" name="sliders[{{ $i }}][order]" value="{{ $slide['order'] ?? ($i + 1) }}" class="w-12 bg-black/50 border border-white/10 rounded px-2 py-1 text-xs text-white text-center focus:outline-none focus:border-blue-500">
                                </div>
                            </div>
                            
                            <div class="space-y-2">
                                <label class="text-[9px] uppercase font-black tracking-widest text-gray-500">Background Image</label>
                                <div class="flex flex-col gap-2">
                                    @if(isset($slide['image']))
                                        <img src="{{ Storage::url($slide['image']) }}" class="h-24 w-full object-cover rounded-lg border border-white/10">
                                        <input type="hidden" name="sliders[{{ $i }}][existing_image]" value="{{ $slide['image'] }}">
                                    @endif
                                    <input type="file" name="sliders[{{ $i }}][image]" class="w-full text-[9px] text-gray-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-[9px] file:font-bold file:bg-white/10 file:text-white hover:file:bg-white/20 transition-colors">
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Promo Banners (Popup Slider) --}}
                <div class="space-y-6 pt-6 border-t border-white/5">
                    <div class="flex items-center justify-between border-b border-amber-500/20 pb-2">
                        <div>
                            <h4 class="text-[10px] font-black uppercase tracking-widest text-amber-500">Promo Banners <span class="ml-2 text-gray-500 font-bold">(Recommended: 1200x525px)</span></h4>
                            <p class="text-[10px] text-gray-500 uppercase font-black tracking-[0.2em] mt-1">Uploaded banners appear in the 3-second timed popup.</p>
                        </div>
                        <button type="button" onclick="addBanner()" class="bg-amber-600 text-white text-[9px] font-black uppercase px-3 py-1.5 rounded-lg hover:bg-amber-500 transition-colors shadow-lg">
                            <i class="fa-solid fa-plus mr-1"></i> Add Category
                        </button>
                    </div>

                    <div id="banners-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @php $banners = json_decode($settings['promo_banners'] ?? '[]', true); @endphp
                        @foreach($banners as $i => $banner)
                        <div class="banner-card space-y-4 bg-white/5 p-6 rounded-2xl border border-white/10 relative group">
                            <button type="button" onclick="removeRow(this)" class="absolute -top-2 -right-2 w-6 h-6 bg-red-600 text-white rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity shadow-lg">
                                <i class="fa-solid fa-xmark text-[10px]"></i>
                            </button>

                            <div class="flex items-center justify-between border-b border-white/10 pb-2 mb-4">
                                <h5 class="text-[11px] font-black text-white uppercase tracking-widest text-purple-400">Banner @if(isset($banner['image']))<i class="fa-solid fa-check-circle ml-1"></i>@endif</h5>
                                <div class="flex items-center gap-2">
                                    <label class="text-[9px] font-bold text-gray-500 uppercase tracking-widest">Order:</label>
                                    <input type="number" min="1" name="banners[{{ $i }}][order]" value="{{ $banner['order'] ?? ($i + 1) }}" class="w-12 bg-black/50 border border-white/10 rounded px-2 py-1 text-xs text-white text-center focus:outline-none focus:border-purple-500">
                                </div>
                            </div>
                            
                            <div class="space-y-2">
                                <label class="text-[9px] uppercase font-black tracking-widest text-gray-500">Banner Image</label>
                                <div class="flex flex-col gap-2">
                                    @if(isset($banner['image']))
                                        <img src="{{ Storage::url($banner['image']) }}" class="h-24 w-full object-contain rounded-lg border border-white/10 bg-black/40">
                                        <input type="hidden" name="banners[{{ $i }}][existing_image]" value="{{ $banner['image'] }}">
                                    @endif
                                    <input type="file" name="banners[{{ $i }}][image]" class="w-full text-[9px] text-gray-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-[9px] file:font-bold file:bg-white/10 file:text-white hover:file:bg-white/20 transition-colors">
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="text-[9px] uppercase font-black tracking-widest text-gray-500">Link URL (Optional)</label>
                                <input type="text" name="banners[{{ $i }}][link]" value="{{ $banner['link'] ?? '' }}" placeholder="https://..." class="w-full bg-black/50 border border-white/10 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-purple-500">
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-6 pt-6 border-t border-white/5">
                    <div class="flex items-center justify-between border-b border-[#E63946]/20 pb-2">
                        <h4 class="text-[10px] font-black uppercase tracking-widest text-[#E63946]">Homepage Category Selection</h4>
                        <button type="button" onclick="addCategory()" class="bg-[#E63946] text-white text-[9px] font-black uppercase px-3 py-1.5 rounded-lg hover:bg-red-600 transition-colors shadow-lg">
                            <i class="fa-solid fa-plus mr-1"></i> Add Category
                        </button>
                    </div>

                    <div id="categories-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        @php $homeCats = json_decode($settings['homepage_categories'] ?? '[]', true); @endphp
                        @foreach($homeCats as $i => $cat)
                        <div class="cat-card bg-white/5 p-5 rounded-2xl border border-white/10 space-y-4 relative group">
                            <button type="button" onclick="removeRow(this)" class="absolute -top-2 -right-2 w-6 h-6 bg-red-600 text-white rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity shadow-lg">
                                <i class="fa-solid fa-xmark text-[10px]"></i>
                            </button>
                            
                            {{-- Image --}}
                            <div class="flex flex-col items-center gap-2">
                                <label class="text-[9px] uppercase font-black tracking-widest text-gray-500">Icon / Image</label>
                                <div class="relative w-20 h-20 rounded-full border-2 border-white/10 overflow-hidden bg-black/40">
                                    @if(isset($cat['image']))
                                        <img src="{{ Storage::url($cat['image']) }}" class="w-full h-full object-cover">
                                        <input type="hidden" name="home_categories[{{ $i }}][existing_image]" value="{{ $cat['image'] }}">
                                    @endif
                                    <div class="absolute inset-0 flex items-center justify-center bg-black/40 opacity-0 hover:opacity-100 transition-opacity">
                                        <i class="fa-solid fa-camera text-white text-xs"></i>
                                    </div>
                                    <input type="file" name="home_categories[{{ $i }}][image]" class="absolute inset-0 opacity-0 cursor-pointer">
                                </div>
                            </div>

                            {{-- Label --}}
                            <div class="space-y-1">
                                <label class="text-[9px] uppercase font-black tracking-widest text-gray-400">Display Label</label>
                                <input type="text" name="home_categories[{{ $i }}][label]" value="{{ $cat['label'] ?? '' }}"
                                    class="w-full bg-black/20 border border-white/10 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-[#E63946]">
                            </div>

                            {{-- Link --}}
                            <div class="space-y-1">
                                <label class="text-[9px] uppercase font-black tracking-widest text-gray-400">Link URL</label>
                                <input type="text" name="home_categories[{{ $i }}][link]" value="{{ $cat['link'] ?? '#' }}"
                                    class="w-full bg-black/20 border border-white/10 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-[#E63946]">
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Home Footer Banner --}}
                <div class="space-y-2 pt-4">
                    <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Home Footer Banner (Above Footer)</label>
                    <div class="flex items-center gap-6 bg-white/5 p-4 rounded-xl border border-white/10">
                        @if(isset($settings['home_footer_banner_bg']))
                            <img src="{{ Storage::url($settings['home_footer_banner_bg']) }}" class="h-24 w-48 object-cover rounded border border-white/10 shadow-2xl">
                        @endif
                        <div class="space-y-2">
                            <input type="file" name="home_footer_banner_bg" class="text-[10px] text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-white/10 file:text-white hover:file:bg-white/20">
                            <p class="text-[9px] text-gray-600 uppercase font-bold tracking-widest">Recommended: 1920x600px High-Res Sportscape</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                {{-- Contact Info --}}
                <div class="space-y-6">
                    <h4 class="text-[10px] font-black uppercase tracking-widest text-[#E63946] border-b border-[#E63946]/20 pb-2">Business Communications</h4>
                    
                    <div class="space-y-1.5">
                        <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Primary Contact Email</label>
                        <input type="email" name="contact_email" value="{{ $settings['contact_email'] ?? '' }}" 
                            class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Customer Support Phone</label>
                        <input type="text" name="contact_phone" value="{{ $settings['contact_phone'] ?? '' }}" 
                            class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">WhatsApp Number (e.g. 919876543210)</label>
                        <input type="text" name="whatsapp_number" value="{{ $settings['whatsapp_number'] ?? '' }}" 
                            class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                    </div>
                </div>

                {{-- Social & Address --}}
                <div class="space-y-6">
                    <h4 class="text-[10px] font-black uppercase tracking-widest text-blue-500 border-b border-blue-500/20 pb-2">Headquarters & Social Presence</h4>
                    
                    <div class="space-y-1.5">
                        <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Office Address</label>
                        <textarea name="office_address" rows="3"
                            class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">{{ $settings['office_address'] ?? '' }}</textarea>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Instagram URL</label>
                        <input type="text" name="instagram_url" value="{{ $settings['instagram_url'] ?? '' }}" 
                            class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-8 border-t border-white/5">
                {{-- Payment Configuration --}}
                <div class="space-y-6">
                    <h4 class="text-[10px] font-black uppercase tracking-widest text-indigo-500 border-b border-indigo-500/20 pb-2">Payment Configuration</h4>
                    
                    <div class="bg-white/5 p-6 rounded-2xl border border-white/10 space-y-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-black uppercase tracking-widest text-white">Cash On Delivery (COD)</p>
                                <p class="text-[9px] text-gray-500 uppercase font-bold tracking-widest">Allow customers to pay offline</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="cod_enabled" value="1" {{ ($settings['cod_enabled'] ?? '1') == '1' ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-11 h-6 bg-white/10 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                            </label>
                        </div>
                    </div>

                    {{-- Razorpay Settings --}}
                    <div class="bg-white/5 p-6 rounded-2xl border border-white/10 space-y-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <i class="fa-solid fa-credit-card text-indigo-500 text-lg"></i>
                                <div>
                                    <p class="text-xs font-black uppercase tracking-widest text-white">Razorpay Gateway</p>
                                    <p class="text-[8px] text-gray-500 uppercase font-bold tracking-widest">Live API Credentials for checkout</p>
                                </div>
                            </div>
                            <div class="flex flex-col items-end gap-1">
                                <p class="text-[8px] font-black uppercase tracking-widest text-gray-500">Gateway Mode</p>
                                <div class="flex items-center gap-2 bg-black/40 p-1 rounded-lg border border-white/5">
                                    <label class="cursor-pointer">
                                        <input type="radio" name="razorpay_mode" value="test" {{ ($settings['razorpay_mode'] ?? 'test') == 'test' ? 'checked' : '' }} class="sr-only peer">
                                        <div class="px-3 py-1 rounded-md text-[9px] font-black uppercase peer-checked:bg-yellow-500 peer-checked:text-black text-gray-500 transition-all">Test</div>
                                    </label>
                                    <label class="cursor-pointer">
                                        <input type="radio" name="razorpay_mode" value="live" {{ ($settings['razorpay_mode'] ?? 'test') == 'live' ? 'checked' : '' }} class="sr-only peer">
                                        <div class="px-3 py-1 rounded-md text-[9px] font-black uppercase peer-checked:bg-green-500 peer-checked:text-black text-gray-500 transition-all">Live</div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div class="space-y-1.5">
                                <label class="text-[9px] uppercase font-black tracking-widest text-gray-400">Razorpay Key ID</label>
                                <input type="password" name="razorpay_key_id" value="{{ $settings['razorpay_key_id'] ?? '' }}" 
                                    class="w-full bg-black/30 border border-white/10 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500"
                                    placeholder="rzp_test_... or rzp_live_...">
                            </div>

                            <div class="space-y-1.5">
                                <label class="text-[9px] uppercase font-black tracking-widest text-gray-400">Razorpay Secret Key</label>
                                <input type="password" name="razorpay_key_secret" value="{{ $settings['razorpay_key_secret'] ?? '' }}" 
                                    class="w-full bg-black/30 border border-white/10 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500"
                                    placeholder="••••••••••••••••">
                            </div>
                        </div>
                    </div>

                    {{-- Logistics API & Tracking --}}
                    <div class="bg-white/5 p-6 rounded-2xl border border-white/10 space-y-6">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-truck-fast text-blue-500 text-lg"></i>
                            <div>
                                <p class="text-xs font-black uppercase tracking-widest text-white">Logistics & Tracking API</p>
                                <p class="text-[8px] text-gray-500 uppercase font-bold tracking-widest">External logistics synchronization</p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div class="space-y-1.5">
                                <label class="text-[9px] uppercase font-black tracking-widest text-gray-400">Tracking Webhook Secret</label>
                                <input type="password" name="tracking_webhook_secret" value="{{ $settings['tracking_webhook_secret'] ?? '' }}" 
                                    class="w-full bg-black/30 border border-white/10 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-blue-500"
                                    placeholder="Used to verify status updates from delivery partners">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Fiscal Controls --}}
                <div class="space-y-6">
                    <h4 class="text-[10px] font-black uppercase tracking-widest text-green-500 border-b border-green-500/20 pb-2">Fiscal Parameters</h4>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Default Shipping (₹)</label>
                            <input type="number" name="shipping_fee" value="{{ $settings['shipping_fee'] ?? '100' }}" 
                                class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Global Tax Rate (%)</label>
                            <input type="number" name="tax_rate" value="{{ $settings['tax_rate'] ?? '12' }}" 
                                class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] uppercase font-black tracking-widest text-gray-400">Free Shipping Above (₹) — <span class="text-green-500">0 to Disable</span></label>
                        <input type="number" name="shipping_free_above" value="{{ $settings['shipping_free_above'] ?? '2000' }}" 
                            class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#E63946]">
                    </div>
                </div>

                {{-- Bulk Pricing --}}
                <div class="space-y-6">
                    <div class="flex items-center justify-between border-b border-yellow-500/20 pb-2">
                        <h4 class="text-[10px] font-black uppercase tracking-widest text-yellow-500">Bulk Pricing Strategy</h4>
                        <label class="relative inline-flex items-center cursor-pointer scale-75">
                            <input type="checkbox" name="bulk_pricing_enabled" value="1" {{ ($settings['bulk_pricing_enabled'] ?? '1') == '1' ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-white/10 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-yellow-500"></div>
                            <span class="ml-2 text-[10px] font-black uppercase text-gray-500">Master Toggle</span>
                        </label>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-x-6 gap-y-4">
                        @foreach([
                            ['1', '10-24'],
                            ['2', '25-49'],
                            ['3', '50-99'],
                            ['4', '100+']
                        ] as [$tier, $qty])
                        <div class="bg-white/2 p-3 rounded-xl border border-white/5 space-y-3">
                            <div class="flex items-center justify-between">
                                <label class="text-[8px] uppercase font-black tracking-widest text-gray-500">Tier {{ $tier }} ({{ $qty }} pcs)</label>
                                <input type="checkbox" name="bulk_tier{{ $tier }}_enabled" value="1" {{ ($settings['bulk_tier'.$tier.'_enabled'] ?? '1') == '1' ? 'checked' : '' }} class="scale-75 accent-yellow-500">
                            </div>
                            <div class="relative">
                                <input type="number" name="bulk_tier{{ $tier }}_discount" value="{{ $settings['bulk_tier'.$tier.'_discount'] ?? '0' }}"
                                    class="w-full bg-black/20 border border-white/10 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-yellow-500 pl-7">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[10px] font-bold text-gray-600">%</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="pt-8 border-t border-white/5 flex items-center justify-between">
                <p class="text-[10px] text-gray-600 uppercase tracking-widest max-w-[200px]">Important: These changes will reflect immediately on the frontend.</p>
                <button type="submit" class="bg-[#E63946] text-white px-10 py-4 rounded-xl font-black uppercase tracking-widest text-xs hover:bg-red-600 transition-all shadow-2xl">
                    Save Synchronization
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function removeRow(btn) {
        if(confirm('Are you sure you want to remove this instance? It will be deleted upon saving.')) {
            btn.closest('.group').remove();
        }
    }

    function addSlide() {
        const container = document.getElementById('sliders-container');
        const index = container.querySelectorAll('.slide-card').length;
        const html = `
            <div class="slide-card space-y-4 bg-white/5 p-6 rounded-2xl border border-white/10 relative group">
                <button type="button" onclick="removeRow(this)" class="absolute -top-2 -right-2 w-6 h-6 bg-red-600 text-white rounded-full flex items-center justify-center shadow-lg">
                    <i class="fa-solid fa-xmark text-[10px]"></i>
                </button>
                <div class="flex items-center justify-between border-b border-white/10 pb-2 mb-4">
                    <h5 class="text-[11px] font-black text-white uppercase tracking-widest text-blue-400">New Slide Instance</h5>
                    <div class="flex items-center gap-2">
                        <label class="text-[9px] font-bold text-gray-500 uppercase tracking-widest">Order:</label>
                        <input type="number" name="sliders[${index}][order]" value="${index + 1}" class="w-12 bg-black/50 border border-white/10 rounded px-2 py-1 text-xs text-white text-center">
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="text-[9px] uppercase font-black tracking-widest text-gray-500">Background Image</label>
                    <input type="file" name="sliders[${index}][image]" class="w-full text-[9px] text-gray-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-[9px] file:font-bold file:bg-white/10 file:text-white hover:file:bg-white/20">
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
    }

    function addBanner() {
        const container = document.getElementById('banners-container');
        const index = container.querySelectorAll('.banner-card').length;
        const html = `
            <div class="banner-card space-y-4 bg-white/5 p-6 rounded-2xl border border-white/10 relative group">
                <button type="button" onclick="removeRow(this)" class="absolute -top-2 -right-2 w-6 h-6 bg-red-600 text-white rounded-full flex items-center justify-center shadow-lg">
                    <i class="fa-solid fa-xmark text-[10px]"></i>
                </button>
                <div class="flex items-center justify-between border-b border-white/10 pb-2 mb-4">
                    <h5 class="text-[11px] font-black text-white uppercase tracking-widest text-purple-400">New Banner Instance</h5>
                    <div class="flex items-center gap-2">
                        <label class="text-[9px] font-bold text-gray-500 uppercase tracking-widest">Order:</label>
                        <input type="number" name="banners[${index}][order]" value="${index + 1}" class="w-12 bg-black/50 border border-white/10 rounded px-2 py-1 text-xs text-white text-center">
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="text-[9px] uppercase font-black tracking-widest text-gray-500">Banner Image</label>
                    <input type="file" name="banners[${index}][image]" class="w-full text-[9px] text-gray-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-[9px] file:font-bold file:bg-white/10 file:text-white hover:file:bg-white/20">
                </div>
                <div class="space-y-2">
                    <label class="text-[9px] uppercase font-black tracking-widest text-gray-500">Link URL (Optional)</label>
                    <input type="text" name="banners[${index}][link]" placeholder="https://..." class="w-full bg-black/50 border border-white/10 rounded-lg px-3 py-2 text-xs text-white">
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
    }

    function addCategory() {
        const container = document.getElementById('categories-container');
        const index = container.querySelectorAll('.cat-card').length;
        const html = `
            <div class="cat-card bg-white/5 p-5 rounded-2xl border border-white/10 space-y-4 relative group">
                <button type="button" onclick="removeRow(this)" class="absolute -top-2 -right-2 w-6 h-6 bg-red-600 text-white rounded-full flex items-center justify-center shadow-lg">
                    <i class="fa-solid fa-xmark text-[10px]"></i>
                </button>
                <div class="flex flex-col items-center gap-2">
                    <label class="text-[9px] uppercase font-black tracking-widest text-gray-500">Icon / Image</label>
                    <div class="relative w-20 h-20 rounded-full border-2 border-white/10 overflow-hidden bg-black/40">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <i class="fa-solid fa-plus text-white text-xs"></i>
                        </div>
                        <input type="file" name="home_categories[${index}][image]" class="absolute inset-0 opacity-0 cursor-pointer">
                    </div>
                </div>
                <div class="space-y-1">
                    <label class="text-[9px] uppercase font-black tracking-widest text-gray-400">Display Label</label>
                    <input type="text" name="home_categories[${index}][label]" class="w-full bg-black/20 border border-white/10 rounded-lg px-3 py-2 text-xs text-white">
                </div>
                <div class="space-y-1">
                    <label class="text-[9px] uppercase font-black tracking-widest text-gray-400">Link URL</label>
                    <input type="text" name="home_categories[${index}][link]" value="#" class="w-full bg-black/20 border border-white/10 rounded-lg px-3 py-2 text-xs text-white">
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
    }
</script>
@endsection
