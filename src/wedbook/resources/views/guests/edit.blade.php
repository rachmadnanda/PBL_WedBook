<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Guest - Wedbook Curator</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Liberation+Serif&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Manrope', sans-serif; background-color: #ffffff; }
        .serif-font { font-family: 'Liberation Serif', serif; }
    </style>
</head>
<body class="flex h-screen overflow-hidden text-stone-900">

    <aside class="w-64 bg-[#f8f6f4] h-full flex flex-col shadow-[4px_0_24px_rgba(0,0,0,0.02)] z-20 flex-shrink-0">
        <div class="p-8 pb-4">
            <h1 class="serif-font text-2xl text-[#8b7355] mb-1">Wedbook</h1>
            <p class="text-[10px] text-stone-500 font-bold uppercase tracking-widest">The Heritage Curator</p>
        </div>

        <nav class="flex-1 px-4 pt-6 space-y-1">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-stone-600 hover:bg-stone-200/50 rounded-xl transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard
            </a>
            <a href="{{ route('events.index') }}" class="flex items-center gap-3 px-4 py-3 text-stone-600 hover:bg-stone-200/50 rounded-xl transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                Acara
            </a>
            <a href="{{ route('guests.index') }}" class="flex items-center gap-3 px-4 py-3 bg-white rounded-xl shadow-sm text-[#7a5d47] font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Daftar Tamu
            </a>
            <a href="{{ route('invitation-templates.home') }}" class="flex items-center gap-3 px-4 py-3 text-stone-600 hover:bg-stone-200/50 rounded-xl transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Template Undangan
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 text-stone-600 hover:bg-stone-200/50 rounded-xl transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                Reports
            </a>
        </nav>

        <div class="p-4 border-t border-stone-200 space-y-2">
            <a href="#" class="flex items-center gap-3 px-4 py-3 text-stone-600 hover:bg-stone-200/50 rounded-xl transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Help Center
            </a>
            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <button type="submit" class="flex items-center gap-3 px-4 py-3 text-stone-600 hover:bg-stone-200/50 rounded-xl transition-colors w-full">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 flex flex-col overflow-hidden bg-white">

        <div class="flex-1 overflow-y-auto">
            <header class="sticky top-0 bg-white border-b border-stone-200/60 px-8 py-6">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h1 class="serif-font text-3xl font-bold text-stone-900">Edit Guest</h1>
                        <p class="text-stone-600 text-sm mt-1">Update information for {{ $guest->name }}</p>
                    </div>
                    <a href="{{ route('guests.index') }}" class="inline-flex items-center gap-2 text-[#7a5d47] hover:text-[#6a4f3d] font-bold transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        Back
                    </a>
                </div>
            </header>

            <div class="px-8 py-6">
                @if ($errors->any())
                    <div class="mb-6 bg-red-50 border border-red-200/60 rounded-xl p-4">
                        <p class="text-red-700 font-bold text-sm mb-2">Please fix the following errors:</p>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li class="text-red-600 text-sm">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="bg-[#faf9f8] rounded-2xl border border-stone-200/60 p-8 max-w-2xl">
                    <form action="{{ route('guests.update', $guest) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-sm font-bold text-stone-900 mb-2">Select Event *</label>
                            <select name="event_id" class="w-full border border-stone-200/60 bg-white rounded-xl px-4 py-3 text-stone-900 font-medium focus:outline-none focus:ring-2 focus:ring-[#7a5d47]/20 focus:border-[#7a5d47] transition" required>
                                @foreach($events ?? [] as $event)
                                    <option value="{{ $event->id }}" {{ $guest->event_id == $event->id ? 'selected' : '' }}>
                                        {{ $event->title }} ({{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }})
                                    </option>
                                @endforeach
                            </select>
                            @error('event_id')<p class="text-red-600 text-sm mt-1 font-medium">{{ $message }}</p>@enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-stone-900 mb-2">Full Name *</label>
                                <input type="text" name="name" class="w-full border border-stone-200/60 bg-white rounded-xl px-4 py-3 text-stone-900 font-medium focus:outline-none focus:ring-2 focus:ring-[#7a5d47]/20 focus:border-[#7a5d47] transition" value="{{ old('name', $guest->name) }}" required>
                                @error('name')<p class="text-red-600 text-sm mt-1 font-medium">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-stone-900 mb-2">Phone Number *</label>
                                <input type="text" name="phone" class="w-full border border-stone-200/60 bg-white rounded-xl px-4 py-3 text-stone-900 font-medium focus:outline-none focus:ring-2 focus:ring-[#7a5d47]/20 focus:border-[#7a5d47] transition" value="{{ old('phone', $guest->phone) }}" required>
                                @error('phone')<p class="text-red-600 text-sm mt-1 font-medium">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-stone-900 mb-2">Email Address <span class="text-stone-400 font-normal">(Optional)</span></label>
                            <input type="email" name="email" class="w-full border border-stone-200/60 bg-white rounded-xl px-4 py-3 text-stone-900 font-medium focus:outline-none focus:ring-2 focus:ring-[#7a5d47]/20 focus:border-[#7a5d47] transition" value="{{ old('email', $guest->email) }}">
                            @error('email')<p class="text-red-600 text-sm mt-1 font-medium">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-stone-900 mb-2">Notes <span class="text-stone-400 font-normal">(Optional)</span></label>
                            <textarea name="notes" rows="4" class="w-full border border-stone-200/60 bg-white rounded-xl px-4 py-3 text-stone-900 font-medium focus:outline-none focus:ring-2 focus:ring-[#7a5d47]/20 focus:border-[#7a5d47] transition resize-none">{{ old('notes', $guest->notes) }}</textarea>
                            @error('notes')<p class="text-red-600 text-sm mt-1 font-medium">{{ $message }}</p>@enderror
                        </div>

                        <div class="flex justify-end gap-3 pt-6 border-t border-stone-200/60">
                            <a href="{{ route('guests.index') }}" class="px-6 py-3 border border-stone-200/60 bg-white text-stone-600 hover:bg-stone-100 rounded-xl font-bold transition">
                                Cancel
                            </a>
                            <button type="submit" class="px-6 py-3 bg-[#7a5d47] hover:bg-[#6a4f3d] text-white rounded-xl font-bold transition flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Update Guest
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </main>

</body>
</html>