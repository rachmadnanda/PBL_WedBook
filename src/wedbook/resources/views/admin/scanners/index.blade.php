@extends('layouts.app')

@section('title', 'Scanner Management')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-4xl font-bold text-gray-900">Scanner Management</h1>
            <p class="text-gray-600 mt-2">Manage scanner users and their event assignments</p>
        </div>
        <a href="{{ route('admin.scanners.create') }}" class="bg-gradient-to-r from-amber-600 to-orange-600 hover:from-amber-700 hover:to-orange-700 text-white px-6 py-3 rounded-lg font-semibold flex items-center gap-2 transition-all hover:shadow-lg">
            <i class="fas fa-plus"></i> Create Scanner
        </a>
    </div>

    @if($scanners->isEmpty())
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-12 text-center">
        <div class="mb-4">
            <i class="fas fa-qrcode text-4xl text-gray-300"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">No Scanners Found</h3>
        <p class="text-gray-600 mb-6">You haven't created any scanner users yet.</p>
        <a href="{{ route('admin.scanners.create') }}" class="bg-amber-600 hover:bg-amber-700 text-white px-6 py-2 rounded-lg font-semibold inline-block transition">
            Create First Scanner
        </a>
    </div>
    @else
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-200 bg-gray-50">
                    <th class="text-left px-6 py-4 font-semibold text-gray-900">Name</th>
                    <th class="text-left px-6 py-4 font-semibold text-gray-900">Email</th>
                    <th class="text-left px-6 py-4 font-semibold text-gray-900">Assigned Event</th>
                    <th class="text-center px-6 py-4 font-semibold text-gray-900">Status</th>
                    <th class="text-right px-6 py-4 font-semibold text-gray-900">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($scanners as $scanner)
                <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-orange-500 rounded-full flex items-center justify-center">
                                <i class="fas fa-qrcode text-white"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">{{ $scanner->name }}</p>
                                <p class="text-xs text-gray-600">ID: {{ $scanner->id }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $scanner->email }}</td>
                    <td class="px-6 py-4">
                        @if($scanner->eventScanners->count() > 0)
                            @foreach($scanner->eventScanners as $assignment)
                            <span class="inline-block bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">
                                {{ $assignment->event->title }}
                            </span>
                            @endforeach
                        @else
                            <span class="text-gray-500 text-sm italic">Not assigned</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold text-white bg-green-600">
                            ✓ Active
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.scanners.show', $scanner) }}" class="text-amber-600 hover:text-amber-700 font-semibold transition" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.scanners.edit', $scanner) }}" class="text-blue-600 hover:text-blue-700 font-semibold transition" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.scanners.destroy', $scanner) }}" style="display: inline;" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-700 font-semibold transition" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($scanners->hasPages())
    <div class="mt-8">
        {{ $scanners->links() }}
    </div>
    @endif
    @endif
</div>
@endsection