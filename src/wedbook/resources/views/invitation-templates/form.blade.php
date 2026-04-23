@extends('layouts.main-layout')

@section('title', $edit ? 'Edit Template' : 'Create Template')

@section('header')
<div>
    <div class="flex items-center gap-3 mb-2">
        <a href="{{ route('invitation-templates.index', $event) }}" class="text-[#7a5d47] hover:text-[#6a4f3d] text-sm font-medium">
            <i class="fas fa-arrow-left"></i> Templates
        </a>
        <span class="text-stone-400">/</span>
        <span class="text-sm font-medium text-stone-600">{{ $event->title }}</span>
    </div>
    <h2 class="serif-font text-2xl text-stone-900 font-bold">{{ $edit ? 'Edit' : 'Create' }} Template</h2>
    <p class="text-xs text-stone-500 mt-1">Customize your invitation design</p>
</div>
<a href="{{ route('invitation-templates.index', $event) }}" class="flex items-center gap-2 px-4 py-2 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl transition-colors font-bold text-sm">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
    Cancel
</a>
@endsection

@section('content')
<div class="max-w-6xl mx-auto">
    @if(!$edit)
    <!-- Template Preset Gallery -->
    <div class="mb-12">
        <h3 class="text-lg font-bold text-stone-900 mb-6">Choose a Template Style</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Preset 1: Classic White -->
            <div class="cursor-pointer group" onclick="applyTemplate('Classic White', '#ffffff', '#1a1a1a', '#d4b88c')">
                <div class="bg-white rounded-lg p-6 border-2 border-stone-200 group-hover:border-amber-500 transition h-40 flex flex-col items-center justify-center">
                    <div class="w-12 h-12 bg-amber-200 rounded-full mb-3 group-hover:scale-110 transition"></div>
                    <p class="font-semibold text-stone-900 text-center">Classic White</p>
                    <p class="text-xs text-stone-600 mt-1">Elegant & Simple</p>
                </div>
            </div>

            <!-- Preset 2: Rose Gold -->
            <div class="cursor-pointer group" onclick="applyTemplate('Rose Gold', '#faf8f6', '#8b4456', '#d4a574')">
                <div class="bg-gradient-to-br from-rose-50 to-pink-50 rounded-lg p-6 border-2 border-rose-200 group-hover:border-rose-500 transition h-40 flex flex-col items-center justify-center">
                    <div class="w-12 h-12 bg-rose-300 rounded-full mb-3 group-hover:scale-110 transition"></div>
                    <p class="font-semibold text-rose-900 text-center">Rose Gold</p>
                    <p class="text-xs text-rose-700 mt-1">Modern & Romantic</p>
                </div>
            </div>

            <!-- Preset 3: Navy Blue -->
            <div class="cursor-pointer group" onclick="applyTemplate('Navy Blue', '#f0f4f8', '#1e3a8a', '#fbbf24')">
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-lg p-6 border-2 border-blue-200 group-hover:border-blue-500 transition h-40 flex flex-col items-center justify-center">
                    <div class="w-12 h-12 bg-blue-300 rounded-full mb-3 group-hover:scale-110 transition"></div>
                    <p class="font-semibold text-blue-900 text-center">Navy Blue</p>
                    <p class="text-xs text-blue-700 mt-1">Professional & Bold</p>
                </div>
            </div>

            <!-- Preset 4: Soft Blush -->
            <div class="cursor-pointer group" onclick="applyTemplate('Soft Blush', '#fef5f5', '#c53030', '#ed8936')">
                <div class="bg-gradient-to-br from-red-50 to-orange-50 rounded-lg p-6 border-2 border-red-200 group-hover:border-red-400 transition h-40 flex flex-col items-center justify-center">
                    <div class="w-12 h-12 bg-red-300 rounded-full mb-3 group-hover:scale-110 transition"></div>
                    <p class="font-semibold text-red-900 text-center">Soft Blush</p>
                    <p class="text-xs text-red-700 mt-1">Warm & Romantic</p>
                </div>
            </div>
        </div>
        <p class="text-sm text-stone-600 mt-4">👆 Click a template to apply its colors, or customize below</p>
    </div>
    @endif

    <form action="{{ $edit ? route('invitation-templates.update', [$event, $template]) : route('invitation-templates.store', $event) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @if($edit) @method('PUT') @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Form Fields -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl p-6 border border-stone-200/60">
                    <h3 class="text-lg font-bold text-stone-900 mb-6">Basic Info</h3>

                    <!-- Template Name -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-stone-700 mb-2">Template Name *</label>
                        <input type="text" name="template_name" value="{{ $template->template_name ?? '' }}" placeholder="e.g. Classic White, Modern Blue..." required class="w-full px-4 py-2 border border-stone-300 rounded-lg focus:ring-2 focus:ring-[#7a5d47] focus:border-transparent">
                        @error('template_name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Message -->
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-2">Invitation Message *</label>
                        <textarea name="message" rows="4" required placeholder="You are cordially invited..." class="w-full px-4 py-2 border border-stone-300 rounded-lg focus:ring-2 focus:ring-[#7a5d47] focus:border-transparent">{{ $template->message ?? '' }}</textarea>
                        <p class="text-stone-500 text-xs mt-1">Keep it short and memorable</p>
                        @error('message') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Color Customization -->
                <div class="bg-white rounded-2xl p-6 border border-stone-200/60">
                    <h3 class="text-lg font-bold text-stone-900 mb-6">Colors</h3>
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-stone-700 mb-2">Background *</label>
                            <input type="color" name="background_color" value="{{ $template->background_color ?? '#ffffff' }}" required class="w-full h-12 rounded-lg cursor-pointer border border-stone-300 hover:border-[#7a5d47] transition">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-stone-700 mb-2">Text Color *</label>
                            <input type="color" name="text_color" value="{{ $template->text_color ?? '#1a1a1a' }}" required class="w-full h-12 rounded-lg cursor-pointer border border-stone-300 hover:border-[#7a5d47] transition">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-stone-700 mb-2">Accent *</label>
                            <input type="color" name="accent_color" value="{{ $template->accent_color ?? '#d4b88c' }}" required class="w-full h-12 rounded-lg cursor-pointer border border-stone-300 hover:border-[#7a5d47] transition">
                        </div>
                    </div>
                </div>

                <!-- Template Image Upload -->
                <div class="bg-white rounded-xl p-6 border border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900 mb-6">Template Image (Optional)</h2>
                    
                    @if($template->template_image)
                        <div class="mb-4">
                            <p class="text-sm font-medium text-gray-700 mb-2">Current Image</p>
                            <img src="{{ asset('storage/' . $template->template_image) }}" alt="Template" class="w-full h-auto rounded-lg border border-gray-200">
                        </div>
                    @endif

                    <div class="border-2 border-dashed border-amber-300 rounded-lg p-8 text-center cursor-pointer hover:bg-amber-50 transition" onclick="document.getElementById('template_image').click()">
                        <i class="fas fa-cloud-upload-alt text-4xl text-amber-600 mb-3 block"></i>
                        <p class="font-medium text-gray-900">Upload from Canva</p>
                        <p class="text-sm text-gray-600 mt-1">Drag & drop or click to select image</p>
                        <p class="text-xs text-gray-500 mt-2">PNG, JPG up to 5MB</p>
                    </div>
                    <input type="file" id="template_image" name="template_image" accept="image/*" class="hidden" onchange="previewImage(event)">
                    @error('template_image') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
                </div>

                <!-- Features -->
                <div class="bg-white rounded-xl p-6 border border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900 mb-6">Features</h2>
                    <div class="space-y-4">
                        <label class="flex items-center gap-3 cursor-pointer hover:bg-gray-50 p-3 rounded-lg transition">
                            <input type="checkbox" name="include_qr_code" value="1" {{ ($template->include_qr_code ?? true) ? 'checked' : '' }} class="w-4 h-4 rounded border-gray-300 text-amber-600 cursor-pointer">
                            <div>
                                <p class="font-medium text-gray-900">Include QR Code</p>
                                <p class="text-sm text-gray-600">Guest can scan for check-in</p>
                            </div>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer hover:bg-gray-50 p-3 rounded-lg transition">
                            <input type="checkbox" name="include_map_link" value="1" {{ ($template->include_map_link ?? true) ? 'checked' : '' }} class="w-4 h-4 rounded border-gray-300 text-amber-600 cursor-pointer">
                            <div>
                                <p class="font-medium text-gray-900">Include Map Link</p>
                                <p class="text-sm text-gray-600">Link to event venue location</p>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Preview Sidebar -->
            <div class="lg:col-span-1">
                <div class="sticky top-20 space-y-6">
                    <!-- Live Preview -->
                    <div class="bg-white rounded-xl p-6 border border-gray-200">
                        <h3 class="font-bold text-gray-900 mb-4">Preview</h3>
                        <div id="preview" class="w-full h-48 rounded-lg border-2 border-gray-200 flex items-center justify-center text-center p-4" style="background-color: #ffffff;">
                            <div id="preview-content">
                                <p class="text-sm text-gray-600">Colors will update in real-time</p>
                            </div>
                        </div>
                    </div>

                    <!-- Info Card -->
                    <div class="bg-blue-50 rounded-xl p-5 border border-blue-200">
                        <h3 class="font-bold text-blue-900 mb-3">ℹ️ How it works</h3>
                        <ul class="text-xs text-blue-800 space-y-2">
                            <li>✓ Upload template image from Canva</li>
                            <li>✓ QR code auto-generates for each guest</li>
                            <li>✓ Guest name appears on invitation</li>
                            <li>✓ Colors apply to text if no image</li>
                        </ul>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full bg-amber-600 hover:bg-amber-700 text-white font-bold py-3 rounded-lg transition">
                        <i class="fas fa-save mr-2"></i>
                        {{ $edit ? 'Update Template' : 'Create Template' }}
                    </button>

                    @if($edit)
                        <a href="{{ route('invitation-templates.index', $event) }}" class="block w-full bg-gray-100 hover:bg-gray-200 text-gray-900 font-bold py-3 rounded-lg transition text-center">
                            Cancel
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function applyTemplate(name, bgColor, textColor, accentColor) {
    document.querySelector('input[name="template_name"]').value = name;
    document.querySelector('input[name="background_color"]').value = bgColor;
    document.querySelector('input[name="text_color"]').value = textColor;
    document.querySelector('input[name="accent_color"]').value = accentColor;
    
    // Trigger updates
    updatePreview();
    
    // Scroll to top to show changes
    window.scrollTo({ top: 300, behavior: 'smooth' });
}

function previewImage(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('preview');
            preview.style.backgroundImage = `url('${e.target.result}')`;
            preview.style.backgroundSize = 'cover';
            preview.innerHTML = '';
        }
        reader.readAsDataURL(file);
    }
}

function updatePreview() {
    const bgColor = document.querySelector('input[name="background_color"]').value;
    const textColor = document.querySelector('input[name="text_color"]').value;
    const accentColor = document.querySelector('input[name="accent_color"]').value;
    
    const preview = document.getElementById('preview');
    preview.style.backgroundColor = bgColor;
    preview.style.borderColor = accentColor;
    
    const content = document.getElementById('preview-content');
    if (content) {
        content.style.color = textColor;
    }
}

// Real-time color update
document.querySelectorAll('input[type="color"]').forEach(input => {
    input.addEventListener('change', updatePreview);
});
</script>

@endsection
