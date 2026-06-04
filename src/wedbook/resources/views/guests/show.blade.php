<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $guest->name }} - Wedding Invitation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #f5f0e8 0%, #e8e0d5 100%); }
        .font-serif { font-family: 'Playfair Display', serif; }
        .qr-card { animation: fadeInUp 0.6s ease-out; }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full qr-card">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            <div class="bg-gradient-to-r from-[#d4b88c] to-[#c4a26a] p-6 text-center">
                <div class="w-20 h-20 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-ring text-white text-3xl"></i>
                </div>
                <h1 class="text-2xl font-serif font-bold text-white">Wedding Invitation</h1>
                <p class="text-white/80 text-sm mt-1">{{ $guest->event->title ?? 'Wedding Event' }}</p>
            </div>
            
            <div class="p-6 text-center">
                <h2 class="text-2xl font-serif font-bold text-[#3c2a1f]">{{ $guest->name }}</h2>
                <p class="text-[#8b7355] mt-1">You are cordially invited</p>
                
                <div class="my-6 p-4 bg-[#faf7f2] rounded-xl">
                    {!! QrCode::size(200)->generate(route('guest.show', $guest->qr_code)) !!}
                </div>
                
                <div class="space-y-3 text-left">
                    <div class="flex items-center gap-3 text-[#5c3e2a]">
                        <i class="fas fa-calendar-alt w-5 text-[#d4b88c]"></i>
                        <span>{{ \Carbon\Carbon::parse($guest->event->event_date)->format('l, d F Y') }}</span>
                    </div>
                    <div class="flex items-center gap-3 text-[#5c3e2a]">
                        <i class="fas fa-clock w-5 text-[#d4b88c]"></i>
                        <span>{{ \Carbon\Carbon::parse($guest->event->event_time)->format('H:i') }} WIB</span>
                    </div>
                    <div class="flex items-center gap-3 text-[#5c3e2a]">
                        <i class="fas fa-map-marker-alt w-5 text-[#d4b88c]"></i>
                        <span>{{ $guest->event->venue_name }}, {{ $guest->event->venue_address }}</span>
                    </div>
                </div>
                
                <div class="mt-6 pt-4 border-t border-[#e8e0d5]">
                    <p class="text-sm text-[#8b7355] mb-3">Scan this QR Code at the venue</p>
                    <div class="flex justify-center gap-3">
                        <a href="https://wa.me/?text={{ urlencode("I'm attending {$guest->event->title}. Here's my invitation: " . route('guest.show', $guest->qr_code)) }}" target="_blank" class="bg-green-500 text-white px-4 py-2 rounded-xl text-sm hover:bg-green-600 transition">
                            <i class="fab fa-whatsapp mr-2"></i> Share
                        </a>
                        <button onclick="window.print()" class="border border-[#d4b88c] text-[#d4b88c] px-4 py-2 rounded-xl text-sm hover:bg-[#d4b88c] hover:text-white transition">
                            <i class="fas fa-print mr-2"></i> Print
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="bg-[#faf7f2] p-4 text-center text-xs text-[#8b7355] border-t border-[#e8e0d5]">
                <i class="fas fa-heart text-[#d4b88c] mr-1"></i> Presented by Evently
            </div>
        </div>
    </div>
</body>
</html>