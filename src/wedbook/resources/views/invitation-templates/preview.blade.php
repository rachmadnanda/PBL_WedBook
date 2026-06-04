@extends('layouts.main-layout')

@section('title', 'Preview Template - ' . $template->template_name)

@section('header')
<div>
    <div class="flex items-center gap-2 mb-1">
        <a href="{{ route('invitation-templates.index', $event) }}" class="text-[#7a5d47] hover:text-[#6a4f3d] text-sm font-bold flex items-center gap-1">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    <h2 class="serif-font text-3xl text-stone-900 font-bold">Preview: {{ $template->template_name }}</h2>
</div>
<div class="flex items-center gap-3">
    <a href="{{ route('invitation-templates.edit', [$event, $template]) }}" class="flex items-center gap-2 px-5 py-2.5 bg-white text-stone-700 border border-stone-200 rounded-xl hover:bg-stone-50 transition-colors font-bold shadow-sm">
        <i class="fas fa-edit text-sm"></i> Edit Template
    </a>
    <a href="{{ route('invitation-templates.pdf', [$event, $template, $guest]) }}" class="flex items-center gap-2 px-5 py-2.5 bg-[#7a5d47] text-white rounded-xl hover:bg-[#6a4f3d] transition-colors font-bold shadow-sm">
        <i class="fas fa-file-pdf text-sm"></i> Download PDF Contoh
    </a>
</div>
@endsection

@section('content')
<div class="max-w-4xl mx-auto flex flex-col md:flex-row gap-8 items-start">
    
    <!-- Controls -->
    <div class="w-full md:w-1/3 bg-white p-6 rounded-2xl shadow-sm border border-stone-200/60 sticky top-6">
        <h3 class="font-bold text-stone-900 mb-4 border-b pb-2">Kontrol Preview</h3>
        
        <p class="text-sm text-stone-600 mb-2">Lihat preview dengan data tamu yang berbeda:</p>
        <form method="GET" class="mb-6">
            <select name="guest_id" onchange="this.form.submit()" class="w-full px-4 py-3 border border-stone-300 rounded-xl focus:ring-2 focus:ring-[#7a5d47] focus:border-transparent text-sm">
                @foreach($guests as $g)
                    <option value="{{ $g->id }}" {{ $g->id == $guest->id ? 'selected' : '' }}>{{ $g->name }}</option>
                @endforeach
            </select>
        </form>

        <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 text-xs text-blue-800 mb-6">
            <strong>Catatan:</strong> Preview ini menunjukkan tampilan undangan di layar mobile. Tamu akan melihat ini saat mereka membuka link undangan di HP mereka.
        </div>

        <div class="border-t pt-4">
            <h4 class="font-bold text-sm text-stone-900 mb-2">Tindakan Cepat</h4>
            <div class="space-y-2">
                @php
                    $waNumber = preg_replace('/[^0-9]/', '', $guest->phone);
                    if(str_starts_with($waNumber, '0')) {
                        $waNumber = '62' . substr($waNumber, 1);
                    }
                    $invitationLink = route('invitation.show', [$event->slug, $guest->id]);
                    $message = "Halo {$guest->name},\n\nKami mengundang Anda untuk hadir di acara {$event->title}.\n\nSilakan lihat detail undangan dan konfirmasi kehadiran (RSVP) Anda melalui tautan berikut:\n{$invitationLink}\n\nTerima kasih!";
                    $waLink = "https://wa.me/{$waNumber}?text=" . urlencode($message);
                @endphp
                <a href="{{ $waLink }}" target="_blank" class="block w-full py-2.5 bg-green-500 hover:bg-green-600 text-white rounded-xl text-sm font-bold transition shadow-sm text-center">
                    <i class="fab fa-whatsapp"></i> Test Kirim WA
                </a>
                <a href="{{ $invitationLink }}" target="_blank" class="block w-full py-2.5 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl text-sm font-bold transition shadow-sm text-center border border-stone-200">
                    <i class="fas fa-external-link-alt"></i> Buka Link Asli
                </a>
            </div>
        </div>
    </div>

    <!-- Preview Container (Mobile Frame) -->
    <div class="w-full md:w-2/3 flex justify-center">
        <div class="w-[375px] h-[812px] bg-black rounded-[3rem] p-2 shadow-2xl relative overflow-hidden border-[8px] border-stone-800 flex-shrink-0">
            <!-- Frame notch -->
            <div class="absolute top-0 inset-x-0 h-6 flex justify-center z-50">
                <div class="w-40 h-6 bg-stone-800 rounded-b-xl"></div>
            </div>
            
            <!-- iframe to load the public view exactly as the user will see it -->
            <iframe src="{{ route('invitation.show', [$event->slug, $guest->id]) }}" frameborder="0" class="w-full h-full rounded-[2.5rem] bg-white"></iframe>
        </div>
    </div>

</div>
@endsection
