<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pengelola — Evently</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Playfair+Display:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand:#8B5A2B; --brand-hover:#7A4F25; --brand-light:#F5EDE0; --brand-border:#D6C4A8;
            --page-bg:#FAF9F7; --card-bg:#FFFFFF; --border:#E7E5E4; --border-subtle:#F5F5F4;
            --text-main:#1C1917; --text-muted:#78716C; --text-hint:#A8A29E;
            --info-bg:#EFF6FF; --info-text:#1E40AF;
        }
        * { font-family:'Manrope',sans-serif; }
        body { background:var(--page-bg); color:var(--text-main); }
        ::-webkit-scrollbar{width:4px} ::-webkit-scrollbar-track{background:transparent} ::-webkit-scrollbar-thumb{background:var(--border);border-radius:99px}
        .form-input { width:100%; padding:10px 14px; background:#FAFAF9; border:1px solid var(--border); border-radius:12px; font-size:14px; color:var(--text-main); transition:border-color .15s,box-shadow .15s; outline:none; }
        .form-input:focus { border-color:var(--brand); box-shadow:0 0 0 3px rgba(139,90,43,.1); }
        .form-input::placeholder { color:var(--text-hint); }
        .form-label { display:block; font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:.07em; color:var(--text-muted); margin-bottom:6px; }
    </style>
</head>
<body class="flex h-screen overflow-hidden">

    {{-- Sidebar --}}
    <aside class="w-64 h-full flex flex-col z-20 flex-shrink-0" style="background:#FAF9F7; border-right:1px solid var(--border);">
        <div class="px-6 py-7">
            <p style="font-family:'Playfair Display',serif; font-size:1.5rem; color:var(--brand);">Evently</p>
            <p class="text-[10px] font-bold uppercase tracking-widest mt-0.5" style="color:var(--text-hint);">Admin Utama</p>
        </div>
        <nav class="flex-1 px-4 space-y-1">
            <a href="{{ route('superadmin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-stone-600 hover:bg-stone-200/50">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                Dasbor
            </a>
            <a href="{{ route('superadmin.pending-events') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-stone-600 hover:bg-stone-200/50">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                Persetujuan Acara
            </a>
            <a href="{{ route('superadmin.admins.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold bg-white shadow-sm" style="color:var(--brand);">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                Kelola Pengelola
            </a>
        </nav>
        <div class="p-4" style="border-top:1px solid var(--border);">
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold text-white hover:opacity-90" style="background:var(--brand);">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/></svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-full overflow-hidden" style="background:var(--page-bg);">
        <header class="h-16 px-8 flex items-center justify-between flex-shrink-0 bg-white" style="border-bottom:1px solid var(--border);">
            <div>
                <h2 class="text-xl font-bold" style="color:var(--text-main);">Buat Akun Pengelola</h2>
                <p class="text-xs mt-0.5" style="color:var(--text-hint);">Daftarkan pengelola acara baru</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('superadmin.admins.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold transition-all hover:opacity-80"
                   style="border:1px solid var(--border); background:#fff; color:var(--text-main);">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                    Kembali
                </a>
                <div class="flex items-center gap-3 pl-3" style="border-left:1px solid var(--border);">
                    <p class="text-sm font-bold" style="color:var(--text-main);">{{ Auth::user()->name }}</p>
                    <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-sm font-bold"
                         style="background:var(--brand);">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-8">
            <div class="max-w-lg mx-auto">
                <div class="rounded-2xl p-7" style="background:var(--card-bg); border:1px solid var(--border);">
                    <form method="POST" action="{{ route('superadmin.admins.store') }}" class="space-y-5">
                        @csrf

                        <div>
                            <label class="form-label">Nama Lengkap <span style="color:#ef4444;">*</span></label>
                            <input type="text" name="name" class="form-input"
                                   value="{{ old('name') }}" required placeholder="Nama pengelola">
                            @error('name')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="form-label">Alamat Surel <span style="color:#ef4444;">*</span></label>
                            <input type="email" name="email" class="form-input"
                                   value="{{ old('email') }}" required placeholder="pengelola@email.com">
                            @error('email')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="form-label">Kata Sandi <span style="color:#ef4444;">*</span></label>
                                <input type="password" name="password" class="form-input"
                                       required placeholder="Minimal 8 karakter">
                                @error('password')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="form-label">Konfirmasi <span style="color:#ef4444;">*</span></label>
                                <input type="password" name="password_confirmation" class="form-input"
                                       required placeholder="Ulangi kata sandi">
                            </div>
                        </div>

                        <div class="p-4 rounded-xl" style="background:var(--info-bg); border:1px solid #bfdbfe;">
                            <div class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 mt-0.5 flex-shrink-0" style="color:#1e40af;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/>
                                </svg>
                                <p class="text-xs" style="color:var(--info-text);">
                                    Akun pengelola akan langsung aktif. Bagikan surel dan kata sandi secara aman kepada pengelola yang bersangkutan.
                                </p>
                            </div>
                        </div>

                        <div class="flex gap-3 pt-2" style="border-top:1px solid var(--border);">
                            <a href="{{ route('superadmin.admins.index') }}"
                               class="flex-1 flex items-center justify-center py-2.5 rounded-xl font-bold text-sm transition-all hover:opacity-80"
                               style="border:1px solid var(--border); background:#fff; color:var(--text-main);">
                                Batal
                            </a>
                            <button type="submit"
                                    class="flex-1 flex items-center justify-center gap-2 py-2.5 rounded-xl font-bold text-sm text-white transition-all hover:opacity-90"
                                    style="background:var(--brand);">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z"/>
                                </svg>
                                Buat Pengelola
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

</body>
</html>