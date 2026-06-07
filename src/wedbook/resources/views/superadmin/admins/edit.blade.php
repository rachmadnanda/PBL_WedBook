<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Pengelola — Evently</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Playfair+Display:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand:#8B5A2B; --brand-hover:#7A4F25; --brand-light:#F5EDE0; --brand-border:#D6C4A8;
            --page-bg:#FAF9F7; --card-bg:#FFFFFF; --border:#E7E5E4; --border-subtle:#F5F5F4;
            --text-main:#1C1917; --text-muted:#78716C; --text-hint:#A8A29E;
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
                <h2 class="text-xl font-bold" style="color:var(--text-main);">Ubah Pengelola</h2>
                <p class="text-xs mt-0.5" style="color:var(--text-hint);">Memperbarui akun: {{ $admin->name }}</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('superadmin.admins.show', $admin) }}"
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
                    <form method="POST" action="{{ route('superadmin.admins.update', $admin) }}" class="space-y-5">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="form-label">Nama Lengkap <span style="color:#ef4444;">*</span></label>
                            <input type="text" name="name" class="form-input"
                                   value="{{ old('name', $admin->name) }}" required>
                            @error('name')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="form-label">Alamat Surel <span style="color:#ef4444;">*</span></label>
                            <input type="email" name="email" class="form-input"
                                   value="{{ old('email', $admin->email) }}" required>
                            @error('email')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
                        </div>

                        {{-- Kata sandi baru (opsional) --}}
                        <div class="p-4 rounded-xl" style="background:var(--brand-light); border:1px solid var(--brand-border);">
                            <label class="form-label">
                                Kata Sandi Baru
                                <span class="font-normal normal-case" style="color:var(--text-hint);">(Opsional)</span>
                            </label>
                            <input type="password" name="password" class="form-input"
                                   placeholder="Kosongkan jika tidak ingin mengubah">
                            <p class="text-xs mt-1.5" style="color:var(--text-muted);">Isi hanya jika ingin mengganti kata sandi pengelola ini.</p>
                            @error('password')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
                        </div>

                        <div class="flex items-center justify-between pt-2" style="border-top:1px solid var(--border);">
                            {{-- Hapus pengelola --}}
                            <form action="{{ route('superadmin.admins.destroy', $admin) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Hapus akun pengelola {{ addslashes($admin->name) }}?\nTindakan ini tidak dapat dibatalkan.')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl font-bold text-sm transition-all hover:opacity-90"
                                        style="background:#fee2e2; color:#991b1b; border:1px solid #fecaca;">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                    </svg>
                                    Hapus
                                </button>
                            </form>

                            <div class="flex gap-3">
                                <a href="{{ route('superadmin.admins.show', $admin) }}"
                                   class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl font-bold text-sm hover:opacity-80"
                                   style="border:1px solid var(--border); background:#fff; color:var(--text-main);">
                                    Batal
                                </a>
                                <button type="submit"
                                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-bold text-sm text-white hover:opacity-90"
                                        style="background:var(--brand);">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Perbarui
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

</body>
</html>