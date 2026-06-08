@extends('layouts.app')

@section('title', 'Preview - ' . $template->template_name)

@php
    $eventDisplay = \App\Services\SimpleTemplateBuilder::eventDisplay($event);
@endphp

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('invitation-templates.index', $event) }}" class="text-amber-600 hover:text-amber-700 text-sm font-medium flex items-center gap-2 mb-4">
            <i class="fas fa-arrow-left"></i> Back to Templates
        </a>
        <h1 class="text-4xl font-bold text-gray-900">{{ $template->template_name }}</h1>
        <p class="text-gray-600 mt-2">Event: <strong>{{ $event->title }}</strong></p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Template Preview (Main) -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200 sticky top-20 h-fit">
            <div class="p-8" style="background-color: {{ $template->background_color }}; min-height: 400px; color: {{ $template->text_color }}; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center;">
                @if($template->template_image)
                    <div class="absolute inset-0" style="background-image: url('{{ asset('storage/' . $template->template_image) }}'); background-size: cover; opacity: 0.5;"></div>
                    <div class="relative z-10 w-full">
                @endif

                    <div class="mb-6">
                        <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4" style="background-color: {{ $template->accent_color }};">
                            <i class="fas fa-ring text-3xl text-white"></i>
                        </div>
                        <h2 class="text-3xl font-bold" style="color: {{ $template->accent_color }}">
                            {{ $eventDisplay['page_title'] }}
                        </h2>
                        <p class="text-sm opacity-90 mt-2">{{ $eventDisplay['eyebrow'] }}</p>
                    </div>

                    <div class="my-6 text-sm">
                        <p class="mb-1">📅 {{ $event->event_date->format('d M Y') }}</p>
                        <p>🕖 {{ $event->event_time->format('H:i') }}</p>
                    </div>

                    @if($event->venue_name)
                        <p class="text-sm mb-3">📍 {{ $event->venue_name }}</p>
                    @endif

                    <p class="text-sm italic opacity-90">{{ $template->message }}</p>

                    @if($template->include_map_link && $event->google_maps_link)
                        <a href="{{ $event->google_maps_link }}" target="_blank" class="text-xs mt-4 px-3 py-1 rounded bg-white text-gray-900 hover:bg-gray-100 transition" style="display: inline-block;">
                            📍 View Location
                        </a>
                    @endif

                    @if($template->include_qr_code)
                        <div class="mt-6 pt-6 border-t" style="border-color: {{ $template->accent_color }}40">
                            <p class="text-xs mb-2 opacity-75">Scan to Check In:</p>
                            <div class="bg-white rounded p-2 inline-block">
                                {!! QrCode::size(80)->generate(route('invitation.show', ['eventSlug' => $event->slug, 'guestId' => 1])) !!}
                            </div>
                        </div>
                    @endif

                @if($template->template_image)
                    </div>
                @endif
            </div>
        </div>

        <!-- Guest List & Info -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Template Info -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Template Details</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Name:</span>
                        <strong class="text-gray-900">{{ $template->template_name }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Status:</span>
                        <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Active</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">QR Code:</span>
                        <span class="text-gray-900">{{ $template->include_qr_code ? '✅ Yes' : '❌ No' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Map Link:</span>
                        <span class="text-gray-900">{{ $template->include_map_link ? '✅ Yes' : '❌ No' }}</span>
                    </div>
                </div>
            </div>

            <!-- Guest Count Summary -->
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-4 border border-blue-200">
                    <p class="text-2xl font-bold text-blue-700">{{ $event->guests->count() }}</p>
                    <p class="text-sm text-blue-600">Total Guests</p>
                </div>
                <div class="bg-gradient-to-br from-amber-50 to-amber-100 rounded-xl p-4 border border-amber-200">
                    <p class="text-2xl font-bold text-amber-700">{{ $template->id }}</p>
                    <p class="text-sm text-amber-600">Template ID</p>
                </div>
            </div>

            <!-- Guest List -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-amber-500 to-orange-600 px-6 py-4">
                    <h3 class="font-bold text-white flex items-center gap-2">
                        <i class="fas fa-users"></i> Guest List ({{ $event->guests->count() }})
                    </h3>
                </div>
                <div class="max-h-96 overflow-y-auto">
                    @forelse($event->guests as $g)
                        <div class="px-6 py-3 border-b border-gray-200 hover:bg-gray-50 transition flex justify-between items-center group">
                            <div class="flex-1">
                                <p class="font-medium text-gray-900">{{ $g->name }}</p>
                                <p class="text-xs text-gray-600">{{ $g->email ?? 'No email' }}</p>
                                @if($g->category)
                                    <span class="inline-block mt-1 px-2 py-0.5 text-xs rounded-full bg-blue-100 text-blue-700">
                                        {{ $g->category }}
                                    </span>
                                @endif
                            </div>
                            <a href="{{ route('invitation.show', ['eventSlug' => $event->slug, 'guestId' => $g->id]) }}" target="_blank" class="text-amber-600 hover:text-amber-700 opacity-0 group-hover:opacity-100 transition">
                                <i class="fas fa-external-link-alt text-sm"></i>
                            </a>
                        </div>
                    @empty
                        <div class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-user-slash text-3xl mb-3 opacity-30"></i>
                            <p class="text-sm">No guests added yet</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 space-y-3">
                <a href="{{ route('invitation-templates.edit', [$event, $template]) }}" class="block w-full bg-amber-600 hover:bg-amber-700 text-white font-bold py-2 rounded-lg transition text-center">
                    <i class="fas fa-edit mr-2"></i> Edit Template
                </a>
                <form action="{{ route('invitation-templates.destroy', [$event, $template]) }}" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-full bg-red-50 hover:bg-red-100 text-red-700 font-bold py-2 rounded-lg transition border border-red-200" onclick="return confirm('Delete this template?')">
                        <i class="fas fa-trash mr-2"></i> Delete Template
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
