<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Admin - Evently SuperAdmin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Merriweather:wght@400;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            background-color: #ffffff;
        }

        .serif-font {
            font-family: 'Merriweather', serif;
            font-weight: 700;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
        }
    </style>
</head>

<body class="flex h-screen overflow-hidden text-stone-900">

    <aside class="w-64 bg-[#f8f6f4] h-full flex flex-col shadow-[4px_0_24px_rgba(0,0,0,0.02)] z-20 flex-shrink-0">
        <div class="p-8 pb-4">
            <h1 class="serif-font text-2xl text-[#8b7355] mb-1">Evently</h1>
            <p class="text-[10px] text-stone-500 font-bold uppercase tracking-widest">SuperAdmin</p>
        </div>

        <nav class="flex-1 px-4 pt-6 space-y-1">
            <a href="{{ route('superadmin.dashboard') }}"
                class="flex items-center gap-3 px-4 py-3 text-stone-600 hover:bg-stone-200/50 rounded-xl transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                    </path>
                </svg>
                Dasbor
            </a>
            <a href="{{ route('superadmin.pending-events') }}"
                class="flex items-center gap-3 px-4 py-3 text-stone-600 hover:bg-stone-200/50 rounded-xl transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                    </path>
                </svg>
                Persetujuan Acara
            </a>
            <a href="{{ route('superadmin.admins.index') }}"
                class="flex items-center gap-3 px-4 py-3 bg-white rounded-xl shadow-sm text-[#7a5d47] font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                    </path>
                </svg>
                Kelola Admin
            </a>
        </nav>

        <div class="p-4 border-t border-stone-200 space-y-2">
            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-3 px-4 py-3 bg-[#7a5d47] text-white rounded-xl hover:bg-[#6a4f3d] transition-colors font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                        </path>
                    </svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-full overflow-hidden bg-white">

        <header class="h-20 px-10 flex items-center justify-between flex-shrink-0">
            <div>
                <h2 class="text-2xl text-stone-900 font-bold">Edit Admin: {{ $admin->name }}</h2>
            </div>
            <div class="flex items-center gap-4">
                <div class="text-right">
                    <p class="text-sm font-bold text-stone-900">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] font-bold text-stone-500 uppercase tracking-widest">SuperAdmin</p>
                </div>
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=1c1917&color=fff"
                    alt="Profile" class="w-10 h-10 rounded-full border border-stone-200">
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-10 pt-4">

            <div class="max-w-2xl">
                <div class="bg-white border border-stone-200 rounded-2xl p-8">
                    <form method="POST" action="{{ route('superadmin.admins.update', $admin) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        @if($errors->any())
                            <div class="p-4 bg-red-50 border border-red-200 rounded-lg">
                                <p class="text-red-800 font-bold mb-2">Silakan perbaiki kesalahan berikut:</p>
                                <ul class="list-disc list-inside space-y-1 text-red-700">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Name -->
                        <div>
                            <label for="name" class="block text-sm font-bold text-stone-900 mb-2">Nama Lengkap</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $admin->name) }}" required
                                class="w-full px-4 py-2 border border-stone-200 rounded-lg focus:ring-2 focus:ring-[#7a5d47] focus:border-transparent">
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-bold text-stone-900 mb-2">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $admin->email) }}"
                                required
                                class="w-full px-4 py-2 border border-stone-200 rounded-lg focus:ring-2 focus:ring-[#7a5d47] focus:border-transparent">
                        </div>

                        <!-- Password (optional) -->
                        <div>
                            <label for="password" class="block text-sm font-bold text-stone-900 mb-2">Password
                                (kosongkan jika tidak ingin diubah)</label>
                            <input type="password" id="password" name="password"
                                class="w-full px-4 py-2 border border-stone-200 rounded-lg focus:ring-2 focus:ring-[#7a5d47] focus:border-transparent"
                                placeholder="Password baru">
                        </div>

                        <!-- Password Confirmation -->
                        <div>
                            <label for="password_confirmation"
                                class="block text-sm font-bold text-stone-900 mb-2">Konfirmasi Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                class="w-full px-4 py-2 border border-stone-200 rounded-lg focus:ring-2 focus:ring-[#7a5d47] focus:border-transparent">
                        </div>

                        <!-- Buttons -->
                        <div class="flex gap-3 pt-4">
                            <button type="submit"
                                class="flex-1 px-4 py-2 bg-[#7a5d47] text-white font-bold rounded-lg hover:bg-[#6a4f3d] transition-colors">
                                Perbarui Admin
                            </button>
                            <a href="{{ route('superadmin.admins.index') }}"
                                class="flex-1 px-4 py-2 text-[#7a5d47] border border-[#7a5d47] font-bold rounded-lg hover:bg-[#7a5d47] hover:text-white transition-colors text-center">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

</body>

</html>