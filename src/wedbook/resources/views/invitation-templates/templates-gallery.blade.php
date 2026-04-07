@extends('layouts.app')

@section('title', 'Invitation Templates - ' . $event->title)

@section('content')
<div class="flex gap-6">
    <!-- Left Content -->
    <div class="flex-1">
        <div class="mb-6">
            <a href="{{ route('events.show', $event) }}" class="text-amber-600 hover:text-amber-700 dark:text-amber-400 text-sm font-medium flex items-center gap-2 mb-4">
                <i class="fas fa-arrow-left"></i> Back to Event
            </a>
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white">Invitation Templates</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-2">Design beautiful digital invitations for {{ $event->title }}</p>
        </div>

        <!-- Templates Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($templates as $template)
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden hover:shadow-lg transition-all group">
                    <!-- Preview -->
                    <div class="p-8 text-center relative overflow-hidden" style="background: linear-gradient(135deg, {{ $template->background_color }} 0%, {{ $template->accent_color }}20 100%)">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16"></div>
                        <div class="relative">
                            <div class="w-16 h-16 bg-white/30 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-ring text-2xl" style="color: {{ $template->accent_color }}"></i>
                            </div>
                            <h3 class="text-xl font-bold mb-2" style="color: {{ $template->text_color }}">{{ $template->template_name }}</h3>
                            <p class="text-sm mb-4" style="color: {{ $template->text_color }}; opacity: 0.8">{{ Str::limit($template->message, 50) }}</p>
                            
                            <!-- Features -->
                            <div class="flex justify-center gap-3 text-xs mt-4">
                                @if($template->include_qr_code)
                                    <span class="px-2 py-1 bg-white/20 rounded-full" style="color: {{ $template->text_color }}">📱 QR Code</span>
                                @endif
                                @if($template->include_map_link)
                                    <span class="px-2 py-1 bg-white/20 rounded-full" style="color: {{ $template->text_color }}">🗺️ Map</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="p-4 space-y-3 border-t border-gray-200 dark:border-gray-700">
                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('invitation-templates.edit', [$event, $template]) }}" class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-3 rounded-lg text-sm text-center transition">
                                <i class="fas fa-edit mr-1"></i> Edit
                            </a>
                            <form action="{{ route('invitation-templates.destroy', [$event, $template]) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white py-2 px-3 rounded-lg text-sm transition" onclick="return confirm('Delete?')">
                                    <i class="fas fa-trash mr-1"></i> Delete
                                </button>
                            </form>
                        </div>
                        <a href="{{ route('invitation-templates.preview', [$event, $template]) }}" class="w-full border border-gray-300 dark:border-gray-600 py-2 px-3 rounded-lg text-sm hover:bg-gray-100 dark:hover:bg-gray-700 transition block text-center">
                            <i class="fas fa-eye mr-1"></i> Preview
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-gradient-to-br from-amber-50 to-orange-50 dark:from-gray-800 dark:to-gray-900 rounded-2xl p-12 text-center border-2 border-dashed border-amber-200 dark:border-gray-700">
                    <div class="text-4xl mb-3">🎨</div>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">No Templates Yet</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">Create your first invitation template to customize your guest invitations</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Right Sidebar -->
    <aside class="w-80 hidden lg:block">
        <div class="sticky top-20 space-y-6">
            <!-- Bride & Groom Names -->
            <div class="bg-gradient-to-br from-pink-50 to-red-50 dark:from-pink-900/20 dark:to-red-900/20 rounded-2xl p-6 border border-pink-200 dark:border-pink-800">
                <h3 class="font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                    <i class="fas fa-heart text-red-600"></i> Couple Names
                </h3>
                <form method="POST" action="{{ route('events.update', $event) }}" class="space-y-3">
                    @csrf @method('PUT')
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Groom Name</label>
                        <input type="text" name="groom_name" value="{{ $event->groom_name }}" placeholder="Enter groom name" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white focus:ring-pink-500 focus:border-pink-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Bride Name</label>
                        <input type="text" name="bride_name" value="{{ $event->bride_name }}" placeholder="Enter bride name" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white focus:ring-pink-500 focus:border-pink-500">
                    </div>
                    <button type="submit" class="w-full bg-pink-600 hover:bg-pink-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                        <i class="fas fa-save mr-2"></i> Save Names
                    </button>
                </form>
            </div>

            <!-- Create Template Card -->
            <div class="bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl p-6 text-white shadow-lg">
                <div class="text-3xl mb-2">✨</div>
                <h3 class="text-lg font-bold mb-2">Create New Template</h3>
                <p class="text-sm text-white/90 mb-4">Design a custom invitation template with your own colors and message</p>
                <a href="{{ route('invitation-templates.create', $event) }}" class="w-full bg-white text-amber-600 font-semibold py-2 px-4 rounded-lg hover:bg-white/90 transition text-center block">
                    <i class="fas fa-plus mr-2"></i> New Template
                </a>
            </div>

            <!-- Event Info Card -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-200 dark:border-gray-700">
                <h3 class="font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                    <i class="fas fa-calendar text-amber-600"></i> Event Details
                </h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <p class="text-gray-600 dark:text-gray-400">Title</p>
                        <p class="font-medium text-gray-900 dark:text-white">{{ $event->title }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 dark:text-gray-400">Date</p>
                        <p class="font-medium text-gray-900 dark:text-white">{{ $event->event_date->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 dark:text-gray-400">Venue</p>
                        <p class="font-medium text-gray-900 dark:text-white">{{ $event->venue_name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 dark:text-gray-400">Total Guests</p>
                        <p class="font-medium text-gray-900 dark:text-white">{{ $event->guests->count() }} guests</p>
                    </div>
                </div>
            </div>

            <!-- Templates Tips -->
            <div class="bg-blue-50 dark:bg-blue-900/20 rounded-2xl p-6 border border-blue-200 dark:border-blue-800">
                <h3 class="font-bold text-blue-900 dark:text-blue-300 mb-3 flex items-center gap-2">
                    <i class="fas fa-lightbulb"></i> Tips
                </h3>
                <ul class="text-sm text-blue-800 dark:text-blue-200 space-y-2">
                    <li><strong>Colors:</strong> Choose complementary colors for professional look</li>
                    <li><strong>Message:</strong> Keep invitation message short and clear</li>
                    <li><strong>QR Code:</strong> Include QR for easy check-in</li>
                    <li><strong>Preview:</strong> Test template before sending to guests</li>
                </ul>
            </div>

            <!-- Quick Stats -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-200 dark:border-gray-700">
                <h3 class="font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                    <i class="fas fa-chart-pie text-amber-600"></i> Stats
                </h3>
                <div class="grid grid-cols-2 gap-3">
                    <div class="text-center p-3 bg-gradient-to-br from-amber-50 to-orange-50 dark:from-amber-900/20 dark:to-orange-900/20 rounded-lg">
                        <p class="text-2xl font-bold text-amber-600">{{ $templates->count() }}</p>
                        <p class="text-xs text-gray-600 dark:text-gray-400">Templates</p>
                    </div>
                    <div class="text-center p-3 bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-blue-900/20 dark:to-cyan-900/20 rounded-lg">
                        <p class="text-2xl font-bold text-blue-600">{{ $event->guests->count() }}</p>
                        <p class="text-xs text-gray-600 dark:text-gray-400">Guests</p>
                    </div>
                </div>
            </div>
        </div>
    </aside>
</div>

<script>
// Preview functionality handled by route links
</script>
@endsection
