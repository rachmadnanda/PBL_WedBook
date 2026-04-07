<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invitation - {{ $event->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Georgia', serif; }
        .invitation-card { 
            background-attachment: fixed;
            background-size: cover;
        }
        @media print {
            .no-print { display: none; }
            .invitation-card { page-break-inside: avoid; }
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen py-8 px-4">
        <div class="max-w-2xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-8 no-print">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $event->title }}</h1>
                <p class="text-gray-600">Your Invitation</p>
            </div>

            <!-- Invitation Card -->
            <div class="invitation-card rounded-2xl shadow-2xl overflow-hidden" style="background-color: {{ $template->background_color }}; min-height: 700px; color: {{ $template->text_color }}">
                <div class="p-12 h-full flex flex-col justify-between">
                    <!-- Top Section -->
                    <div class="text-center">
                        <!-- Decorative Icon -->
                        <div class="w-24 h-24 mx-auto mb-8 flex items-center justify-center rounded-full" style="background-color: {{ $template->accent_color }}20">
                            <i class="fas fa-ring text-5xl" style="color: {{ $template->accent_color }}"></i>
                        </div>

                        <!-- Couple Names -->
                        <div class="mb-8">
                            <p class="text-sm tracking-widest uppercase opacity-75 mb-2 no-print" style="letter-spacing: 0.15em;">Together With Their Parents</p>
                            <h1 class="text-5xl font-bold mb-4">
                                <span style="color: {{ $template->accent_color }}">{{ $event->groom_name ?? 'Groom Name' }}</span>
                            </h1>
                            <p class="text-2xl opacity-75 mb-4">&</p>
                            <h1 class="text-5xl font-bold mb-6">
                                <span style="color: {{ $template->accent_color }}">{{ $event->bride_name ?? 'Bride Name' }}</span>
                            </h1>
                            <p class="text-xl opacity-90">Request the Honour of Your Presence</p>
                        </div>

                        <!-- Invitation Message -->
                        <div class="my-8 p-6 rounded-lg" style="background-color: {{ $template->accent_color }}15">
                            <p class="text-lg italic">{{ $template->message }}</p>
                        </div>

                        <!-- Event Details -->
                        <div class="my-8 space-y-4">
                            <div>
                                <p class="text-sm opacity-75 mb-1">📅 DATE</p>
                                <p class="text-xl font-semibold">{{ $event->event_date->format('l, F d, Y') }}</p>
                            </div>
                            <div>
                                <p class="text-sm opacity-75 mb-1">🕖 TIME</p>
                                <p class="text-xl font-semibold">{{ $event->event_time->format('g:i A') }}</p>
                            </div>
                            @if($event->venue_name)
                                <div>
                                    <p class="text-sm opacity-75 mb-1">📍 VENUE</p>
                                    <p class="text-xl font-semibold">{{ $event->venue_name }}</p>
                                    <p class="text-sm opacity-75 mt-1">{{ $event->venue_address }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Bottom Section - Guest Info & QR -->
                    <div class="border-t pt-8" style="border-color: {{ $template->accent_color }}30">
                        <!-- Guest Name -->
                        <p class="text-center text-lg font-semibold mb-6">Dear {{ $guest->name }},</p>

                        <!-- QR Code -->
                        @if($template->include_qr_code)
                            <div class="flex justify-center mb-6">
                                <div class="p-4 rounded-lg" style="background-color: white;">
                                    {!! QrCode::size(200)->generate(route('invitation.show', [$event->slug, $guest->id])) !!}
                                </div>
                            </div>
                            <p class="text-center text-xs opacity-75 mb-4">Scan for check-in</p>
                        @endif

                        <!-- Map Link -->
                        @if($template->include_map_link && $event->google_maps_link)
                            <div class="mt-4 text-center">
                                <a href="{{ $event->google_maps_link }}" target="_blank" class="inline-block px-6 py-2 rounded-lg text-sm font-semibold transition" style="background-color: {{ $template->accent_color }}; color: white; border: 2px solid {{ $template->accent_color }}">
                                    📍 View Venue On Map
                                </a>
                            </div>
                        @endif

                        <!-- RSVP Status -->
                        <div class="mt-6 text-center text-xs opacity-75">
                            <p>Reference: {{ $guest->id }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Actions -->
            <div class="mt-8 flex justify-center gap-4 no-print">
                <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition flex items-center gap-2">
                    <i class="fas fa-print"></i> Print
                </button>
                <button onclick="downloadInvitation()" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg transition flex items-center gap-2">
                    <i class="fas fa-download"></i> Download
                </button>
                <a href="{{ url('/') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg transition flex items-center gap-2">
                    <i class="fas fa-home"></i> Home
                </a>
            </div>

            <!-- Event Info -->
            <div class="mt-8 text-center text-gray-600 text-sm no-print">
                <p>
                    Event: <strong>{{ $event->title }}</strong> •
                    Guest: <strong>{{ $guest->name }}</strong>
                </p>
            </div>
        </div>
    </div>

    <script>
        function downloadInvitation() {
            alert('Download feature coming soon!');
            // TODO: Implement PDF download using Laravel-TCPDF or similar
        }
    </script>
</body>
</html>
