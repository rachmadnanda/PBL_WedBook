<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guests - Wedbook Curator</title>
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
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 bg-[#7a5d47] text-white rounded-xl hover:bg-[#6a4f3d] transition-colors font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Log out
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-full overflow-hidden bg-white">
        
        <header class="h-20 px-10 flex items-center justify-between flex-shrink-0 border-b border-stone-200/60">
            <div>
                <h2 class="serif-font text-2xl text-stone-900 font-bold">Guest List</h2>
                <p class="text-xs text-stone-500 mt-1">Manage all your event guests</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('guests.import-form') }}" class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-colors font-bold text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Import
                </a>
                <a href="{{ request('event_id') ? route('export.guests-by-event-excel', request('event_id')) : route('export.all-guests-excel') }}" class="flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-xl hover:bg-green-700 transition-colors font-bold text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4-4m0 0l-4 4m4-4v12"></path></svg>
                    Export
                </a>
                <a href="{{ route('guests.create') }}" class="flex items-center gap-2 px-5 py-2 bg-[#7a5d47] text-white rounded-xl hover:bg-[#6a4f3d] transition-colors font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Add Guest
                </a>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-10 pt-6">
            
            @if(session('success'))
                <div class="mb-6 bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <div class="bg-[#faf9f8] rounded-2xl overflow-hidden border border-stone-200/60 p-6 mb-6">
                <form method="GET" class="flex gap-3 flex-wrap items-end">
                    <div class="flex-1 min-w-64">
                        <label class="block text-stone-900 font-bold mb-2 text-sm">Filter by Event</label>
                        <select name="event_id" class="w-full border border-stone-200/60 bg-white rounded-xl px-4 py-3 text-stone-900 focus:outline-none focus:border-[#7a5d47] focus:ring-1 focus:ring-[#7a5d47] transition">
                            <option value="">All Events</option>
                            @foreach($events ?? [] as $event)
                                <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                    {{ $event->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="flex items-center gap-2 bg-[#7a5d47] hover:bg-[#6a4f3d] text-white px-5 py-3 rounded-xl transition font-bold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 010-2h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                        Filter
                    </button>
                    <a href="{{ route('guests.index') }}" class="border border-stone-200/60 bg-white text-stone-600 hover:bg-stone-100 px-5 py-3 rounded-xl transition font-bold">
                        Reset
                    </a>
                </form>
            </div>

            <div class="bg-[#faf9f8] rounded-2xl overflow-hidden border border-stone-200/60">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-stone-200/50 text-[10px] font-bold text-stone-500 uppercase tracking-widest border-b border-stone-200/60">
                            <th class="px-6 py-4 font-bold">Name</th>
                            <th class="px-6 py-4 font-bold">Phone</th>
                            <th class="px-6 py-4 font-bold">Event</th>
                            <th class="px-6 py-4 font-bold">Check-in</th>
                            <th class="px-6 py-4 font-bold">Souvenir</th>
                            <th class="px-6 py-4 text-right font-bold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200/60">
                        @forelse($guests as $guest)
                        <tr class="hover:bg-white transition-colors">
                            <td class="px-6 py-5">
                                <p class="font-bold text-sm text-stone-900">{{ $guest->name }}</p>
                            </td>
                            <td class="px-6 py-5 text-stone-600 text-sm">
                                {{ $guest->phone }}
                            </td>
                            <td class="px-6 py-5 text-stone-600 text-sm">
                                {{ $guest->event->title ?? '-' }}
                            </td>
                            <td class="px-6 py-5">
                                @if($guest->check_in_status)
                                    <span class="inline-block px-3 py-1 bg-green-100 text-green-700 text-[10px] font-bold rounded-full uppercase">
                                        {{ \Carbon\Carbon::parse($guest->check_in_at)->format('d M H:i') }}
                                    </span>
                                @else
                                    <span class="inline-block px-3 py-1 bg-stone-200 text-stone-600 text-[10px] font-bold rounded-full uppercase">Pending</span>
                                @endif
                            </td>
                            <td class="px-6 py-5">
                                @if($guest->souvenir_taken)
                                    <span class="inline-block px-3 py-1 bg-amber-100 text-amber-700 text-[10px] font-bold rounded-full uppercase">Taken</span>
                                @else
                                    <span class="inline-block px-3 py-1 bg-stone-200 text-stone-600 text-[10px] font-bold rounded-full uppercase">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-5 text-right">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('guests.edit', $guest) }}" class="text-[#7a5d47] hover:text-[#6a4f3d] transition" title="Edit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    <a href="{{ route('guest.show', $guest->qr_code) }}" target="_blank" class="text-blue-600 hover:text-blue-700 transition" title="QR Code">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                    </a>
                                    <form action="{{ route('guests.destroy', $guest) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-700 transition" onclick="return confirm('Delete this guest?')" title="Delete">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <svg class="w-16 h-16 text-stone-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                    <p class="text-stone-600 font-medium">No guests yet</p>
                                    <a href="{{ route('guests.create') }}" class="inline-block mt-3 text-[#7a5d47] font-bold hover:underline">+ Add your first guest</a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($guests->count() > 0)
            <div class="mt-6 flex justify-center">
                {{ $guests->links() }}
            </div>
            @endif

        </div>

    </main>

    <button class="fixed bottom-8 right-8 w-14 h-14 bg-[#7a5d47] text-white rounded-full shadow-xl shadow-[#7a5d47]/30 flex items-center justify-center hover:scale-105 active:scale-95 transition-all lg:hidden z-50">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
    </button>

</body>
</html>
