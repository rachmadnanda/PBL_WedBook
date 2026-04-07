<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invitation - {{ $event->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Georgia', serif; background: linear-gradient(135deg, #fef3c7 0%, #fdi3b1 100%); }
        @media print {
            .no-print { display: none; }
            body { background: white; }
        }
    </style>
</head>
<body class="min-h-screen py-8 px-4">
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-8 no-print">
            <h1 class="text-4xl font-bold text-amber-900">{{ $event->title }}</h1>
            <p class="text-amber-700 mt-2">Your Personal Invitation</p>
        </div>

        <!-- Invitation Card -->
        <div class="rounded-2xl shadow-2xl overflow-hidden" style="background-color: {{ $template->background_color }}; min-height: 700px; color: {{ $template->text_color }}">
            <div class="p-12 h-full flex flex-col justify-between relative">
                @if($template->template_image)
                    <img src="{{ asset('storage/' . $template->template_image) }}" alt="Template" class="absolute inset-0 w-full h-full object-cover opacity-20">
                    <div class="relative z-10">
                @endif

                <!-- Top Content -->
                <div class="text-center">
                    <!-- Icon -->
                    <div class="w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-8" style="background-color: {{ $template->accent_color }}20">
                        <i class="fas fa-ring text-4xl" style="color: {{ $template->accent_color }}"></i>
                    </div>

                    <!-- Main Text -->
                    <div class="mb-10">
                        <p class="text-sm tracking-widest uppercase opacity-75 mb-4">Together with their parents</p>
                        <h1 class="text-5xl font-bold mb-4">
                            <span style="color: {{ $template->accent_color }}">{{ $event->groom_name ?? 'Groom' }}</span>
                        </h1>
                        <p class="text-3xl opacity-75">&</p>
                        <h1 class="text-5xl font-bold mt-4">
                            <span style="color: {{ $template->accent_color }}">{{ $event->bride_name ?? 'Bride' }}</span>
                        </h1>
                        <p class="text-xl mt-6 opacity-90">Request the honour of your presence</p>
                    </div>

                    <!-- Invitation Message -->
                    <div class="my-8 p-6 rounded-lg" style="background-color: {{ $template->accent_color }}15">
                        <p class="text-lg italic">{{ $template->message }}</p>
                    </div>

                    <!-- Event Details -->
                    <div class="my-10 space-y-6">
                        <div>
                            <p class="text-sm font-semibold opacity-75 uppercase">Date</p>
                            <p class="text-2xl font-bold">{{ $event->event_date->format('l, F d, Y') }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold opacity-75 uppercase">Time</p>
                            <p class="text-2xl font-bold">{{ $event->event_time->format('g:i A') }}</p>
                        </div>
                        @if($event->venue_name)
                            <div>
                                <p class="text-sm font-semibold opacity-75 uppercase">Venue</p>
                                <p class="text-2xl font-bold">{{ $event->venue_name }}</p>
                                @if($event->venue_address)
                                    <p class="text-sm opacity-75 mt-2">{{ $event->venue_address }}</p>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Bottom Content -->
                <div class="border-t pt-8" style="border-color: {{ $template->accent_color }}30">
                    <!-- Guest Name -->
                    <p class="text-center text-xl font-semibold mb-8">Dear, {{ $guest->name }}</p>

                    <!-- QR Code -->
                    @if($template->include_qr_code)
                        <div class="flex justify-center mb-6">
                            <div class="p-4 rounded-lg bg-white">
                                {!! QrCode::size(200)->generate(route('invitation.show', [$event->slug, $guest->id])) !!}
                            </div>
                        </div>
                        <p class="text-center text-sm opacity-75 mb-6">Scan QR code for check-in</p>
                    @endif

                    <!-- Map Link -->
                    @if($template->include_map_link && $event->google_maps_link)
                        <div class="text-center">
                            <a href="{{ $event->google_maps_link }}" target="_blank" class="inline-block px-8 py-3 rounded-lg font-semibold transition" style="background-color: {{ $template->accent_color }}; color: white;">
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

        <!-- Footer Actions -->
        <div class="mt-8 flex gap-4 justify-center no-print">
            <button onclick="window.print()" class="bg-amber-600 hover:bg-amber-700 text-white font-semibold px-6 py-3 rounded-lg transition flex items-center gap-2">
                <i class="fas fa-print"></i> Print
            </button>
            <a href="{{ url('/') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-semibold px-6 py-3 rounded-lg transition flex items-center gap-2">
                <i class="fas fa-home"></i> Home
            </a>
        </div>

        <!-- Footer Info -->
        <div class="mt-8 text-center text-gray-600 text-sm no-print">
            <p>{{ $event->title }} • Guest: {{ $guest->name }} • ID: {{ $guest->id }}</p>
        </div>
    </div>
</body>
</html>
