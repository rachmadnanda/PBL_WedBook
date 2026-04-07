@extends('layouts.app')

@section('title', 'Preview - ' . $template->template_name)

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('invitation-templates.index', $event) }}" class="text-amber-600 hover:text-amber-700 text-sm font-medium flex items-center gap-2 mb-4">
            <i class="fas fa-arrow-left"></i> Back to Templates
        </a>
        <h1 class="text-4xl font-bold text-gray-900">Preview: {{ $template->template_name }}</h1>
        <p class="text-gray-600 mt-2">Showing for: <strong>{{ $guest->name }}</strong></p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Preview Area -->
        <div class="lg:col-span-3">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
                <!-- Invitation Preview -->
                <div class="p-12" style="background-color: {{ $template->background_color }}; min-height: 600px; color: {{ $template->text_color }}">
                    @if($template->template_image)
                        <div class="absolute inset-0" style="background-image: url('{{ asset('storage/' . $template->template_image) }}'); background-size: cover; opacity: 0.7;"></div>
                        <div class="relative z-10">
                    @endif

                    <div class="text-center mb-12">
                        <div class="w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6" style="background-color: {{ $template->accent_color }}20">
                            <i class="fas fa-ring text-4xl" style="color: {{ $template->accent_color }}"></i>
                        </div>

                        <!-- Couple Names -->
                        <div class="mb-8">
                            <h1 class="text-4xl font-bold mb-2">
                                <span style="color: {{ $template->accent_color }}">{{ $event->groom_name ?? 'Groom' }}</span> &
                                <span style="color: {{ $template->accent_color }}">{{ $event->bride_name ?? 'Bride' }}</span>
                            </h1>
                            <p class="text-lg opacity-90">Are Getting Married!</p>
                        </div>

                        <!-- Event Details -->
                        <div class="my-10 p-6 rounded-lg" style="background-color: {{ $template->accent_color }}15">
                            <p class="text-lg mb-3">📅 {{ $event->event_date->format('l, F d, Y') }}</p>
                            <p class="text-lg mb-3">🕖 {{ $event->event_time->format('g:i A') }}</p>
                            @if($event->venue_name)
                                <p class="text-lg">📍 {{ $event->venue_name }}</p>
                            @endif
                        </div>

                        <!-- Message -->
                        <p class="text-lg italic opacity-80 my-8">{{ $template->message }}</p>
                    </div>

                    <!-- Bottom Section -->
                    <div class="border-t pt-8" style="border-color: {{ $template->accent_color }}30">
                        <p class="text-center text-lg mb-6">Dear {{ $guest->name }},</p>

                        @if($template->include_qr_code)
                            <div class="flex justify-center mb-6">
                                <div class="p-3 rounded-lg bg-white">
                                    {!! QrCode::size(180)->generate($guest->qr_code) !!}
                                </div>
                            </div>
                        @endif

                        @if($template->include_map_link && $event->google_maps_link)
                            <div class="text-center">
                                <a href="{{ $event->google_maps_link }}" target="_blank" class="inline-block px-6 py-2 rounded-lg text-sm font-semibold" style="background-color: {{ $template->accent_color }}; color: white;">
                                    📍 View Venue On Map
                                </a>
                            </div>
                        @endif
                    </div>

                    @if($template->template_image)
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Template Details -->
            <div class="bg-white rounded-xl p-5 border border-gray-200">
                <h3 class="font-bold text-gray-900 mb-4">Template Info</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <p class="text-gray-600 font-semibold">Name</p>
                        <p class="text-gray-900">{{ $template->template_name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 font-semibold">Background</p>
                        <div class="flex items-center gap-2 mt-1">
                            <div class="w-6 h-6 rounded border" style="background-color: {{ $template->background_color }}"></div>
                            <span class="font-mono">{{ $template->background_color }}</span>
                        </div>
                    </div>
                    <div>
                        <p class="text-gray-600 font-semibold">Text Color</p>
                        <div class="flex items-center gap-2 mt-1">
                            <div class="w-6 h-6 rounded border" style="background-color: {{ $template->text_color }}"></div>
                            <span class="font-mono">{{ $template->text_color }}</span>
                        </div>
                    </div>
                    <div>
                        <p class="text-gray-600 font-semibold">Accent</p>
                        <div class="flex items-center gap-2 mt-1">
                            <div class="w-6 h-6 rounded border" style="background-color: {{ $template->accent_color }}"></div>
                            <span class="font-mono">{{ $template->accent_color }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Guest Preview -->
            <div class="bg-blue-50 rounded-xl p-5 border border-blue-200">
                <h3 class="font-bold text-blue-900 mb-4">Guest Preview</h3>
                <div class="text-sm text-blue-800 space-y-2">
                    <p><strong>Name:</strong><br>{{ $guest->name }}</p>
                    <p><strong>Email:</strong><br>{{ $guest->email ?? 'N/A' }}</p>
                    <p><strong>Phone:</strong><br>{{ $guest->phone }}</p>
                    <p><strong>Category:</strong><br>{{ $guest->category ?? 'N/A' }}</p>
                </div>
            </div>

            <!-- Features Status -->
            <div class="bg-white rounded-xl p-5 border border-gray-200">
                <h3 class="font-bold text-gray-900 mb-3">Features</h3>
                <div class="space-y-2 text-sm">
                    <label class="flex items-center gap-2">
                        <i class="fas {{ $template->include_qr_code ? 'fa-check text-green-600' : 'fa-times text-gray-400' }}"></i>
                        <span>QR Code</span>
                    </label>
                    <label class="flex items-center gap-2">
                        <i class="fas {{ $template->include_map_link ? 'fa-check text-green-600' : 'fa-times text-gray-400' }}"></i>
                        <span>Map Link</span>
                    </label>
                    <label class="flex items-center gap-2">
                        <i class="fas {{ $template->template_image ? 'fa-check text-green-600' : 'fa-times text-gray-400' }}"></i>
                        <span>Background Image</span>
                    </label>
                </div>
            </div>

            <!-- Actions -->
            <div class="space-y-2">
                <a href="{{ route('invitation-templates.edit', [$event, $template]) }}" class="block w-full bg-amber-600 hover:bg-amber-700 text-white font-bold py-2 rounded-lg transition text-center">
                    <i class="fas fa-edit mr-2"></i> Edit
                </a>
                <a href="{{ route('invitation-templates.index', $event) }}" class="block w-full bg-gray-100 hover:bg-gray-200 text-gray-900 font-bold py-2 rounded-lg transition text-center">
                    <i class="fas fa-arrow-left mr-2"></i> Back
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
