<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — IM-GOAT</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>body{font-family:'Inter',sans-serif;}</style>
</head>
<body class="bg-black min-h-screen flex">

    {{-- LEFT PANEL --}}
    <div class="hidden lg:flex w-1/2 flex-col justify-between p-16 relative overflow-hidden"
         style="background: linear-gradient(135deg, #0b0d17 60%, #E63946 200%);">
        <div class="absolute inset-0 opacity-5">
            <div class="grid grid-cols-8 gap-4 h-full">
                @for($i=0;$i<64;$i++) <div class="border border-white/20 rounded"></div> @endfor
            </div>
        </div>
        <a href="{{ route('home') }}" class="relative z-10">
            <img src="{{ asset('images/logo.jpeg') }}" alt="IM-GOAT" class="h-14 w-14 rounded-xl object-contain">
        </a>
        <div class="relative z-10 space-y-6">
            <h2 class="text-white text-5xl font-black uppercase tracking-tighter leading-none">Welcome<br>Back,<br><span class="text-[#E63946]">Champion.</span></h2>
            <p class="text-gray-400 leading-relaxed">Sign in to track your orders, manage your profile, and continue shopping premium sportswear.</p>
            <div class="flex gap-4 pt-4">
                @foreach(['Premium Quality','Fast Delivery','Easy Returns'] as $b)
                <div class="flex items-center gap-2 text-xs text-gray-400">
                    <i class="fa-solid fa-check text-[#E63946]"></i> {{ $b }}
                </div>
                @endforeach
            </div>
        </div>
        <p class="relative z-10 text-xs text-gray-600">&copy; {{ date('Y') }} IM-GOAT. All rights reserved.</p>
    </div>

    {{-- RIGHT PANEL --}}
    <div class="flex-1 flex items-center justify-center p-8 bg-white">
        <div class="w-full max-w-md space-y-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3 lg:hidden mb-6">
                <img src="{{ asset('images/logo.jpeg') }}" alt="IM-GOAT" class="h-10 w-10 rounded-lg">
                <span class="font-black uppercase tracking-widest">IM-GOAT</span>
            </a>
            <div>
                <h1 class="text-3xl font-black uppercase tracking-tighter text-black">Sign In</h1>
                <p class="text-gray-400 text-sm mt-1">Don't have an account? <a href="{{ route('register') }}" class="text-black font-bold underline">Register</a></p>
            </div>

            @if(session('status'))
                <div class="bg-green-50 border-2 border-green-500 text-green-700 text-sm font-bold px-4 py-3 rounded-xl">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                <div class="space-y-1">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-500">Email Address</label>
                    <input type="email" name="email" required value="{{ old('email') }}" autofocus
                           class="w-full border-2 {{ $errors->has('email') ? 'border-red-500' : 'border-black' }} rounded-xl px-4 py-3.5 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-black">
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-1">
                    <div class="flex items-center justify-between">
                        <label class="text-[10px] font-black uppercase tracking-widest text-gray-500">Password</label>
                        @if(Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-xs text-gray-400 hover:text-black">Forgot password?</a>
                        @endif
                    </div>
                    <div class="relative">
                        <input type="password" name="password" id="password" required
                               class="w-full border-2 {{ $errors->has('password') ? 'border-red-500' : 'border-black' }} rounded-xl px-4 py-3.5 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-black pr-12">
                        <button type="button" onclick="togglePwd()" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-black">
                            <i id="eye-icon" class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                    @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="remember" id="remember" class="w-4 h-4 accent-black">
                    <label for="remember" class="text-sm text-gray-600">Remember me for 30 days</label>
                </div>
                <button type="submit" class="w-full py-4 bg-black text-white font-black uppercase tracking-widest text-sm rounded-xl hover:bg-[#E63946] transition-all shadow-2xl">
                    Sign In →
                </button>
            </form>

            <div class="text-center">
                <a href="{{ route('home') }}" class="text-xs text-gray-400 hover:text-black">← Back to IM-GOAT Store</a>
            </div>
        </div>
    </div>

    <script>
        function togglePwd() {
            const p = document.getElementById('password');
            const icon = document.getElementById('eye-icon');
            if (p.type === 'password') { p.type = 'text'; icon.className = 'fa-solid fa-eye-slash'; }
            else { p.type = 'password'; icon.className = 'fa-solid fa-eye'; }
        }
    </script>
</body>
</html>
