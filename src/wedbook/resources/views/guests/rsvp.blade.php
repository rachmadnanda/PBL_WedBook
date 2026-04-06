@extends('layouts.guest')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-amber-50 to-orange-100 flex items-center justify-center p-4">
    <div class="w-full max-w-2xl">
        <!-- Event Card -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-amber-600 to-orange-600 text-white p-8">
                <h1 class="text-4xl font-bold mb-2">{{ $event->title }}</h1>
                <p class="text-amber-100">Anda diundang untuk hadir</p>
            </div>

            <!-- Content -->
            <div class="p-8">
                <!-- Guest Name -->
                <div class="mb-8 text-center">
                    <h2 class="text-3xl font-bold text-gray-800">{{ $guest->name }}</h2>
                    @if($guest->phone)
                        <p class="text-gray-600 mt-2">📞 {{ $guest->phone }}</p>
                    @endif
                </div>

                <!-- Event Details Grid -->
                <div class="grid md:grid-cols-2 gap-8 mb-8 p-6 bg-gray-50 rounded-lg">
                    <div>
                        <div class="text-sm text-gray-600 mb-1">📅 Tanggal</div>
                        <div class="text-2xl font-bold text-gray-800">
                            {{ $event->event_date->format('d M Y') }}
                        </div>
                        @if($event->event_time)
                            <div class="text-gray-600 mt-1">Pukul {{ \Illuminate\Support\Carbon::createFromFormat('H:i:s', $event->event_time)->format('H:i') }}</div>
                        @endif
                    </div>

                    <div>
                        <div class="text-sm text-gray-600 mb-1">📍 Lokasi</div>
                        <div class="text-xl font-bold text-gray-800">{{ $event->venue_name }}</div>
                        @if($event->venue_address)
                            <div class="text-gray-600 text-sm mt-1">{{ $event->venue_address }}</div>
                        @endif
                        @if($event->google_maps_link)
                            <a href="{{ $event->google_maps_link }}" target="_blank" class="text-blue-600 hover:underline text-sm mt-2 inline-block">
                                🗺️ Lihat di Maps
                            </a>
                        @endif
                    </div>
                </div>

                <!-- QR Code Section -->
                <div class="mb-8 p-6 bg-blue-50 rounded-lg border border-blue-200">
                    <div class="text-center">
                        <p class="text-gray-700 mb-4 font-semibold">Tunjukkan kode ini saat check-in:</p>
                        <div class="flex justify-center">
                            {!! SimpleSoftwareIO\QrCode\Facades\QrCode::size(200)->generate($guest->qr_code) !!}
                        </div>
                        <p class="text-sm text-gray-600 mt-4">Kode Undangan: <code class="bg-gray-100 px-2 py-1 rounded">{{ $guest->qr_code }}</code></p>
                    </div>
                </div>

                <!-- RSVP Status -->
                <div class="mb-8 p-6 bg-gray-50 rounded-lg">
                    <h3 class="font-semibold text-lg mb-4 text-gray-800">Status Konfirmasi</h3>
                    @if($rsvp && $rsvp->attendance_status)
                        <div class="bg-green-50 border border-green-200 rounded p-4">
                            <div class="flex items-center gap-2">
                                <span class="text-2xl">✓</span>
                                <div>
                                    <p class="font-semibold text-green-800">
                                        @if($rsvp->attendance_status === 'hadir')
                                            Akan Hadir
                                        @elseif($rsvp->attendance_status === 'tidak_hadir')
                                            Tidak Akan Hadir
                                        @else
                                            Masih Ragu
                                        @endif
                                    </p>
                                    @if($rsvp->total_person)
                                        <p class="text-sm text-gray-600">Jumlah orang: {{ $rsvp->total_person }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @else
                        <p class="text-gray-600 mb-4">Belum ada konfirmasi kehadiran</p>
                    @endif
                </div>

                <!-- Check-in Status -->
                <div class="p-6 bg-gray-50 rounded-lg">
                    <h3 class="font-semibold text-lg mb-4 text-gray-800">Status Acara</h3>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div class="flex items-center gap-3">
                            <div class="text-2xl">
                                @if($guest->check_in_status)
                                    ✓
                                @else
                                    ○
                                @endif
                            </div>
                            <div>
                                <p class="font-semibold">
                                    @if($guest->check_in_status)
                                        Sudah Check-in
                                    @else
                                        Belum Check-in
                                    @endif
                                </p>
                                @if($guest->check_in_at)
                                    <p class="text-sm text-gray-600">{{ $guest->check_in_at->format('d/m/Y H:i') }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="text-2xl">
                                @if($guest->souvenir_taken)
                                    ✓
                                @else
                                    ○
                                @endif
                            </div>
                            <div>
                                <p class="font-semibold">
                                    @if($guest->souvenir_taken)
                                        Sudah Ambil Souvenir
                                    @else
                                        Belum Ambil Souvenir
                                    @endif
                                </p>
                                @if($guest->souvenir_taken_at)
                                    <p class="text-sm text-gray-600">{{ $guest->souvenir_taken_at->format('d/m/Y H:i') }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="bg-gray-50 border-t p-6 text-center text-gray-600 text-sm">
                <p>Terima kasih telah mnerima undangan kami 🎉</p>
                <p class="mt-2">Kami menantikan kehadiranmu!</p>
            </div>
        </div>
    </div>
</div>
@endsection
