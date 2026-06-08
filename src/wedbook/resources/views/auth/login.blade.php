{{-- resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Evently</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
    <style>
        body        { font-family: 'Manrope', sans-serif; }
        .serif-font { font-family: 'Playfair Display', serif; }
        ::selection { background: #8b7355; color: #fff; }
        input:focus { outline: none; }
    </style>
</head>
<body class="bg-white antialiased">
 
<div class="min-h-screen flex">
 
    {{-- ══════════════════════════════════════════
         KOLOM KIRI — Form Login
    ══════════════════════════════════════════ --}}
    <div class="w-full lg:w-[46%] flex flex-col justify-between px-8 sm:px-12 lg:px-16 py-10">
 
        {{-- Logo --}}
        <div>
            <a href="{{ route('landing') }}">
                <img src="{{ asset('img/logo.png') }}"
                     alt="Evently"
                     class="h-10 w-auto object-contain">
            </a>
        </div>
 
        {{-- Form --}}
        <div class="w-full max-w-sm mx-auto">
 
            {{-- Heading --}}
            <div class="mb-8">
                <h1 class="serif-font text-3xl font-normal text-stone-900 mb-2">
                    Selamat Datang Kembali
                </h1>
                <p class="text-stone-500 text-sm leading-relaxed">
                    Masukkan kredensial Anda untuk mengakses dasbor manajemen acara.
                </p>
            </div>
 
            {{-- Session Error --}}
            @if ($errors->any())
            <div class="mb-5 bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3 rounded-xl">
                {{ $errors->first() }}
            </div>
            @endif
 
            {{-- Session Status --}}
            @if (session('status'))
            <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-4 py-3 rounded-xl">
                {{ session('status') }}
            </div>
            @endif
 
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
 
                {{-- pos-el --}}
                <div>
                    <label for="email" class="block text-xs font-semibold text-stone-600 uppercase tracking-wider mb-2">
                        pos-el
                    </label>
                    <input id="email"
                           type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required autofocus autocomplete="username"
                           placeholder="nama@email.com"
                           class="w-full px-4 py-3 bg-stone-50 border border-stone-200 rounded-xl text-sm text-stone-900 placeholder-stone-400
                                  focus:bg-white focus:border-[#8b7355] focus:ring-2 focus:ring-[#8b7355]/10 transition-all duration-200
                                  @error('email') border-red-300 bg-red-50 @enderror">
                    @error('email')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
 
                {{-- Password --}}
                <div>
                    <label for="password" class="block text-xs font-semibold text-stone-600 uppercase tracking-wider mb-2">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <input id="password"
                               type="password"
                               name="password"
                               required autocomplete="current-password"
                               placeholder="••••••••"
                               class="w-full px-4 py-3 bg-stone-50 border border-stone-200 rounded-xl text-sm text-stone-900 placeholder-stone-400
                                      focus:bg-white focus:border-[#8b7355] focus:ring-2 focus:ring-[#8b7355]/10 transition-all duration-200 pr-11
                                      @error('password') border-red-300 bg-red-50 @enderror">
                        {{-- Toggle password visibility --}}
                        <button type="button" onclick="togglePassword()"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-700 transition-colors p-1"
                                aria-label="Tampilkan kata sandi">
                            <svg id="eye-show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <svg id="eye-hide" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
 
                {{-- Tombol Login --}}
                <button type="submit"
                        class="w-full py-3.5 bg-[#8b7355] hover:bg-[#9a836a] text-white font-medium text-sm rounded-xl
                               transition-all duration-200 active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-[#8b7355]/30">
                    Masuk ke Dasbor
                </button>
 
            </form>
 
            {{-- Daftar --}}
            @if (Route::has('register'))
            <p class="mt-6 text-center text-sm text-stone-400">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-[#8b7355] font-medium hover:text-stone-900 transition-colors">
                    Daftar sekarang
                </a>
            </p>
            @endif
        </div>
 
        {{-- Copyright --}}
        <p class="text-stone-400 text-xs text-center lg:text-left">
            © {{ date('Y') }} Evently SaaS. Dirancang untuk perayaan bermakna.
        </p>
    </div>
 
    {{-- ══════════════════════════════════════════
         KOLOM KANAN — Visual 5 Event
    ══════════════════════════════════════════ --}}
    <div class="hidden lg:flex lg:w-[54%] relative overflow-hidden bg-stone-900">
 
        {{-- Collage grid 5 event --}}
        <div class="absolute inset-0 grid grid-cols-2 grid-rows-3 gap-1">
            {{-- Pernikahan — besar di atas --}}
            <div class="col-span-2 row-span-1 relative overflow-hidden">
                <img src="https://images.unsplash.com/photo-1519741497674-611481863552?w=900&h=280&fit=crop"
                     alt="Pernikahan" class="w-full h-full object-cover">
            </div>
            {{-- Graduation --}}
            <div class="relative overflow-hidden">
                <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=450&h=220&fit=crop"
                     alt="Graduation" class="w-full h-full object-cover">
            </div>
            {{-- Ulang Tahun --}}
            <div class="relative overflow-hidden">
                <img src="https://images.unsplash.com/photo-1530103862676-de8c9debad1d?w=450&h=220&fit=crop"
                     alt="Ulang Tahun" class="w-full h-full object-cover">
            </div>
            {{-- Seminar --}}
            <div class="relative overflow-hidden">
                <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=450&h=220&fit=crop"
                     alt="Seminar" class="w-full h-full object-cover">
            </div>
            {{-- Rapat --}}
            <div class="relative overflow-hidden">
                <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?w=450&h=220&fit=crop"
                     alt="Rapat" class="w-full h-full object-cover">
            </div>
        </div>
 
        {{-- Overlay gelap --}}
        <div class="absolute inset-0 bg-stone-900/60"></div>
 
        {{-- Konten overlay --}}
        <div class="relative z-10 flex flex-col justify-end p-10 lg:p-14">
 
            {{-- Label event tags --}}
            <div class="flex flex-wrap gap-2 mb-6">
                @foreach(['Pernikahan', 'Graduation', 'Ulang Tahun', 'Seminar', 'Rapat'] as $tag)
                <span class="px-3 py-1 bg-white/10 border border-white/20 text-white text-xs font-medium rounded-full backdrop-blur-sm">
                    {{ $tag }}
                </span>
                @endforeach
            </div>
 
            {{-- Quote --}}
            <blockquote class="mb-8">
                <p class="serif-font text-white text-2xl lg:text-3xl font-normal leading-snug mb-4">
                    "Evently mengubah kerumitan antrean buku tamu menjadi keramahan yang elegan dan profesional."
                </p>
                <div class="flex items-center gap-3">
                    {{-- Avatar stack --}}
                    <div class="flex -space-x-2">
                        <div class="w-8 h-8 rounded-full bg-[#c4a882] border-2 border-white/30 flex items-center justify-center text-white text-[10px] font-bold">A</div>
                        <div class="w-8 h-8 rounded-full bg-[#8b7355] border-2 border-white/30 flex items-center justify-center text-white text-[10px] font-bold">B</div>
                        <div class="w-8 h-8 rounded-full bg-[#6b5040] border-2 border-white/30 flex items-center justify-center text-white text-[10px] font-bold">C</div>
                    </div>
                    <p class="text-white/70 text-sm">
                        Dipercaya oleh <span class="text-white font-semibold">500+</span> Event Organizer
                    </p>
                </div>
            </blockquote>
 
            {{-- Stats row --}}
            <div class="grid grid-cols-3 gap-4 pt-6 border-t border-white/20">
                @foreach([['98%', 'Kepuasan Tamu'], ['2.400+', 'Acara Dikelola'], ['5', 'Jenis Acara']] as $stat)
                <div>
                    <p class="serif-font text-white text-2xl font-normal leading-none mb-1">{{ $stat[0] }}</p>
                    <p class="text-white/50 text-xs uppercase tracking-wider">{{ $stat[1] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
 
</div>
 
<script>
function togglePassword() {
    const input   = document.getElementById('password');
    const eyeShow = document.getElementById('eye-show');
    const eyeHide = document.getElementById('eye-hide');
    if (input.type === 'password') {
        input.type = 'text';
        eyeShow.classList.add('hidden');
        eyeHide.classList.remove('hidden');
    } else {
        input.type = 'password';
        eyeShow.classList.remove('hidden');
        eyeHide.classList.add('hidden');
    }
}
</script>
 
</body>
</html>