@extends('layouts.admin')

@section('title', $event->title . ' - Evently Curator')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="serif-font text-4xl text-stone-900 font-bold">{{ $event->title }}</h1>
            <p class="text-stone-500 mt-2 text-sm font-bold">Event Details & Management</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('events.edit', $event) }}" class="flex items-center gap-2 px-6 py-2 bg-[#7a5d47] text-white rounded-xl hover:bg-[#6a4f3d] transition-colors font-bold">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                Edit Event
            </a>
            <a href="{{ route('events.index') }}" class="flex items-center gap-2 border border-stone-200/60 bg-white text-stone-700 px-6 py-2 rounded-xl hover:bg-stone-50 transition font-bold">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-[#faf9f8] rounded-2xl shadow-sm border border-stone-200/60 p-6">
                <div class="mb-4">
                    <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest {{ $event->status == 'published' ? 'bg-green-100 text-green-700' : ($event->status == 'archived' ? 'bg-stone-200 text-stone-700' : 'bg-red-100 text-red-700') }}">
                        {{ ucfirst($event->status) }}
                    </span>
                </div>

                <div class="space-y-6">
                    @if($event->groom_name || $event->bride_name)
                        <div class="bg-gradient-to-r from-orange-50 to-amber-50 rounded-xl p-6 border border-amber-100">
                            <h3 class="text-[10px] font-bold text-amber-800 uppercase tracking-widest mb-3">👰 The Couple</h3>
                            <div class="space-y-2">
                                @if($event->groom_name)
                                    <p class="text-lg font-bold text-amber-950">🤵 {{ $event->groom_name }}</p>
                                @endif
                                @if($event->bride_name)
                                    <p class="text-lg font-bold text-amber-950">👰 {{ $event->bride_name }}</p>
                                @endif
                            </div>
                        </div>
                    @endif

                    <div>
                        <h3 class="text-[10px] font-bold text-stone-400 uppercase tracking-widest mb-2">Date & Time</h3>
                        <p class="text-2xl font-bold text-stone-900">{{ \Carbon\Carbon::parse($event->event_date)->format('l, d F Y') }}</p>
                        <p class="text-lg text-[#7a5d47] font-semibold">{{ \Carbon\Carbon::parse($event->event_time)->format('H:i') }}</p>
                    </div>

                    <div class="border-t border-stone-200/60 pt-6">
                        <h3 class="text-[10px] font-bold text-stone-400 uppercase tracking-widest mb-2">Venue</h3>
                        <p class="text-lg font-semibold text-stone-900 mb-2">{{ $event->venue_name }}</p>
                        <p class="text-stone-600 text-sm mb-3">{{ $event->venue_address }}</p>
                        @if($event->google_maps_link)
                            <a href="{{ $event->google_maps_link }}" target="_blank" class="inline-flex items-center gap-2 text-[#7a5d47] hover:text-[#6a4f3d] text-sm font-bold transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                View on Google Maps
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="bg-[#faf9f8] rounded-2xl shadow-sm border border-stone-200/60 p-6">
                <h2 class="text-xl font-bold text-stone-900 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-[#7a5d47]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Export Data
                </h2>
                <div class="grid grid-cols-2 gap-3">
                    <a href="{{ route('export.guest-list', $event) }}" class="bg-white border border-stone-200 text-stone-700 hover:bg-stone-50 px-4 py-2 rounded-xl text-sm text-center font-bold transition">
                        Guest List (CSV)
                    </a>
                    <a href="{{ route('export.guest-list-excel', $event) }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-xl text-sm text-center font-bold transition">
                        Guest List (Excel)
                    </a>
                    <a href="{{ route('export.checkin-report', $event) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl text-sm text-center font-bold transition">
                        Check-in Report (CSV)
                    </a>
                    <a href="{{ route('export.checkin-report-pdf', $event) }}" class="bg-blue-900 hover:bg-blue-950 text-white px-4 py-2 rounded-xl text-sm text-center font-bold transition">
                        Check-in Report (PDF)
                    </a>
                    <a href="{{ route('export.souvenir-report', $event) }}" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-xl text-sm text-center font-bold transition">
                        Souvenir Report (CSV)
                    </a>
                    <a href="{{ route('export.comprehensive', $event) }}" class="bg-[#7a5d47] hover:bg-[#6a4f3d] text-white px-4 py-2 rounded-xl text-sm text-center font-bold transition">
                        Full Report (CSV)
                    </a>
                    <a href="{{ route('export.comprehensive-pdf', $event) }}" class="bg-[#4b6c30] hover:bg-[#3f5a28] text-white px-4 py-2 rounded-xl text-sm text-center font-bold transition col-span-2">
                        Full Report (PDF)
                    </a>
                </div>
            </div>

            <div class="bg-[#faf9f8] rounded-2xl shadow-sm border border-stone-200/60 p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold text-stone-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-[#7a5d47]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path></svg>
                        Invitation Templates
                    </h2>
                    <a href="{{ route('invitation-templates.create', $event) }}" class="text-[#7a5d47] hover:text-[#6a4f3d] text-sm font-bold transition flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        New
                    </a>
                </div>
                @if($event->invitationTemplates && $event->invitationTemplates->count() > 0)
                    <div class="space-y-3">
                        @foreach($event->invitationTemplates as $template)
                            <div class="flex items-center justify-between p-4 bg-white rounded-xl border border-stone-200 hover:border-[#7a5d47] transition shadow-sm">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg shadow-sm" style="background-color: {{ $template->accent_color }}"></div>
                                    <div>
                                        <p class="font-bold text-stone-900 text-sm">{{ $template->template_name }}</p>
                                        <p class="text-xs text-stone-500">{{ Str::limit($template->message, 50) }}</p>
                                    </div>
                                </div>
                                <div class="flex gap-3">
                                    <a href="{{ route('invitation-templates.edit', [$event, $template]) }}" class="text-[#7a5d47] hover:text-[#6a4f3d] text-sm font-bold transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('invitation-templates.destroy', [$event, $template]) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-700 text-sm font-bold transition" onclick="return confirm('Delete this template?')">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 border border-dashed border-stone-300 bg-white rounded-xl">
                        <svg class="w-10 h-10 text-stone-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <p class="text-stone-500 font-medium text-sm mb-3">No templates created yet</p>
                        <a href="{{ route('invitation-templates.create', $event) }}" class="text-[#7a5d47] font-bold hover:underline text-sm">
                            + Create First Template
                        </a>
                    </div>
                @endif
            </div>
        </div>

        @if($event->cover_image)
        <div>
            <div class="bg-[#faf9f8] rounded-2xl shadow-sm border border-stone-200/60 p-2 sticky top-6">
                <img src="{{ asset('storage/' . $event->cover_image) }}" class="w-full h-auto rounded-xl" alt="{{ $event->title }}">
            </div>
        </div>
        @endif
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
        <div class="bg-white rounded-2xl shadow-sm border border-stone-200/60 p-6 text-center">
            <div class="serif-font text-4xl text-stone-800 mb-1">{{ $event->guests ? $event->guests->count() : 0 }}</div>
            <p class="text-[10px] font-bold text-stone-400 uppercase tracking-widest">Total Guests</p>
        </div>
        <div class="bg-[#ccfbf1] rounded-2xl shadow-sm border border-teal-100 p-6 text-center">
            <div class="serif-font text-4xl text-teal-900 mb-1">{{ $event->guests ? $event->guests->where('check_in_status', true)->count() : 0 }}</div>
            <p class="text-[10px] font-bold text-teal-800 uppercase tracking-widest">Checked In</p>
        </div>
        <div class="bg-[#fed7aa] rounded-2xl shadow-sm border border-orange-100 p-6 text-center">
            <div class="serif-font text-4xl text-orange-950 mb-1">{{ $event->guests ? $event->guests->where('souvenir_taken', true)->count() : 0 }}</div>
            <p class="text-[10px] font-bold text-orange-800 uppercase tracking-widest">Souvenir Given</p>
        </div>
        <div class="bg-[#7a5d47] rounded-2xl shadow-md p-6 text-center">
            <div class="serif-font text-4xl text-white mb-1">
                {{ ($event->guests && $event->guests->count() > 0) ? round(($event->guests->where('check_in_status', true)->count() / $event->guests->count()) * 100) : 0 }}%
            </div>
            <p class="text-[10px] font-bold text-white/80 uppercase tracking-widest">Attendance</p>
        </div>
    </div>
@endsection