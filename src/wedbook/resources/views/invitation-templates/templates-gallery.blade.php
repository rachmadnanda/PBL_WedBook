@extends('layouts.main-layout')

@section('title', 'Invitation Templates - ' . $event->title)

@section('header')
<div>
    <div class="flex items-center gap-3 mb-2">
        <a href="{{ route('invitation-templates.home') }}" class="text-[#7a5d47] hover:text-[#6a4f3d] text-sm font-medium">
            <i class="fas fa-arrow-left"></i> Templates
        </a>
        <span class="text-stone-400">/</span>
        <span class="text-sm font-medium text-stone-600">{{ $event->title }}</span>
    </div>
    <h2 class="serif-font text-2xl text-stone-900 font-bold">Invitation Templates</h2>
    <p class="text-xs text-stone-500 mt-1">Design beautiful digital invitations for {{ $event->title }}</p>
</div>
<div class="flex items-center gap-3">
    <a href="{{ route('invitation-templates.create', $event) }}" class="flex items-center gap-2 px-4 py-2 bg-[#7a5d47] text-white rounded-xl hover:bg-[#6a4f3d] transition-colors font-bold text-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Create Template
    </a>
</div>
@endsection

@section('content')
<div class="max-w-7xl mx-auto">

        <!-- Templates Grid -->
        @if($templates->count() > 0)
            <!-- Couple Names Section -->
            <div class="mb-8 grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Edit Couple Names -->
                <div class="lg:col-span-1 bg-gradient-to-br from-pink-50 to-red-50 rounded-2xl p-6 border border-pink-200">
                    <h3 class="font-bold text-stone-900 mb-4 flex items-center gap-2">
                        <i class="fas fa-heart text-red-600"></i> Couple Names
                    </h3>
                    <form method="POST" action="{{ route('events.update', $event) }}" class="space-y-3">
                        @csrf @method('PUT')
                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1 uppercase">Groom</label>
                            <input type="text" name="groom_name" value="{{ $event->groom_name }}" placeholder="Enter name" class="w-full px-3 py-2 border border-stone-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1 uppercase">Bride</label>
                            <input type="text" name="bride_name" value="{{ $event->bride_name }}" placeholder="Enter name" class="w-full px-3 py-2 border border-stone-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                        </div>
                        <button type="submit" class="w-full bg-[#7a5d47] hover:bg-[#6a4f3d] text-white font-semibold py-2 rounded-lg transition">
                            <i class="fas fa-save mr-2"></i> Save
                        </button>
                    </form>
                </div>

                <!-- Event Info -->
                <div class="bg-white rounded-2xl p-6 border border-stone-200/60">
                    <h3 class="font-bold text-stone-900 mb-4">📅 Event Info</h3>
                    <div class="space-y-3 text-sm">
                        <div>
                            <p class="text-stone-600 text-xs font-semibold">DATE</p>
                            <p class="text-stone-900 font-medium">{{ $event->event_date->format('d M Y') }}</p>
                        </div>
                        <div>
                            <p class="text-stone-600 text-xs font-semibold">TIME</p>
                            <p class="text-stone-900 font-medium">{{ $event->event_time->format('H:i') ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-stone-600 text-xs font-semibold">VENUE</p>
                            <p class="text-stone-900 font-medium">{{ $event->venue_name }}</p>
                        </div>
                        <div class="pt-3 border-t">
                            <p class="text-stone-600 text-xs font-semibold">GUESTS</p>
                            <p class="text-stone-900 font-bold text-lg">{{ $event->guests->count() }}</p>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="bg-white rounded-2xl p-6 border border-stone-200/60">
                    <h3 class="font-bold text-stone-900 mb-4">📊 Quick Stats</h3>
                    <div class="grid grid-cols-2 gap-3 mb-6">
                        <div class="text-center p-4 bg-[#7a5d47]/10 rounded-lg">
                            <p class="text-3xl font-bold text-[#7a5d47]">{{ $templates->count() }}</p>
                            <p class="text-xs text-stone-600 mt-1">Templates</p>
                        </div>
                        <div class="text-center p-4 bg-green-100/60 rounded-lg">
                            <p class="text-3xl font-bold text-green-600">{{ $event->guests->count() }}</p>
                            <p class="text-xs text-stone-600 mt-1">Guests</p>
                        </div>
                    </div>
                    <a href="{{ route('events.edit', $event) }}" class="w-full bg-stone-100 hover:bg-stone-200 text-stone-700 font-medium py-2 rounded-lg transition text-center text-sm">
                        <i class="fas fa-cog mr-2"></i> Edit Event
                    </a>
                </div>
            </div>

            <!-- Templates Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                @foreach($templates as $template)
                    <div class="bg-white rounded-2xl shadow-sm border border-stone-200/60 overflow-hidden hover:shadow-lg transition-all">
                        <!-- Template Preview -->
                        <div class="relative h-48 overflow-hidden bg-stone-100" style="background-color: {{ $template->background_color }};">
                            @if($template->template_image)
                                <img src="{{ asset('storage/' . $template->template_image) }}" alt="{{ $template->template_name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <div class="text-center">
                                        <i class="fas fa-ring text-4xl mb-3" style="color: {{ $template->accent_color }}; opacity: 0.5;"></i>
                                        <p class="text-sm font-medium" style="color: {{ $template->text_color }}; opacity: 0.7;">{{ $template->template_name }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Details -->
                        <div class="p-4">
                            <h3 class="font-semibold text-stone-900 mb-1">{{ $template->template_name }}</h3>
                            <p class="text-sm text-stone-600 mb-4">For {{ $event->guests()->count() }} guests</p>
                            
                            <!-- Buttons -->
                            <div class="flex gap-2 mb-3">
                                <a href="{{ route('invitation-templates.preview', [$event, $template]) }}" class="flex-1 bg-blue-50 hover:bg-blue-100 text-blue-700 font-medium py-2 px-3 rounded-lg transition text-center text-sm">
                                    <i class="fas fa-eye mr-1"></i> Preview
                                </a>
                                <a href="{{ route('invitation-templates.edit', [$event, $template]) }}" class="flex-1 bg-amber-50 hover:bg-amber-100 text-amber-700 font-medium py-2 px-3 rounded-lg transition text-center text-sm">
                                    <i class="fas fa-edit mr-1"></i> Edit
                                </a>
                                <form method="POST" action="{{ route('invitation-templates.destroy', [$event, $template]) }}" class="flex-1" onsubmit="return confirm('Delete this template?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="w-full bg-red-50 hover:bg-red-100 text-red-700 font-medium py-2 px-3 rounded-lg transition text-sm">
                                        <i class="fas fa-trash mr-1"></i> Delete
                                    </button>
                                </form>
                            </div>

                            <!-- Bulk Actions -->
                            <div class="border-t pt-3 flex gap-2">
                                <button onclick="bulkGenerateInvitations({{ $template->id }}, '{{ $template->template_name }}')" class="flex-1 bg-green-50 hover:bg-green-100 text-green-700 font-medium py-2 px-3 rounded-lg transition text-sm">
                                    <i class="fas fa-download mr-1"></i> Export PDF
                                </button>
                                <a href="mailto:?subject=Invitation%20from%20{{ urlencode($event->title) }}&body=Check%20your%20invitation%20here" class="flex-1 bg-purple-50 hover:bg-purple-100 text-purple-700 font-medium py-2 px-3 rounded-lg transition text-center text-sm">
                                    <i class="fas fa-envelope mr-1"></i> Send
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-2xl p-16 text-center border-2 border-dashed border-amber-200">
                <div class="text-6xl mb-4">🎨</div>
                <h2 class="text-2xl font-bold text-stone-900 mb-2">No Templates Yet</h2>
                <p class="text-stone-600 mb-6">Create your first invitation template to customize your guest invitations</p>
                <a href="{{ route('invitation-templates.create', $event) }}" class="inline-block bg-[#7a5d47] hover:bg-[#6a4f3d] text-white font-semibold py-3 px-6 rounded-lg transition">
                    <i class="fas fa-plus mr-2"></i> Create First Template
                </a>
            </div>
        @endif


<!-- Bulk Export Modal -->
<div id="bulkExportModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-xl max-w-2xl w-full max-h-96 overflow-auto">
        <div class="sticky top-0 bg-white border-b p-6">
            <h2 class="text-2xl font-bold text-gray-900">Export Invitations as PDF</h2>
            <p class="text-gray-600 mt-1" id="templateNameDisplay"></p>
        </div>
        <div class="p-6">
            <div id="guestsList" class="space-y-2 max-h-64 overflow-y-auto"></div>
        </div>
        <div class="border-t p-6 flex gap-2">
            <button onclick="downloadAllPDFs()" class="flex-1 bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-lg transition">
                <i class="fas fa-download mr-2"></i> Download All
            </button>
            <button onclick="closeModal()" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-900 font-bold py-3 rounded-lg transition">
                Close
            </button>
        </div>
    </div>
</div>

<script>
function bulkGenerateInvitations(templateId, templateName) {
    const guestsList = document.getElementById('guestsList');
    const templateDisplay = document.getElementById('templateNameDisplay');
    
    templateDisplay.textContent = `Template: ${templateName}`;
    guestsList.innerHTML = '';

    // Get all guests and create download buttons
    const guests = @json($event->guests);
    
    guests.forEach(guest => {
        const guestItem = document.createElement('div');
        guestItem.className = 'flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-200';
        guestItem.innerHTML = `
            <div>
                <p class="font-medium text-gray-900">${guest.name}</p>
                <p class="text-xs text-gray-600">${guest.email || guest.phone}</p>
            </div>
            <a href="/invitation/{{ $event->slug }}/${guest.id}" target="_blank" download class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-1 px-3 rounded text-sm transition">
                <i class="fas fa-download mr-1"></i> PDF
            </a>
        `;
        guestsList.appendChild(guestItem);
    });

    document.getElementById('bulkExportModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('bulkExportModal').classList.add('hidden');
}

function downloadAllPDFs() {
    const guests = @json($event->guests);
    alert(`This will download ${guests.length} invitation PDFs. Click OK to start downloading each guest's invitation.`);
    
    // Download each PDF with a slight delay
    guests.forEach((guest, index) => {
        setTimeout(() => {
            window.location.href = `/invitation/{{ $event->slug }}/${guest.id}`;
        }, index * 500); // 500ms delay between downloads
    });
}

// Close modal when clicking outside
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('bulkExportModal')?.addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });
});
</script>

@endsection
