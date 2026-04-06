@extends('layouts.app')

@section('title', 'Edit Guest')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white">Edit Guest</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-2">Update guest information</p>
    </div>
    <a href="{{ route('guests.index') }}" class="text-amber-600 hover:text-amber-700 dark:text-amber-400 dark:hover:text-amber-300 font-medium flex items-center gap-2">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
    <form action="{{ route('guests.update', $guest) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Select Event *</label>
                <select name="event_id" class="w-full border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 rounded-xl px-4 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-amber-600 focus:ring-1 focus:ring-amber-600 transition" required>
                    @foreach($events ?? [] as $event)
                        <option value="{{ $event->id }}" {{ $guest->event_id == $event->id ? 'selected' : '' }}>
                            {{ $event->title }} ({{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }})
                        </option>
                    @endforeach
                </select>
                @error('event_id')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div>
                <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Full Name *</label>
                <input type="text" name="name" class="w-full border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 rounded-xl px-4 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-amber-600 focus:ring-1 focus:ring-amber-600 transition" value="{{ old('name', $guest->name) }}" required>
                @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div>
                <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Phone Number *</label>
                <input type="text" name="phone" class="w-full border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 rounded-xl px-4 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-amber-600 focus:ring-1 focus:ring-amber-600 transition" value="{{ old('phone', $guest->phone) }}" required>
                @error('phone')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div>
                <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Email (Optional)</label>
                <input type="email" name="email" class="w-full border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 rounded-xl px-4 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-amber-600 focus:ring-1 focus:ring-amber-600 transition" value="{{ old('email', $guest->email) }}">
                @error('email')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div class="md:col-span-2">
                <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Notes (Optional)</label>
                <textarea name="notes" rows="3" class="w-full border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 rounded-xl px-4 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-amber-600 focus:ring-1 focus:ring-amber-600 transition">{{ old('notes', $guest->notes) }}</textarea>
                @error('notes')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
        </div>
        
        <div class="flex justify-end gap-3 mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('guests.index') }}" class="px-6 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition font-medium">Cancel</a>
            <button type="submit" class="btn-gradient text-white px-6 py-2 rounded-xl transition font-medium">
                <i class="fas fa-save mr-2"></i> Update Guest
            </button>
        </div>
    </form>
</div>
@endsection