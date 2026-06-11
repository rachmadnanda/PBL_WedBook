@extends('layouts.main-layout')

@section('title', 'Template Undangan - ' . $event->title)

@php
    $eventDisplay = \App\Services\SimpleTemplateBuilder::eventDisplay($event);
@endphp

@section('header')
<div>
    <div class="flex items-center gap-2 mb-1">
        <a href="{{ route('invitation-templates.home') }}" class="text-[#7a5d47] hover:text-[#6a4f3d] text-sm font-bold flex items-center gap-1">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <span class="text-stone-300">/</span>
        <span class="text-[10px] font-bold text-stone-500 uppercase tracking-widest">{{ $event->title }}</span>
    </div>
    <h2 class="serif-font text-3xl text-stone-900 font-bold">Template Undangan</h2>
</div>
<div class="flex items-center gap-3">
    <a href="{{ route('invitation-templates.create', $event) }}" class="flex items-center gap-2 px-5 py-2.5 bg-[#7a5d47] text-white rounded-xl hover:bg-[#6a4f3d] transition-colors font-bold shadow-sm shadow-[#7a5d47]/20">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Buat Template Baru
    </a>
</div>
@endsection

@section('content')
<div class="max-w-7xl mx-auto space-y-8">

    <!-- Event Info & Stats -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Event Details -->
        <div class="lg:col-span-2 bg-[#faf9f8] rounded-2xl p-6 border border-stone-200/60 shadow-sm flex items-center justify-between">
            <div>
                <h3 class="font-bold text-stone-900 mb-1 flex items-center gap-2">
                    <i class="fas fa-calendar-check text-[#7a5d47]"></i> {{ $event->title }}
                </h3>
                <div class="flex items-center gap-4 text-sm text-stone-600 mt-2">
                    <span class="flex items-center gap-1"><i class="fas fa-clock text-stone-400"></i> {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}</span>
                    <span class="flex items-center gap-1"><i class="fas fa-map-marker-alt text-stone-400"></i> {{ Str::limit($event->venue_name, 30) }}</span>
                </div>
            </div>
            <div class="text-right">
                <span class="inline-block px-3 py-1 bg-white border border-stone-200 rounded-full text-[10px] font-bold text-[#7a5d47] uppercase tracking-widest">
                    {{ $templates->count() }} Template Aktif
                </span>
            </div>
        </div>

        <!-- Main Invitation Title -->
        <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-2xl p-6 border border-amber-100 shadow-sm">
            <h3 class="text-[10px] font-bold text-amber-800 uppercase tracking-widest mb-3">Judul Undangan</h3>
            <p class="font-bold text-amber-950 text-lg">{{ $eventDisplay['page_title'] }}</p>
            <p class="text-xs text-amber-700/70 mt-2">{{ $eventDisplay['eyebrow'] }}</p>
        </div>
    </div>

    <!-- Templates Section -->
    <div>
        <h3 class="serif-font text-2xl text-stone-900 mb-4">Template Anda</h3>
        
        @if($templates->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($templates as $template)
                    @php
                        $customFields = is_array($template->custom_fields) ? $template->custom_fields : (json_decode($template->custom_fields ?? '[]', true) ?: []);
                        $invType = $customFields['invitation_type'] ?? 'web';
                        $themeName = $customFields['design_preset'] ?? 'midnight_elegant';
                        $theme = $presets['templates'][$themeName] ?? $presets['templates']['midnight_elegant'];
                        $accent = $customFields['accent_color'] ?? $theme['accent'];
                        $heading = $theme['heading'] ?? '#ffffff';
                    @endphp
                    <div class="bg-white rounded-2xl shadow-sm border border-stone-200/60 overflow-hidden hover:shadow-lg transition-all group flex flex-col">
                        <!-- Preview Box -->
                        <div class="relative h-56 overflow-hidden bg-stone-100 border-b border-stone-100">
                            @if($invType === 'image' && $template->template_image)
                                <img src="{{ asset('storage/' . $template->template_image) }}" alt="{{ $template->template_name }}" class="w-full h-full object-cover">
                            @else
                                @php
                                    $bgImg = $template->template_image ? asset('storage/' . $template->template_image) : ($event->cover_image ? asset('storage/' . $event->cover_image) : null);
                                @endphp
                                @if($bgImg)
                                    <img src="{{ $bgImg }}" alt="{{ $template->template_name }}" class="absolute inset-0 w-full h-full object-cover filter brightness-[0.5] saturate-[0.85]">
                                @else
                                    <div class="absolute inset-0" style="{{ $theme['background'] }}"></div>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-b from-black/0 via-black/5 to-black/55"></div>
                                <div class="absolute inset-x-0 top-9 text-center px-5">
                                    <div class="text-[9px] uppercase tracking-[0.24em] font-bold" style="color: {{ $accent }}">{{ $eventDisplay['eyebrow'] }}</div>
                                </div>
                                <div class="absolute inset-x-0 top-[48%] -translate-y-1/2 text-center px-8">
                                    <h4 class="serif-font text-[30px] leading-[1.16]" style="color: {{ $heading }};">
                                        @foreach($eventDisplay['title_lines'] as $line)
                                            @if($line === '&')
                                                <span style="color: {{ $accent }}">&amp;</span><br>
                                            @else
                                                {{ $line }}@if(!$loop->last)<br>@endif
                                            @endif
                                        @endforeach
                                    </h4>
                                </div>
                                <div class="absolute inset-x-0 bottom-8 text-center px-8">
                                    <p class="text-xs font-bold tracking-[0.12em]" style="color: {{ $theme['text'] ?? '#ffffff' }}">{{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}</p>
                                </div>
                            @endif
                            <div class="absolute top-3 right-3">
                                <span class="px-2 py-1 bg-white/90 backdrop-blur-sm rounded text-[9px] font-bold text-stone-700 uppercase tracking-widest shadow-sm">
                                    Tipe: {{ $invType === 'web' ? 'Web' : 'Gambar' }}
                                </span>
                            </div>
                        </div>

                        <!-- Details & Actions -->
                        <div class="p-5 flex-1 flex flex-col">
                            <h3 class="font-bold text-stone-900 mb-4">{{ $template->template_name }}</h3>
                            
                            <div class="flex gap-2 mb-4">
                                <a href="{{ route('invitation-templates.preview', [$event, $template]) }}" class="flex-1 bg-stone-100 hover:bg-stone-200 text-stone-700 font-bold py-2 px-3 rounded-xl transition text-center text-xs">
                                    <i class="fas fa-eye mr-1"></i> Preview
                                </a>
                                <a href="{{ route('invitation-templates.edit', [$event, $template]) }}" class="flex-1 bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold py-2 px-3 rounded-xl transition text-center text-xs border border-blue-100">
                                    <i class="fas fa-edit mr-1"></i> Edit
                                </a>
                                <form method="POST" action="{{ route('invitation-templates.destroy', [$event, $template]) }}" onsubmit="return confirm('Hapus template ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="bg-red-50 hover:bg-red-100 text-red-700 font-bold py-2 px-3 rounded-xl transition text-xs border border-red-100 h-full">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>

                            <div class="mt-auto border-t border-stone-100 pt-4">
                                <button onclick='openBroadcastModal({{ $template->id }}, @json($template->template_name))' class="w-full bg-[#7a5d47] hover:bg-[#6a4f3d] text-white font-bold py-2.5 rounded-xl transition shadow-sm text-sm flex items-center justify-center gap-2">
                                    <i class="fab fa-whatsapp text-lg"></i> Kirim ke Tamu
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-2xl p-12 text-center border border-dashed border-stone-300">
                <div class="w-16 h-16 bg-stone-100 rounded-full flex items-center justify-center mx-auto mb-4 text-stone-400">
                    <i class="fas fa-paint-brush text-2xl"></i>
                </div>
                <h4 class="font-bold text-stone-900 mb-2">Belum ada template</h4>
                <p class="text-sm text-stone-500 mb-6">Buat template undangan digital pertama Anda untuk event ini.</p>
                <a href="{{ route('invitation-templates.create', $event) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#7a5d47] text-white rounded-xl hover:bg-[#6a4f3d] transition-colors font-bold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Buat Template
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Broadcast/Kirim Modal -->
<div id="broadcastModal" class="hidden fixed inset-0 bg-stone-900/60 backdrop-blur-sm flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-2xl max-w-4xl w-full max-h-[85vh] flex flex-col shadow-2xl overflow-hidden">
        <div class="p-6 border-b border-stone-100 flex justify-between items-center bg-[#faf9f8]">
            <div>
                <h2 class="serif-font text-2xl text-stone-900 font-bold">Kirim Undangan</h2>
                <p class="text-xs text-stone-500 font-bold mt-1 uppercase tracking-widest" id="modalTemplateName"></p>
            </div>
            <button type="button" onclick="closeModal()" aria-label="Tutup modal" class="w-10 h-10 flex items-center justify-center bg-stone-200 text-stone-700 rounded-full hover:bg-stone-300 transition text-2xl leading-none font-bold">
                &times;
            </button>
        </div>
        
        <div class="p-6 overflow-y-auto flex-1 bg-white">
            <div class="mb-6 bg-blue-50 border border-blue-100 rounded-xl p-4 flex gap-3">
                <i class="fas fa-info-circle text-blue-600 mt-0.5"></i>
                <div class="text-sm text-blue-800">
                    <p class="font-bold mb-1">Cara Pengiriman via WhatsApp</p>
                    <p>Klik <b>Kirim WA ke Semua</b> untuk mengirim otomatis lewat service Venom. Tombol WA per tamu tetap bisa dipakai untuk membuka WhatsApp Web manual.</p>
                </div>
            </div>

            <div class="flex justify-between items-end mb-4">
                <h4 class="font-bold text-stone-900">Daftar Tamu ({{ $event->guests->count() }})</h4>
                <div class="flex flex-wrap justify-end gap-2">
                    <form id="bulkWaForm" method="POST" action="#">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-xs font-bold rounded-lg transition shadow-sm">
                            <i class="fab fa-whatsapp mr-1"></i> Kirim WA ke Semua
                        </button>
                    </form>
                    <button onclick="downloadAllPdf()" class="px-4 py-2 bg-stone-100 hover:bg-stone-200 text-stone-700 text-xs font-bold rounded-lg transition border border-stone-200">
                        <i class="fas fa-file-pdf mr-1 text-red-500"></i> Download Semua PDF
                    </button>
                </div>
            </div>

            <div class="border border-stone-200/60 rounded-xl overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-[#faf9f8] border-b border-stone-200/60 text-[10px] font-bold text-stone-500 uppercase tracking-widest">
                        <tr>
                            <th class="px-4 py-3">Nama Tamu</th>
                            <th class="px-4 py-3">No. HP</th>
                            <th class="px-4 py-3 text-center">Status Kehadiran</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 text-sm" id="guestListTable">
                        @forelse($event->guests as $guest)
                            @php
                                $rsvp = $guest->rsvp()->first();
                                $waNumber = preg_replace('/[^0-9]/', '', $guest->phone);
                                if (str_starts_with($waNumber, '0')) {
                                    $waNumber = '62' . substr($waNumber, 1);
                                } elseif (str_starts_with($waNumber, '8')) {
                                    $waNumber = '62' . $waNumber;
                                }
                                $invitationLink = route('invitation.show', [$event->slug, $guest->id, 'template_id' => '__TEMPLATE_ID__']);
                                $message = "Halo {$guest->name},\n\nKami mengundang Anda untuk hadir di acara {$event->title}.\n\nSilakan lihat detail undangan dan konfirmasi kehadiran (RSVP) Anda melalui tautan berikut:\n{$invitationLink}\n\nTerima kasih!";
                            @endphp
                            <tr class="hover:bg-stone-50/50">
                                <td class="px-4 py-3 font-bold text-stone-900">{{ $guest->name }}</td>
                                <td class="px-4 py-3 text-stone-600">{{ $guest->phone }}</td>
                                <td class="px-4 py-3 text-center">
                                    @if($rsvp)
                                        @if($rsvp->attendance_status == 'hadir')
                                            <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-[10px] font-bold uppercase">Hadir ({{ $rsvp->total_person }} org)</span>
                                        @elseif($rsvp->attendance_status == 'tidak_hadir')
                                            <span class="px-2 py-1 bg-red-100 text-red-700 rounded text-[10px] font-bold uppercase">Tidak Hadir</span>
                                        @else
                                            <span class="px-2 py-1 bg-amber-100 text-amber-700 rounded text-[10px] font-bold uppercase">Ragu</span>
                                        @endif
                                    @else
                                        <span class="text-stone-400 text-xs italic">Belum RSVP</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="#" target="_blank" class="wa-btn px-3 py-1.5 bg-green-500 hover:bg-green-600 text-white rounded-lg text-xs font-bold transition shadow-sm flex items-center gap-1"
                                           data-phone="{{ $waNumber }}"
                                           data-message="{{ $message }}">
                                            <i class="fab fa-whatsapp"></i> WA
                                        </a>
                                        <a href="#" class="pdf-btn px-3 py-1.5 bg-white hover:bg-stone-50 border border-stone-200 text-stone-700 rounded-lg text-xs font-bold transition shadow-sm flex items-center gap-1" data-guest-id="{{ $guest->id }}">
                                            <i class="fas fa-download text-red-500"></i> PDF
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-stone-500">
                                    Belum ada tamu. <a href="{{ route('guests.create', ['event_id' => $event->id]) }}" class="text-[#7a5d47] font-bold hover:underline">Tambah Tamu</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
let currentTemplateId = null;

function openBroadcastModal(templateId, templateName) {
    currentTemplateId = templateId;
    document.getElementById('modalTemplateName').textContent = "Template: " + templateName;
    document.getElementById('broadcastModal').classList.remove('hidden');
    document.getElementById('bulkWaForm').action = `/events/{{ $event->id }}/templates/${templateId}/send-whatsapp`;
    
    // Update all PDF links with the correct template ID
    document.querySelectorAll('.pdf-btn').forEach(btn => {
        let guestId = btn.getAttribute('data-guest-id');
        btn.href = `/events/{{ $event->id }}/templates/${templateId}/pdf/${guestId}`;
    });
    
    // Update all WA links to open in new tab
    document.querySelectorAll('.wa-btn').forEach(btn => {
        let phone = btn.getAttribute('data-phone');
        let message = btn.getAttribute('data-message');
        let finalMessage = message.replace('__TEMPLATE_ID__', templateId);
        let waLink = `https://api.whatsapp.com/send?phone=${phone}&text=` + encodeURIComponent(finalMessage);
        
        btn.href = waLink;
        btn.onclick = null;
    });
}

function closeModal() {
    document.getElementById('broadcastModal').classList.add('hidden');
    currentTemplateId = null;
}

document.getElementById('bulkWaForm').addEventListener('submit', function(e) {
    if (!currentTemplateId) {
        e.preventDefault();
        alert('Pilih template terlebih dahulu.');
        return;
    }

    if (!confirm('Kirim undangan WhatsApp ke semua tamu yang punya nomor HP? Pastikan service WhatsApp sudah login.')) {
        e.preventDefault();
    }
});

function downloadAllPdf() {
    if(!currentTemplateId) return;
    
    const btns = document.querySelectorAll('.pdf-btn');
    if(btns.length === 0) {
        alert("Tidak ada tamu untuk didownload.");
        return;
    }
    
    if(confirm(`Download ${btns.length} file PDF undangan? Browser Anda mungkin akan meminta izin untuk multiple downloads.`)) {
        let delay = 0;
        btns.forEach(btn => {
            setTimeout(() => {
                window.open(btn.href, '_blank');
            }, delay);
            delay += 1000; // 1 second delay between downloads to prevent browser blocking
        });
    }
}
</script>
@endsection
