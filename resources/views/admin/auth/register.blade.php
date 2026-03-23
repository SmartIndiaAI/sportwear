<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Register — IM-GOAT</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpeg') }}">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .grid-bg {
            background-image: linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 40px 40px;
        }
    </style>
</head>
<body class="min-h-screen bg-[#0b0d17] flex items-center justify-center grid-bg">

    <div class="w-full max-w-md px-6 py-12">

        {{-- Logo & Brand --}}
        <div class="text-center mb-10 space-y-4">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl bg-white/5 border border-white/10 shadow-2xl">
                <img src="{{ asset('images/logo.jpeg') }}" alt="IM-GOAT" class="h-14 w-14 object-contain rounded-xl">
            </div>
            <div>
                <h1 class="text-white text-2xl font-black uppercase tracking-widest">IM-GOAT Admin</h1>
                <p class="text-gray-500 text-xs mt-1 uppercase tracking-widest">New Administrator Registration</p>
            </div>
        </div>

        {{-- Register Card --}}
        <div class="bg-white/5 border border-white/10 rounded-2xl p-8 backdrop-blur-sm shadow-2xl space-y-6">

            <div class="flex items-center gap-3 border-b border-white/10 pb-5">
                <div class="w-8 h-8 rounded-lg bg-[#E63946] flex items-center justify-center">
                    <i class="fa-solid fa-user-plus text-white text-sm"></i>
                </div>
                <div>
                    <p class="text-white font-black text-sm uppercase tracking-widest">Create Admin Account</p>
                    <p class="text-gray-500 text-xs">Register a new administrator</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.register') }}" class="space-y-4">
                @csrf

                {{-- Name --}}
                <div class="space-y-1.5">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Full Name</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">
                            <i class="fa-solid fa-user text-sm"></i>
                        </span>
                        <input type="text" name="name" required value="{{ old('name') }}" autofocus
                               placeholder="Admin Name"
                               class="w-full bg-white/5 border {{ $errors->has('name') ? 'border-red-500' : 'border-white/10' }} rounded-xl pl-10 pr-4 py-3 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-[#E63946] transition-colors">
                    </div>
                    @error('name')
                    <p class="text-red-400 text-xs flex items-center gap-1.5 mt-1">
                        <i class="fa-solid fa-circle-xmark"></i> {{ $message }}
                    </p>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="space-y-1.5">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Admin Email</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">
                            <i class="fa-solid fa-envelope text-sm"></i>
                        </span>
                        <input type="email" name="email" required value="{{ old('email') }}"
                               placeholder="admin@im-goat.com"
                               class="w-full bg-white/5 border {{ $errors->has('email') ? 'border-red-500' : 'border-white/10' }} rounded-xl pl-10 pr-4 py-3 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-[#E63946] transition-colors">
                    </div>
                    @error('email')
                    <p class="text-red-400 text-xs flex items-center gap-1.5 mt-1">
                        <i class="fa-solid fa-circle-xmark"></i> {{ $message }}
                    </p>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="space-y-1.5">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Password</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">
                            <i class="fa-solid fa-lock text-sm"></i>
                        </span>
                        <input type="password" name="password" id="adminPwd" required
                               placeholder="••••••••"
                               class="w-full bg-white/5 border {{ $errors->has('password') ? 'border-red-500' : 'border-white/10' }} rounded-xl pl-10 pr-12 py-3 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-[#E63946] transition-colors">
                        <button type="button" onclick="togglePwd('adminPwd', 'eye-icon')" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-white transition-colors">
                            <i id="eye-icon" class="fa-solid fa-eye text-sm"></i>
                        </button>
                    </div>
                    @error('password')
                    <p class="text-red-400 text-xs flex items-center gap-1.5 mt-1">
                        <i class="fa-solid fa-circle-xmark"></i> {{ $message }}
                    </p>
                    @enderror
                </div>

                {{-- Confirm Password --}}
                <div class="space-y-1.5">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Confirm Password</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">
                            <i class="fa-solid fa-lock text-sm"></i>
                        </span>
                        <input type="password" name="password_confirmation" id="adminPwdConfirm" required
                               placeholder="••••••••"
                               class="w-full bg-white/5 border border-white/10 rounded-xl pl-10 pr-12 py-3 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-[#E63946] transition-colors">
                        <button type="button" onclick="togglePwd('adminPwdConfirm', 'eye-icon-confirm')" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-white transition-colors">
                            <i id="eye-icon-confirm" class="fa-solid fa-eye text-sm"></i>
                        </button>
                    </div>
                </div>

                <button type="submit"
                        class="w-full py-4 mt-4 bg-[#E63946] text-white font-black uppercase tracking-widest text-sm rounded-xl hover:bg-red-600 transition-all shadow-2xl flex items-center justify-center gap-3 relative overflow-hidden group">
                    <span class="relative z-10"><i class="fa-solid fa-user-plus mr-2"></i> Register Administrator</span>
                    <div class="absolute inset-0 bg-black/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                </button>
            </form>
        </div>

        {{-- Footer note --}}
        <div class="text-center mt-8 space-y-3">
            <p class="text-gray-600 text-xs uppercase tracking-widest">Already have an admin account?</p>
            <a href="{{ route('admin.login') }}"
               class="inline-flex items-center gap-2 text-xs text-gray-400 hover:text-white transition-colors font-bold border border-white/10 px-5 py-2.5 rounded-full hover:border-white/30">
                <i class="fa-solid fa-right-to-bracket text-[10px]"></i> Go to Admin Login
            </a>
        </div>

        <p class="text-center text-[10px] text-gray-700 mt-8 uppercase tracking-widest">
            &copy; {{ date('Y') }} IM Goat Innovations LLP. All rights reserved.
        </p>
    </div>

    <script>
        function togglePwd(id, iconId) {
            const p = document.getElementById(id);
            const icon = document.getElementById(iconId);
            if (p.type === 'password') { p.type = 'text'; icon.className = 'fa-solid fa-eye-slash text-sm'; }
            else { p.type = 'password'; icon.className = 'fa-solid fa-eye text-sm'; }
        }
    </script>
</body>
</html>
