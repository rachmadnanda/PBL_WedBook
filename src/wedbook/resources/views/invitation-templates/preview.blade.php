@extends('layouts.app')

@section('title', 'Preview - ' . $template->template_name)

@section('content')
<div class="mb-6">
    <a href="{{ route('invitation-templates.index', $event) }}" class="text-amber-600 hover:text-amber-700 dark:text-amber-400 dark:hover:text-amber-300 text-sm font-medium flex items-center gap-2">
        <i class="fas fa-arrow-left"></i> Back to Templates
    </a>
    <h1 class="text-4xl font-bold text-gray-900 dark:text-white mt-4">Preview Template: {{ $template->template_name }}</h1>
    <p class="text-gray-600 dark:text-gray-400 mt-2">Showing preview for: <strong>{{ $guest->name }}</strong></p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Preview Area -->
    <div class="lg:col-span-2">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden">
            <!-- Invitation Preview -->
            <div class="p-0" style="background-color: {{ $template->background_color }}; min-height: 600px;" class="invitation-preview">
                <div class="p-12 h-full flex flex-col justify-between" style="color: {{ $template->text_color }}">
                    <!-- Top Section -->
                    <div class="text-center">
                        <div class="w-24 h-24 mx-auto mb-8 flex items-center justify-center rounded-full" style="background-color: {{ $template->accent_color }}20">
                            <i class="fas fa-ring text-5xl" style="color: {{ $template->accent_color }}"></i>
                        </div>

                        <!-- Couple Names -->
                        <div class="mb-8">
                            <p class="text-sm tracking-widest uppercase opacity-75 mb-2">We Joyfully Announce</p>
                            <h1 class="text-4xl font-bold mb-4">
                                <span style="color: {{ $template->accent_color }}">{{ $event->groom_name ?? 'Groom' }}</span> & 
                                <span style="color: {{ $template->accent_color }}">{{ $event->bride_name ?? 'Bride' }}</span>
                            </h1>
                            <p class="text-lg opacity-90">Are Getting Married!</p>
                        </div>

                        <!-- Event Details -->
                        <div class="my-8 p-4 rounded-lg" style="background-color: {{ $template->accent_color }}15">
                            <p class="text-sm mb-2">📅 {{ $event->event_date->format('l, F d, Y') }}</p>
                            <p class="text-sm mb-2">🕖 {{ $event->event_time->format('g:i A') }}</p>
                            @if($event->venue_name)
                                <p class="text-sm">📍 {{ $event->venue_name }}</p>
                            @endif
                        </div>

                        <!-- Invitation Message -->
                        <div class="my-8">
                            <p class="text-lg italic opacity-80">{{ $template->message }}</p>
                        </div>
                    </div>

                    <!-- Guest Info & QR Code -->
                    <div class="border-t pt-8" style="border-color: {{ $template->accent_color }}30">
                        <p class="text-center text-sm mb-4 opacity-75">Dear {{ $guest->name }},</p>
                        
                        @if($template->include_qr_code)
                            <div class="flex justify-center mb-4">
                                <div class="p-2 rounded-lg" style="background-color: white;">
                                    {!! QrCode::size(150)->generate($guest->qr_code) !!}
                                </div>
                            </div>
                        @endif

                        <p class="text-center text-xs opacity-75">Guest ID: {{ $guest->id }}</p>

                        @if($template->include_map_link && $event->google_maps_link)
                            <div class="mt-4 text-center">
                                <a href="{{ $event->google_maps_link }}" target="_blank" class="text-sm underline hover:opacity-75">
                                    📍 View Venue On Map
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar Info -->
    <aside class="space-y-6">
        <!-- Template Info -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-200 dark:border-gray-700">
            <h3 class="font-bold text-gray-900 dark:text-white mb-4">Template Info</h3>
            <div class="space-y-3 text-sm">
                <div>
                    <p class="text-gray-600 dark:text-gray-400">Template Name</p>
                    <p class="font-medium text-gray-900 dark:text-white">{{ $template->template_name }}</p>
                </div>
                <div>
                    <p class="text-gray-600 dark:text-gray-400">Background</p>
                    <div class="flex items-center gap-2 mt-1">
                        <div class="w-6 h-6 rounded border" style="background-color: {{ $template->background_color }}"></div>
                        <p class="font-mono text-xs">{{ $template->background_color }}</p>
                    </div>
                </div>
                <div>
                    <p class="text-gray-600 dark:text-gray-400">Text Color</p>
                    <div class="flex items-center gap-2 mt-1">
                        <div class="w-6 h-6 rounded border" style="background-color: {{ $template->text_color }}"></div>
                        <p class="font-mono text-xs">{{ $template->text_color }}</p>
                    </div>
                </div>
                <div>
                    <p class="text-gray-600 dark:text-gray-400">Accent Color</p>
                    <div class="flex items-center gap-2 mt-1">
                        <div class="w-6 h-6 rounded border" style="background-color: {{ $template->accent_color }}"></div>
                        <p class="font-mono text-xs">{{ $template->accent_color }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Preview Guest Info -->
        <div class="bg-blue-50 dark:bg-blue-900/20 rounded-2xl p-6 border border-blue-200 dark:border-blue-800">
            <h3 class="font-bold text-blue-900 dark:text-blue-300 mb-4">Preview Guest</h3>
            <div class="space-y-3 text-sm text-blue-800 dark:text-blue-200">
                <p><strong>Name:</strong> {{ $guest->name }}</p>
                <p><strong>Email:</strong> {{ $guest->email ?? 'N/A' }}</p>
                <p><strong>Phone:</strong> {{ $guest->phone }}</p>
                <p><strong>Category:</strong> {{ $guest->category ?? 'N/A' }}</p>
                <p><strong>QR Code:</strong> {{ Str::limit($guest->qr_code, 20) }}...</p>
            </div>
        </div>

        <!-- Features -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-200 dark:border-gray-700">
            <h3 class="font-bold text-gray-900 dark:text-white mb-4">Features</h3>
            <div class="space-y-2 text-sm">
                <label class="flex items-center gap-2">
                    <i class="fas fa-check" style="color: {{ $template->include_qr_code ? '#10b981' : '#d1d5db' }}"></i>
                    <span>QR Code: {{ $template->include_qr_code ? 'Enabled' : 'Disabled' }}</span>
                </label>
                <label class="flex items-center gap-2">
                    <i class="fas fa-check" style="color: {{ $template->include_map_link ? '#10b981' : '#d1d5db' }}"></i>
                    <span>Map Link: {{ $template->include_map_link ? 'Enabled' : 'Disabled' }}</span>
                </label>
            </div>
        </div>

        <!-- Actions -->
        <div class="space-y-2">
            <a href="{{ route('invitation-templates.edit', [$event, $template]) }}" class="w-full bg-amber-600 hover:bg-amber-700 text-white font-semibold py-2 px-4 rounded-lg transition block text-center">
                <i class="fas fa-edit mr-2"></i> Edit Template
            </a>
            <a href="{{ route('invitation-templates.index', $event) }}" class="w-full border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 font-semibold py-2 px-4 rounded-lg transition block text-center">
                <i class="fas fa-arrow-left mr-2"></i> Back
            </a>
        </div>
    </aside>
</div>

@endsection
