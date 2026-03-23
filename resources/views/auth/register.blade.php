<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account — IM-GOAT</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>body{font-family:'Inter',sans-serif;}</style>
</head>
<body class="bg-black min-h-screen flex">

    {{-- LEFT BRAND PANEL --}}
    <div class="hidden lg:flex w-1/2 flex-col justify-between p-16 relative overflow-hidden"
         style="background: linear-gradient(135deg, #0b0d17 60%, #E63946 200%);">
        <a href="{{ route('home') }}" class="relative z-10">
            <img src="{{ asset('images/logo.jpeg') }}" alt="IM-GOAT" class="h-14 w-14 rounded-xl object-contain">
        </a>
        <div class="relative z-10 space-y-6">
            <h2 class="text-white text-5xl font-black uppercase tracking-tighter leading-none">Join The<br>Winning<br><span class="text-[#E63946]">Team.</span></h2>
            <p class="text-gray-400 leading-relaxed">Create your IM-GOAT account to shop premium sportswear, track orders, and get exclusive member deals.</p>
            <ul class="space-y-3 text-sm">
                @foreach(['Exclusive member pricing','Order tracking & history','Early access to new collections','Custom bulk order discounts'] as $perk)
                <li class="flex items-center gap-3 text-gray-300">
                    <i class="fa-solid fa-circle-check text-[#E63946]"></i> {{ $perk }}
                </li>
                @endforeach
            </ul>
        </div>
        <p class="relative z-10 text-xs text-gray-600">&copy; {{ date('Y') }} IM-GOAT. All rights reserved.</p>
    </div>

    {{-- RIGHT FORM PANEL --}}
    <div class="flex-1 flex items-center justify-center p-8 bg-white overflow-y-auto">
        <div class="w-full max-w-md space-y-6 py-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3 lg:hidden mb-4">
                <img src="{{ asset('images/logo.jpeg') }}" alt="IM-GOAT" class="h-10 w-10 rounded-lg">
                <span class="font-black uppercase tracking-widest">IM-GOAT</span>
            </a>
            <div>
                <h1 class="text-3xl font-black uppercase tracking-tighter text-black">Create Account</h1>
                <p class="text-gray-400 text-sm mt-1">Already have an account? <a href="{{ route('login') }}" class="text-black font-bold underline">Sign in</a></p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf
                <div class="space-y-1">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-500">Full Name</label>
                    <input type="text" name="name" required value="{{ old('name') }}" placeholder="Rajesh Kumar"
                           class="w-full border-2 {{ $errors->has('name') ? 'border-red-500' : 'border-black' }} rounded-xl px-4 py-3.5 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-black">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-500">Email Address</label>
                    <input type="email" name="email" required value="{{ old('email') }}" placeholder="you@example.com"
                           class="w-full border-2 {{ $errors->has('email') ? 'border-red-500' : 'border-black' }} rounded-xl px-4 py-3.5 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-black">
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-500">Password</label>
                    <div class="relative">
                        <input type="password" name="password" id="password" required placeholder="Min 8 characters"
                               class="w-full border-2 {{ $errors->has('password') ? 'border-red-500' : 'border-black' }} rounded-xl px-4 py-3.5 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-black pr-12">
                        <button type="button" onclick="togglePwd('password','eye1')" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-black">
                            <i id="eye1" class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                    @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-500">Confirm Password</label>
                    <div class="relative">
                        <input type="password" name="password_confirmation" id="password2" required placeholder="Re-enter password"
                               class="w-full border-2 border-black rounded-xl px-4 py-3.5 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-black pr-12">
                        <button type="button" onclick="togglePwd('password2','eye2')" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-black">
                            <i id="eye2" class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="w-full py-4 bg-black text-white font-black uppercase tracking-widest text-sm rounded-xl hover:bg-[#E63946] transition-all shadow-2xl mt-2">
                    Create My Account →
                </button>
                <p class="text-xs text-gray-400 text-center">By registering, you agree to our <a href="#" class="underline">Terms of Service</a> and <a href="#" class="underline">Privacy Policy</a>.</p>
            </form>

            <div class="text-center">
                <a href="{{ route('home') }}" class="text-xs text-gray-400 hover:text-black">← Back to IM-GOAT Store</a>
            </div>
        </div>
    </div>

    <script>
        function togglePwd(id, iconId) {
            const p = document.getElementById(id);
            const icon = document.getElementById(iconId);
            if (p.type === 'password') { p.type = 'text'; icon.className = 'fa-solid fa-eye-slash'; }
            else { p.type = 'password'; icon.className = 'fa-solid fa-eye'; }
        }
    </script>
</body>
</html>
