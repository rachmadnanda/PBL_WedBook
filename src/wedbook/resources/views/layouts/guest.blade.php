<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evently — @yield('title', 'Masuk')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Playfair+Display:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand:        #8B5A2B;
            --brand-hover:  #7A4F25;
            --brand-light:  #F5EDE0;
            --brand-border: #D6C4A8;
            --text-main:    #1C1917;
            --text-muted:   #78716C;
            --text-hint:    #A8A29E;
            --border:       #E7E5E4;
        }
        * { font-family: 'Manrope', ui-sans-serif, system-ui, sans-serif; }
        .serif { font-family: 'Playfair Display', Georgia, serif; }

        /* ── Override input bawaan Laravel ──────────────── */
        .form-wrapper label {
            font-size: .875rem !important;
            font-weight: 700 !important;
            color: var(--text-muted) !important;
            text-transform: uppercase;
            letter-spacing: .06em;
            margin-bottom: .4rem !important;
            display: block;
        }
        .form-wrapper input[type="email"],
        .form-wrapper input[type="password"],
        .form-wrapper input[type="text"] {
            font-size: .9rem !important;
            padding: .75rem 1rem !important;
            border-radius: .75rem !important;
            border: 1px solid var(--border) !important;
            width: 100% !important;
            background: #FAFAF9 !important;
            color: var(--text-main) !important;
            transition: border-color .15s, box-shadow .15s;
            outline: none !important;
        }
        .form-wrapper input:focus {
            border-color: var(--brand) !important;
            box-shadow: 0 0 0 3px rgba(139,90,43,.1) !important;
        }
        .form-wrapper button[type="submit"] {
            font-size: .9rem !important;
            font-weight: 700 !important;
            padding: .75rem 1.5rem !important;
            border-radius: .75rem !important;
            background: var(--brand) !important;
            color: white !important;
            width: 100% !important;
            margin-top: .75rem !important;
            border: none !important;
            cursor: pointer !important;
            transition: opacity .15s, transform .1s !important;
        }
        .form-wrapper button[type="submit"]:hover { opacity: .88 !important; }
        .form-wrapper button[type="submit"]:active { transform: scale(.98) !important; }
        .form-wrapper a { color: var(--brand) !important; font-size: .85rem; font-weight: 600; }
        .form-wrapper a:hover { opacity: .75; }
    </style>
</head>
<body class="antialiased min-h-screen flex" style="background:#FAFAF9; color:var(--text-main);">

    {{-- ── Kiri: Form ──────────────────────────────────── --}}
    <div class="w-full lg:w-1/2 flex items-center justify-center min-h-screen relative z-10 p-8 sm:p-12">
        <div class="w-full max-w-md flex flex-col justify-center">

            {{-- Logo --}}
            <div class="mb-10">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0"
                         style="background:var(--brand);">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                        </svg>
                    </div>
                    <h1 class="serif text-3xl font-normal" style="color:var(--brand);">Evently</h1>
                </div>
                <h2 class="text-2xl font-bold mb-2" style="color:var(--text-main);">Selamat Datang</h2>
                <p class="text-sm leading-relaxed" style="color:var(--text-muted);">
                    Masukkan kredensial Anda untuk mengakses sistem manajemen acara.
                </p>
            </div>

            {{-- Konten form --}}
            <div class="form-wrapper">
                @isset($slot)
                    {{ $slot }}
                @else
                    @yield('content')
                @endisset
            </div>

            {{-- Footer --}}
            <div class="mt-12 pt-5 text-xs" style="border-top:1px solid var(--border); color:var(--text-hint);">
                &copy; {{ date('Y') }} Evently &bull; PBL Kelompok 1 TI-2F
            </div>

        </div>
    </div>

    {{-- ── Kanan: Gambar dekoratif (desktop) ──────────── --}}
    <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden items-end justify-start p-16"
         style="background:#1C1917;">

        <img src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=1200&h=1600&fit=crop"
             alt="Suasana Acara"
             class="absolute inset-0 w-full h-full object-cover opacity-60">

        <div class="absolute inset-0"
             style="background:linear-gradient(to top, rgba(28,25,23,.92) 0%, rgba(28,25,23,.3) 50%, transparent 100%);"></div>

        {{-- Dekorasi bintang --}}
        <div class="absolute top-10 right-12 flex gap-8 opacity-50">
            <div class="w-1.5 h-1.5 rounded-full bg-white"></div>
            <div class="w-1 h-1 rounded-full bg-white"></div>
            <div class="w-2 h-2 rounded-full bg-white opacity-60"></div>
        </div>

        <div class="relative z-10 max-w-sm">
            {{-- Avatar stack --}}
            <div class="flex items-center gap-3 mb-6">
                <div class="flex -space-x-2.5">
                    @foreach(['1534528741775-53994a69daeb','1506794778202-cad84cf45f1d','1494790108377-be9c29b29330'] as $img)
                    <div class="w-9 h-9 rounded-full border-2 overflow-hidden flex-shrink-0"
                         style="border-color:#1C1917;">
                        <img src="https://images.unsplash.com/photo-{{ $img }}?w=80&fit=crop"
                             class="w-full h-full object-cover">
                    </div>
                    @endforeach
                </div>
                <p class="text-sm" style="color:rgba(255,255,255,.7);">
                    Dipercaya <span style="color:#F5EDE0; font-weight:700;">500+ Penyelenggara</span>
                </p>
            </div>

            <blockquote class="serif text-2xl font-normal leading-snug mb-4"
                        style="color:white;">
                "Evently mengubah kerumitan antrean buku tamu menjadi keramahan yang elegan dan profesional."
            </blockquote>

            <div class="flex gap-3 mt-6">
                @foreach(['Pernikahan','Wisuda','Seminar','Rapat'] as $tipe)
                <span class="text-xs px-3 py-1 rounded-full font-bold"
                      style="background:rgba(245,237,224,.15); color:#F5EDE0; border:1px solid rgba(245,237,224,.2);">
                    {{ $tipe }}
                </span>
                @endforeach
            </div>
        </div>
    </div>

</body>
</html>