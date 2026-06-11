@extends('layouts.main-layout')

@section('title', 'Templat Undangan')

@section('header')
<div>
    <h2 class="text-xl font-bold" style="color:var(--text-main);">Templat Undangan</h2>
    <p class="text-xs mt-0.5" style="color:var(--text-hint);">Pilih acara untuk membuat dan mengelola templat undangan</p>
</div>
<a href="{{ route('events.index') }}" class="btn-outline">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
    </svg>
    Semua Acara
</a>
@endsection

@section('content')

@if($events->count() > 0)
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
    @foreach($events as $event)
    @php
        $templateCount = $event->invitationTemplates()->count();
        $guestCount    = $event->guests()->count();
        $statusMap     = [
            'published' => ['label'=>'Aktif',    'bg'=>'#d1fae5','color'=>'#065f46'],
            'active'    => ['label'=>'Aktif',    'bg'=>'#d1fae5','color'=>'#065f46'],
            'draft'     => ['label'=>'Draf',     'bg'=>'#f5f5f4','color'=>'#78716c'],
            'completed' => ['label'=>'Selesai',  'bg'=>'#e0f2fe','color'=>'#075985'],
        ];
        $sm = $statusMap[$event->status] ?? ['label'=>ucfirst($event->status),'bg'=>'#f5f5f4','color'=>'#78716c'];

        $activeTemplate = $event->activeTemplate();
        $coverImg = null;
        $presetBackground = null;

        if ($activeTemplate) {
            if ($activeTemplate->template_image) {
                $coverImg = asset('storage/' . $activeTemplate->template_image);
            } else {
                $customFields = is_array($activeTemplate->custom_fields) 
                    ? $activeTemplate->custom_fields 
                    : (json_decode($activeTemplate->custom_fields ?? '[]', true) ?: []);
                $presetKey = $customFields['design_preset'] ?? 'midnight_elegant';
                $presets = \App\Services\SimpleTemplateBuilder::getPresets();
                $theme = $presets['templates'][$presetKey] ?? $presets['templates']['midnight_elegant'];
                $presetBackground = $theme['background'] ?? null;
            }
        }

        if (!$coverImg && !$presetBackground && $event->cover_image) {
            $coverImg = asset('storage/' . $event->cover_image);
        }
    @endphp
    <div class="card overflow-hidden card-hover flex flex-col">

        {{-- Cover header --}}
        <div class="relative h-36 overflow-hidden flex-shrink-0"
             style="{{ $presetBackground ? $presetBackground : 'background:linear-gradient(135deg, var(--brand-light) 0%, var(--brand-border) 100%);' }}">
            @if($coverImg)
            <img src="{{ $coverImg }}"
                 class="absolute inset-0 w-full h-full object-cover opacity-60">
            @endif
            <div class="absolute inset-0"
                 style="background:linear-gradient(to top, rgba(0,0,0,.4), transparent);"></div>
            <div class="absolute bottom-3 left-4 right-4">
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full"
                      style="background:{{ $sm['bg'] }}; color:{{ $sm['color'] }};">
                    {{ $sm['label'] }}
                </span>
            </div>
        </div>

        <div class="p-5 flex-1 flex flex-col">
            {{-- Judul --}}
            <h3 class="font-bold text-base mb-1" style="color:var(--text-main);">{{ $event->title }}</h3>
            <div class="space-y-1 mb-4">
                <div class="flex items-center gap-2 text-xs" style="color:var(--text-muted);">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                    </svg>
                    {{ $event->event_date->translatedFormat('d M Y') }}
                </div>
                <div class="flex items-center gap-2 text-xs" style="color:var(--text-muted);">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                    </svg>
                    <span class="truncate">{{ $event->venue_name }}</span>
                </div>
            </div>

            {{-- Statistik mini --}}
            <div class="grid grid-cols-2 gap-3 mb-5">
                <div class="text-center p-3 rounded-xl" style="background:var(--brand-light); border:1px solid var(--brand-border);">
                    <p class="text-2xl font-bold" style="color:var(--brand);">{{ $templateCount }}</p>
                    <p class="text-[10px] font-bold uppercase tracking-widest mt-0.5" style="color:var(--text-hint);">Templat</p>
                </div>
                <div class="text-center p-3 rounded-xl" style="background:var(--border-subtle); border:1px solid var(--border);">
                    <p class="text-2xl font-bold" style="color:var(--text-main);">{{ $guestCount }}</p>
                    <p class="text-[10px] font-bold uppercase tracking-widest mt-0.5" style="color:var(--text-hint);">Tamu</p>
                </div>
            </div>

            <div class="mt-auto">
                <a href="{{ route('invitation-templates.index', $event) }}"
                   class="btn-brand w-full justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                    </svg>
                    Kelola Templat
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>

@else
{{-- Empty state --}}
<div class="flex flex-col items-center justify-center py-20 text-center">
    <div class="w-20 h-20 rounded-full flex items-center justify-center mb-5"
         style="background:var(--brand-light);">
        <svg class="w-10 h-10" style="color:var(--brand);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
        </svg>
    </div>
    <h2 class="text-xl font-bold mb-2" style="color:var(--text-main);">Belum Ada Acara</h2>
    <p class="text-sm mb-6" style="color:var(--text-hint);">
        Buat acara terlebih dahulu untuk mulai membuat templat undangan.
    </p>
    <a href="{{ route('events.create') }}" class="btn-brand">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
        </svg>
        Buat Acara Baru
    </a>
</div>
@endif

@endsection