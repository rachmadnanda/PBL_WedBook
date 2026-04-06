@extends('layouts.app')

@section('title', 'Invitation Templates')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white">Invitation Templates</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-2">Customize your wedding invitation design</p>
    </div>
    <a href="{{ route('invitation-templates.create', $event) }}" class="btn-gradient text-white px-5 py-2 rounded-xl hover:shadow-lg transition-all flex items-center gap-2">
        <i class="fas fa-plus"></i> Create Template
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($templates as $template)
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden hover:shadow-lg transition-all">
            <!-- Template Preview -->
            <div class="p-6" style="background-color: {{ $template->background_color }}">
                <div class="text-center space-y-3">
                    <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mx-auto">
                        <i class="fas fa-ring text-xl" style="color: {{ $template->accent_color }}"></i>
                    </div>
                    <h3 class="font-semibold" style="color: {{ $template->text_color }}">{{ $template->template_name }}</h3>
                    <p class="text-sm" style="color: {{ $template->text_color }}; opacity: 0.8">{{ Str::limit($template->message, 50) }}</p>
                </div>
            </div>

            <!-- Template Info -->
            <div class="p-4 space-y-3 border-t border-gray-200 dark:border-gray-700">
                <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                    <i class="fas fa-palette w-4"></i>
                    <span>Colors: 
                        <span class="inline-block w-3 h-3 rounded-full" style="background-color: {{ $template->accent_color }}"></span>
                    </span>
                </div>
                @if($template->include_qr_code)
                    <div class="flex items-center gap-2 text-sm text-green-600 dark:text-green-400">
                        <i class="fas fa-check-circle w-4"></i> QR Code Included
                    </div>
                @endif

                <!-- Actions -->
                <div class="flex gap-2 pt-2">
                    <a href="{{ route('invitation-templates.edit', [$event, $template]) }}" class="flex-1 bg-blue-500 text-white text-sm py-2 rounded-lg hover:bg-blue-600 transition text-center">
                        <i class="fas fa-edit mr-1"></i> Edit
                    </a>
                    <form action="{{ route('invitation-templates.destroy', [$event, $template]) }}" method="POST" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-500 text-white text-sm py-2 rounded-lg hover:bg-red-600 transition" onclick="return confirm('Delete this template?')">
                            <i class="fas fa-trash mr-1"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full bg-gradient-to-br from-amber-50 to-orange-50 dark:from-gray-800 dark:to-gray-900 rounded-2xl p-12 text-center border-2 border-dashed border-amber-200 dark:border-gray-700">
            <i class="fas fa-palette text-4xl text-amber-400 mb-3"></i>
            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">No Templates Yet</h3>
            <p class="text-gray-600 dark:text-gray-400 mb-4">Create your first invitation template to customize your guest invitations</p>
            <a href="{{ route('invitation-templates.create', $event) }}" class="btn-gradient text-white px-6 py-2 rounded-xl inline-flex items-center gap-2">
                <i class="fas fa-plus"></i> Create First Template
            </a>
        </div>
    @endforelse
</div>
@endsection
