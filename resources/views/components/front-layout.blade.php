<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>IM-GOAT | Premium Sports Jerseys</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpeg') }}">

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        accent: '#E63946',
                        primary: '#0b0d17',
                    }
                }
            }
        }
    </script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body { font-family: 'Inter', sans-serif; }
        
        @keyframes fadeInLeft {
            from { opacity: 0; transform: translateX(-40px); }
            to   { opacity: 1; transform: translateX(0); }
        }
        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(40px); }
            to   { opacity: 1; transform: translateX(0); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .animate-left  { animation: fadeInLeft  0.8s ease forwards; }
        .animate-right { animation: fadeInRight 0.8s ease 0.2s forwards; opacity:0; }
        .animate-up    { animation: fadeInUp    0.8s ease 0.4s forwards; opacity:0; }
    </style>
</head>
<body class="bg-white text-gray-800 antialiased">

    <!-- HEADER -->
    <x-header />

    <!-- MAIN CONTENT -->
    <main>{{ $slot }}</main>

    <!-- Toast Notifications Container -->
    <div id="toast-container" class="fixed bottom-10 right-10 z-[100] flex flex-col gap-4 pointer-events-none"></div>

    <!-- Global JS -->
    <script>
        function showToast(title, message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = `translate-x-full opacity-0 pointer-events-auto min-w-[300px] bg-white border border-gray-100 p-4 rounded-2xl shadow-2xl flex items-center gap-4 transition-all duration-500 transform ease-out`;
            
            const iconColor = type === 'success' ? 'text-green-500' : 'text-[#E63946]';
            const icon = type === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation';

            toast.innerHTML = `
                <div class="w-10 h-10 rounded-xl bg-gray-50 flex items-center justify-center ${iconColor} flex-shrink-0">
                    <i class="fa-solid ${icon} text-xl"></i>
                </div>
                <div>
                    <h4 class="text-[10px] font-black uppercase tracking-widest text-[#0b0d17]">${title}</h4>
                    <p class="text-[10px] text-gray-500 uppercase tracking-widest mt-0.5">${message}</p>
                </div>
            `;

            container.appendChild(toast);

            // Animate In
            requestAnimationFrame(() => {
                toast.classList.remove('translate-x-full', 'opacity-0');
            });

            // Auto Remove
            setTimeout(() => {
                toast.classList.add('translate-x-[20px]', 'opacity-0');
                setTimeout(() => toast.remove(), 500);
            }, 3000);
        }

        async function toggleWishlist(productId, btn) {
            @guest
                window.location.href = "{{ route('login') }}";
                return;
            @endguest

            try {
                const res = await fetch(`/wishlist/${productId}/toggle`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();
                
                if (data.status === 'added') {
                    if (btn) {
                        btn.classList.add('bg-[#E63946]', 'text-white');
                        btn.classList.remove('text-gray-400', 'bg-white/90');
                        btn.querySelector('i').classList.replace('fa-regular', 'fa-solid');
                    }
                    showToast('Wishlist', 'Product added successfully', 'success');
                } else {
                    if (btn) {
                        btn.classList.remove('bg-[#E63946]', 'text-white');
                        btn.classList.add('text-gray-400', 'bg-white/90');
                        btn.querySelector('i').classList.replace('fa-solid', 'fa-regular');
                    }
                    showToast('Wishlist', 'Product removed successfully', 'error');
                }
            } catch (err) {
                console.error(err);
                showToast('Error', 'Something went wrong', 'error');
            }
        }
    </script>

    <!-- FOOTER -->
    <x-footer />

    <!-- WhatsApp button -->
    <x-whatsapp-button />

</body>
</html>
