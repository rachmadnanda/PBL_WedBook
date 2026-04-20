<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evently - @yield('title', 'Portal Akses')</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Merriweather:wght@400;700&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        }

        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        }

        h1, h2, h3, h4, h5, h6, .font-serif {
            font-family: 'Merriweather', serif;
            font-weight: 700;
        }

        /* --- SUNTIKAN CSS: Memperbesar Ukuran Form Bawaan Laravel --- */
        .form-wrapper label {
            font-size: 1rem !important; /* Memperbesar teks label (Email, Password) */
            font-weight: 600 !important;
            color: #3c2a1f !important;
            margin-bottom: 0.5rem !important;
            display: block;
        }
        
        .form-wrapper input[type="email"],
        .form-wrapper input[type="password"],
        .form-wrapper input[type="text"] {
            font-size: 1.05rem !important; /* Memperbesar teks saat mengetik */
            padding: 0.85rem 1.25rem !important; /* Membuat kolom lebih gendut/lega */
            border-radius: 0.75rem !important;
            border: 1px solid #e8e0d5 !important;
            width: 100% !important;
            transition: all 0.3s ease;
        }

        .form-wrapper input:focus {
            border-color: #d4b88c !important;
            outline: none !important;
            box-shadow: 0 0 0 4px rgba(212, 184, 140, 0.15) !important;
        }

        .form-wrapper button {
            font-size: 1.1rem !important; /* Memperbesar teks tombol Login */
            font-weight: 600 !important;
            padding: 0.85rem 1.5rem !important;
            border-radius: 0.75rem !important;
            background: linear-gradient(135deg, #3c2a1f 0%, #2a1c13 100%) !important;
            color: white !important;
            width: 100% !important;
            margin-top: 1rem !important;
            transition: all 0.3s ease;
        }

        .form-wrapper button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(60, 42, 31, 0.2) !important;
        }

        .form-wrapper a.text-sm {
            font-size: 0.95rem !important; /* Memperbesar link "Forgot password" */
            color: #8b7355 !important;
        }
        .form-wrapper a.text-sm:hover {
            color: #3c2a1f !important;
        }
    </style>
</head>
<body class="antialiased min-h-screen flex bg-white text-[#3c2a1f]">

    <div class="w-full lg:w-1/2 flex items-center justify-center min-h-screen relative z-10 p-8 sm:p-12">
        
        <div class="w-full max-w-lg flex flex-col justify-center">
            
            <div class="mb-10">
                <div class="flex items-center gap-4 mb-5">
                    <div class="w-14 h-14 bg-gradient-to-br from-[#d4b88c] to-[#c4a26a] rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-ring text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-4xl font-bold font-serif text-[#3c2a1f] tracking-tight">Evently.</h1>
                    </div>
                </div>
                <h2 class="text-2xl font-bold text-[#3c2a1f] mb-2">Selamat Datang Kembali</h2>
                <p class="text-base text-[#8b7355] font-medium leading-relaxed">
                    Silakan masukkan kredensial Anda untuk mengakses dasbor manajemen acara.
                </p>
            </div>

            <div class="w-full form-wrapper">
                @isset($slot)
                    {{ $slot }}
                @else
                    @yield('content')
                @endisset
            </div>

            <div class="mt-16 text-sm text-[#8b7355] font-medium border-t border-[#e8e0d5] pt-6">
                &copy; {{ date('Y') }} Evently SaaS. PBL Kelompok 1 TI-2F.
            </div>
            
        </div>
    </div>

    <div class="hidden lg:flex lg:w-1/2 relative bg-[#3c2a1f] overflow-hidden items-end justify-start p-16">
        
        <img src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=1200&h=1600&fit=crop" alt="Event Atmosphere" class="absolute inset-0 w-full h-full object-cover opacity-80 hover:scale-105 transition-transform duration-[10s] ease-out">
        
        <div class="absolute inset-0 bg-gradient-to-t from-[#2a1c13]/90 via-[#2a1c13]/30 to-transparent"></div>
        
        <div class="relative z-10 max-w-lg">
            <div class="flex items-center gap-3 mb-6">
                <div class="flex -space-x-3">
                    <div class="w-10 h-10 rounded-full border-2 border-[#2a1c13] bg-gray-200 overflow-hidden"><img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&fit=crop" class="w-full h-full object-cover"></div>
                    <div class="w-10 h-10 rounded-full border-2 border-[#2a1c13] bg-gray-300 overflow-hidden"><img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=100&fit=crop" class="w-full h-full object-cover"></div>
                    <div class="w-10 h-10 rounded-full border-2 border-[#2a1c13] bg-gray-400 overflow-hidden"><img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&fit=crop" class="w-full h-full object-cover"></div>
                </div>
                <div class="text-white text-sm font-medium">
                    <span class="text-[#d4b88c]">Dipercaya oleh</span> 500+ <span class="text-[#d4b88c]">Event Organizer</span>
                </div>
            </div>
            
            <blockquote class="text-3xl text-white font-normal leading-snug mb-4 font-serif">
                "Evently mengubah kerumitan antrean buku tamu menjadi keramahan yang elegan dan profesional."
            </blockquote>
        </div>
    </div>

</body>
</html>