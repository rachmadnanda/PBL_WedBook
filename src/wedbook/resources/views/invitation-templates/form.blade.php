@extends('layouts.app')

@section('title', $edit ? 'Edit Invitation Template' : 'Create Invitation Template')

@section('content')
<div class="mb-6">
    <a href="{{ route('events.show', $event) }}" class="text-amber-600 hover:text-amber-700 dark:text-amber-400 dark:hover:text-amber-300 text-sm font-medium flex items-center gap-2">
        <i class="fas fa-arrow-left"></i> Back to {{ $event->title }}
    </a>
    <h1 class="text-4xl font-bold text-gray-900 dark:text-white mt-4">{{ $edit ? 'Edit' : 'Create' }} Invitation Template</h1>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form -->
    <div class="lg:col-span-2">
        <form action="{{ $edit ? route('invitation-templates.update', [$event, $template]) : route('invitation-templates.store', $event) }}" method="POST" class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-6 space-y-6">
            @csrf
            @if($edit) @method('PUT') @endif

            <!-- Template Name -->
            <div>
                <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Template Name</label>
                <input type="text" name="template_name" value="{{ $template->template_name ?? 'Default' }}" required class="w-full border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 rounded-xl px-4 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-amber-600 focus:ring-1 focus:ring-amber-600 transition">
                @error('template_name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Message -->
            <div>
                <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Invitation Message</label>
                <textarea name="message" rows="4" class="w-full border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 rounded-xl px-4 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-amber-600 focus:ring-1 focus:ring-amber-600 transition" required>{{ $template->message ?? 'You are cordially invited to our special celebration' }}</textarea>
                <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">Keep it short and meaningful</p>
                @error('message') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Color Customization -->
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Background Color</label>
                    <input type="color" name="background_color" value="{{ $template->background_color ?? '#ffffff' }}" class="w-full h-12 rounded-xl cursor-pointer border border-gray-300 dark:border-gray-600 transition hover:border-amber-600">
                </div>
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Text Color</label>
                    <input type="color" name="text_color" value="{{ $template->text_color ?? '#1a1a1a' }}" class="w-full h-12 rounded-xl cursor-pointer border border-gray-300 dark:border-gray-600 transition hover:border-amber-600">
                </div>
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Accent Color</label>
                    <input type="color" name="accent_color" value="{{ $template->accent_color ?? '#d4b88c' }}" class="w-full h-12 rounded-xl cursor-pointer border border-gray-300 dark:border-gray-600 transition hover:border-amber-600">
                </div>
            </div>

            <!-- Include Options -->
            <div class="space-y-3">
                <label class="flex items-center gap-3 text-gray-700 dark:text-gray-300 cursor-pointer hover:text-amber-600 dark:hover:text-amber-400 transition">
                    <input type="checkbox" name="include_qr_code" value="1" {{ ($template->include_qr_code ?? true) ? 'checked' : '' }} class="w-5 h-5 rounded accent-amber-600">
                    <span class="font-medium">Include QR Code</span>
                </label>
                <label class="flex items-center gap-3 text-gray-700 dark:text-gray-300 cursor-pointer hover:text-amber-600 dark:hover:text-amber-400 transition">
                    <input type="checkbox" name="include_map_link" value="1" {{ ($template->include_map_link ?? true) ? 'checked' : '' }} class="w-5 h-5 rounded accent-amber-600">
                    <span class="font-medium">Include Map Link</span>
                </label>
            </div>

            <!-- Buttons -->
            <div class="flex gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                <button type="submit" class="btn-gradient text-white px-6 py-2 rounded-xl hover:shadow-lg transition-all flex-1 font-medium">
                    <i class="fas fa-save mr-2"></i> {{ $edit ? 'Update' : 'Create' }} Template
                </button>
                <a href="{{ route('events.show', $event) }}" class="border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 px-6 py-2 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition font-medium">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <!-- Preview -->
    <div>
        <div class="sticky top-8">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Preview</h3>
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-6" style="background-color: #ffffff" id="preview-bg">
                    <div class="text-center space-y-3">
                        <div class="w-16 h-16 bg-gray-200 rounded-full flex items-center justify-center mx-auto">
                            <i class="fas fa-ring text-2xl text-gray-400"></i>
                        </div>
                        <h2 class="font-serif font-bold text-xl" style="color: #1a1a1a" id="preview-text">You are cordially invited</h2>
                        <p class="text-sm" style="color: #666; font-size: 14px">{{ $event->title }}</p>
                        <div class="my-4 p-3 bg-gray-100 rounded-lg">
                            <div class="text-gray-400 text-xs">QR Code</div>
                        </div>
                        <p class="text-xs" style="color: #999">
                            <i class="fas fa-calendar-alt mr-2"></i>
                            {{ $event->event_date->format('d F Y') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Live preview update
    document.querySelectorAll('input[type="color"], textarea[name="message"]').forEach(el => {
        el.addEventListener('change', function() {
            const bg = document.querySelector('input[name="background_color"]');
            const text = document.querySelector('input[name="text_color"]');
            const msg = document.querySelector('textarea[name="message"]');
            
            document.getElementById('preview-bg').style.backgroundColor = bg.value;
            document.getElementById('preview-text').style.color = text.value;
            document.getElementById('preview-text').textContent = msg.value;
        });
    });
</script>
@endsection
