@extends('layouts.main-layout')

@section('title', 'Dashboard')

@php
    $user = Auth::user();
    $souvenirRate = $totalGuests > 0 ? round(($totalSouvenirs / $totalGuests) * 100) : 0;
@endphp

@section('header')
<div>
    <p class="text-[10px] font-bold text-stone-500 uppercase tracking-widest mb-1">Dashboard Admin</p>
    <h2 class="serif-font text-3xl text-stone-900 font-bold">Selamat datang, {{ $user->name }}</h2>
</div>
<div class="flex items-center gap-4">
    <div class="text-right hidden sm:block">
        <p class="text-sm font-bold text-stone-900">{{ $user->name }}</p>
        <p class="text-[10px] font-bold text-stone-500 uppercase tracking-widest">{{ str_replace('_', ' ', $user->role) }}</p>
    </div>
    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=1c1917&color=fff" alt="Profile" class="w-10 h-10 rounded-full border border-stone-200">
</div>
@endsection

@section('content')
<div class="space-y-10">
    <div>
        <h1 class="serif-font text-5xl text-stone-900 mb-2">Ringkasan Event</h1>
        <p class="text-stone-500">Semua data di halaman ini tersambung langsung ke database per {{ now()->translatedFormat('d F Y') }}.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
        <div class="bg-[#fceded] rounded-2xl p-6 flex flex-col justify-between h-40">
            <p class="text-[10px] font-bold text-stone-600 uppercase tracking-widest">Total Acara</p>
            <div class="flex items-end gap-3">
                <span class="serif-font text-6xl text-[#7a5d47]">{{ $totalEvents }}</span>
                <span class="text-sm font-bold text-[#7a5d47] mb-2">{{ $totalTemplates }}<br>template</span>
            </div>
        </div>

        <div class="bg-[#7a5d47] rounded-2xl p-6 flex flex-col justify-between h-40 shadow-lg shadow-[#7a5d47]/20">
            <p class="text-[10px] font-bold text-white/80 uppercase tracking-widest">Total Tamu</p>
            <span class="serif-font text-6xl text-white">{{ number_format($totalGuests) }}</span>
        </div>

        <div class="bg-[#ccfbf1] rounded-2xl p-6 flex items-center justify-between h-40">
            <div class="flex flex-col justify-between h-full">
                <p class="text-[10px] font-bold text-teal-800 uppercase tracking-widest">Rata-Rata<br>Check-in</p>
                <span class="serif-font text-6xl text-teal-900">{{ $attendanceRate }}<span class="text-3xl">%</span></span>
            </div>
            <div class="relative w-20 h-20 flex items-center justify-center">
                <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                    <path class="text-teal-200" stroke-width="3" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                    <path class="text-teal-600" stroke-dasharray="{{ $attendanceRate }}, 100" stroke-width="3" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                </svg>
                <span class="absolute text-teal-900 font-bold text-xs">QR</span>
            </div>
        </div>

        <div class="bg-[#fed7aa] rounded-2xl p-6 flex flex-col justify-between h-40">
            <p class="text-[10px] font-bold text-orange-800 uppercase tracking-widest">Souvenir Diambil</p>
            <div>
                <span class="serif-font text-6xl text-orange-950 block leading-tight">{{ number_format($totalSouvenirs) }}</span>
                <span class="inline-block px-2 py-1 bg-orange-900/10 text-orange-800 text-[10px] font-bold rounded uppercase">{{ $souvenirRate }}% dari tamu</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        <div class="xl:col-span-2">
            <div class="flex items-center justify-between mb-6">
                <h3 class="serif-font text-3xl text-stone-900">Event Terbaru</h3>
                <a href="{{ route('events.index') }}" class="text-sm font-bold text-stone-500 hover:text-stone-900 uppercase tracking-widest underline">Lihat Semua</a>
            </div>

            <div class="bg-[#faf9f8] rounded-2xl overflow-hidden border border-stone-200/60">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-stone-200/50 text-[10px] font-bold text-stone-500 uppercase tracking-widest border-b border-stone-200/60">
                            <th class="px-6 py-4 font-bold">Acara</th>
                            <th class="px-6 py-4 font-bold">Check-in</th>
                            <th class="px-6 py-4 font-bold">Status</th>
                            <th class="px-6 py-4 text-right font-bold">Template</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200/60">
                        @forelse($recentEvents as $event)
                            @php
                                $guestCount = $event->guests_count ?? 0;
                                $checkedIn = $event->checked_in_guests_count ?? 0;
                                $eventRate = $guestCount > 0 ? round(($checkedIn / $guestCount) * 100) : 0;
                                $statusColor = match($event->status) {
                                    'published' => 'bg-blue-100 text-blue-700',
                                    'archived' => 'bg-stone-200 text-stone-600',
                                    default => 'bg-orange-100 text-orange-700',
                                };
                            @endphp
                            <tr class="hover:bg-white transition-colors">
                                <td class="px-6 py-5">
                                    <a href="{{ route('events.show', $event) }}" class="flex items-center gap-4 group">
                                        <div class="w-10 h-12 bg-stone-200 rounded-lg flex items-center justify-center text-stone-500 group-hover:bg-[#7a5d47] group-hover:text-white transition">
                                            <i class="fas fa-calendar-check"></i>
                                        </div>
                                        <div>
                                            <p class="font-bold text-sm text-stone-900 group-hover:text-[#7a5d47]">{{ $event->title }}</p>
                                            <p class="text-xs text-stone-500 mt-0.5">{{ $event->venue_name }} &middot; {{ $event->event_date->format('d M Y') }}</p>
                                        </div>
                                    </a>
                                </td>
                                <td class="px-6 py-5">
                                    <span class="serif-font text-2xl text-stone-900">{{ $checkedIn }}</span>
                                    <span class="text-xs text-stone-500 font-bold">/ {{ $guestCount }} tamu</span>
                                    <p class="text-[10px] text-stone-400 font-bold">{{ $eventRate }}%</p>
                                </td>
                                <td class="px-6 py-5">
                                    <span class="inline-block px-3 py-1 {{ $statusColor }} text-[10px] font-bold rounded-full uppercase">{{ $event->status }}</span>
                                </td>
                                <td class="px-6 py-5 text-right">
                                    <a href="{{ route('invitation-templates.index', $event) }}" class="inline-flex w-9 h-9 items-center justify-center rounded-full bg-[#7a5d47] text-white text-xs font-bold">
                                        {{ $event->invitation_templates_count }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-stone-500">
                                    Belum ada acara. <a href="{{ route('events.create') }}" class="font-bold text-[#7a5d47] hover:underline">Buat acara pertama</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="space-y-6">
            <div>
                <h3 class="serif-font text-3xl text-stone-900 mb-6">Aktivitas Tamu</h3>
                <div class="bg-stone-50/80 backdrop-blur-sm border border-stone-200 rounded-2xl p-6">
                    <div class="space-y-5 mb-6">
                        @forelse($recentGuests as $guest)
                            <div class="flex items-start gap-3">
                                <img class="w-10 h-10 rounded-full border-2 border-white shadow-sm" src="https://ui-avatars.com/api/?name={{ urlencode($guest->name) }}&background=7a5d47&color=fff" alt="{{ $guest->name }}">
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-stone-900">{{ $guest->name }}</p>
                                    <p class="text-[10px] font-bold text-stone-500 uppercase tracking-wide">
                                        {{ $guest->check_in_status ? 'Sudah check-in' : 'Belum check-in' }}
                                        @if($guest->event)
                                            di {{ $guest->event->title }}
                                        @endif
                                    </p>
                                    <p class="text-[10px] text-stone-400 mt-1">{{ optional($guest->updated_at)->diffForHumans() }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-stone-500">Belum ada data tamu.</p>
                        @endforelse
                    </div>

                    <a href="{{ route('guests.index') }}" class="block w-full py-3 bg-stone-200/50 hover:bg-stone-200 text-stone-600 text-[10px] font-bold uppercase tracking-widest rounded-xl transition-colors text-center">
                        Lihat Semua Tamu
                    </a>
                </div>
            </div>

            <a href="{{ route('events.create') }}" class="relative bg-[#7a5d47] rounded-2xl p-8 overflow-hidden group hover:shadow-lg transition-shadow cursor-pointer block">
                <div class="absolute -right-8 -top-8 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
                <div class="relative z-10">
                    <h4 class="serif-font text-3xl text-white mb-6">Buat acara<br>baru.</h4>
                    <div class="flex items-center gap-2 text-white border-b border-white/30 pb-2 w-max group-hover:border-white transition-colors">
                        <span class="text-[10px] font-bold uppercase tracking-widest">Create Event</span>
                        <i class="fas fa-arrow-right text-sm"></i>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection
