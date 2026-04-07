@extends('layouts.app')

@section('title', 'Scanner: ' . $scanner->name)

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="mb-8 flex items-center justify-between">
        <div>
            <a href="{{ route('admin.scanners.index') }}" class="text-amber-600 hover:text-amber-700 font-semibold mb-4 inline-flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Back to Scanners
            </a>
            <h1 class="text-4xl font-bold text-gray-900 mt-2">{{ $scanner->name }}</h1>
            <p class="text-gray-600 mt-2">Scanner ID: <span class="font-mono">{{ $scanner->id }}</span></p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.scanners.edit', $scanner) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold flex items-center gap-2 transition">
                <i class="fas fa-edit"></i> Edit
            </a>
            <form method="POST" action="{{ route('admin.scanners.destroy', $scanner) }}" style="display: inline;" onsubmit="return confirm('Are you sure? This cannot be undone.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg font-semibold flex items-center gap-2 transition">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-6 mb-8">
        <!-- Scanner Info Card -->
        <div class="col-span-2 bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Account Information</h2>
            
            <div class="space-y-6">
                <!-- Email -->
                <div>
                    <p class="text-gray-600 text-sm font-semibold">Email Address</p>
                    <p class="text-gray-900 text-lg font-mono mt-1">{{ $scanner->email }}</p>
                </div>

                <!-- Role -->
                <div>
                    <p class="text-gray-600 text-sm font-semibold">Role</p>
                    <div class="mt-2">
                        <span class="bg-amber-100 text-amber-800 px-3 py-1 rounded-full text-sm font-semibold">
                            Scanner
                        </span>
                    </div>
                </div>

                <!-- Created Date -->
                <div>
                    <p class="text-gray-600 text-sm font-semibold">Account Created</p>
                    <p class="text-gray-900 text-lg mt-1">{{ $scanner->created_at->format('d M Y H:i') }}</p>
                </div>

                <!-- Assigned Event -->
                <div class="pt-6 border-t border-gray-200">
                    <p class="text-gray-600 text-sm font-semibold mb-3">Assigned Event</p>
                    @if($scanner->eventScanners->count() > 0)
                        @foreach($scanner->eventScanners as $assignment)
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <h4 class="font-bold text-blue-900">{{ $assignment->event->title }}</h4>
                            <p class="text-blue-800 text-sm mt-1">
                                <i class="fas fa-calendar-alt mr-2"></i>
                                {{ $assignment->event->event_date->format('d M Y H:i') }}
                            </p>
                            <p class="text-blue-800 text-sm mt-1">
                                <i class="fas fa-map-marker-alt mr-2"></i>
                                {{ $assignment->event->venue_name }}
                            </p>
                        </div>
                        @endforeach
                    @else
                        <span class="text-gray-500 italic">Not assigned to any event</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Statistics Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Statistics</h3>
            
            <div class="space-y-4">
                <!-- Total Scans -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-4 border border-blue-200">
                    <p class="text-blue-600 text-sm font-semibold">Total Scans</p>
                    <p class="text-3xl font-bold text-blue-900 mt-2">{{ $scanner->scanLogs->count() }}</p>
                </div>

                <!-- Recent Activity -->
                @if($scanner->scanLogs->count() > 0)
                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-4 border border-green-200">
                    <p class="text-green-600 text-sm font-semibold">Last Scan</p>
                    <p class="text-gray-900 font-semibold mt-2">
                        {{ $scanner->scanLogs->first()->scanned_at->diffForHumans() }}
                    </p>
                </div>
                @endif

                <!-- Status -->
                <div class="bg-gradient-to-br from-green-50 to-emerald-100 rounded-lg p-4 border border-green-200">
                    <p class="text-green-600 text-sm font-semibold">Status</p>
                    <div class="mt-2">
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold text-white bg-green-600">
                            ✓ Active
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Scan History -->
    @if($scanner->scanLogs->count() > 0)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Recent Scan History</h2>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50">
                        <th class="text-left px-6 py-3 font-semibold text-gray-900">Time</th>
                        <th class="text-left px-6 py-3 font-semibold text-gray-900">Guest Name</th>
                        <th class="text-left px-6 py-3 font-semibold text-gray-900">Category</th>
                        <th class="text-center px-6 py-3 font-semibold text-gray-900">Type</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($scanner->scanLogs->take(20) as $log)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                        <td class="px-6 py-3 text-sm text-gray-600">
                            {{ $log->scanned_at->format('d M Y H:i:s') }}
                        </td>
                        <td class="px-6 py-3 font-semibold text-gray-900">{{ $log->guest->name }}</td>
                        <td class="px-6 py-3">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold
                                @if($log->guest->category === 'Family')
                                    bg-blue-100 text-blue-800
                                @elseif($log->guest->category === 'Friends')
                                    bg-green-100 text-green-800
                                @elseif($log->guest->category === 'Colleagues')
                                    bg-purple-100 text-purple-800
                                @else
                                    bg-gray-100 text-gray-800
                                @endif
                            ">
                                {{ $log->guest->category }}
                            </span>
                        </td>
                        <td class="px-6 py-3 text-center">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold text-white bg-green-600">
                                {{ ucfirst($log->scan_type) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($scanner->scanLogs->count() > 20)
        <p class="text-gray-600 text-sm mt-4 text-center">Showing latest 20 scans of {{ $scanner->scanLogs->count() }} total</p>
        @endif
    </div>
    @endif
</div>
@endsection