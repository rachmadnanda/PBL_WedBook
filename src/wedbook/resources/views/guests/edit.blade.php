@extends('layouts.app')

@section('title', 'Edit Guest')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-serif font-bold text-[#3c2a1f]">Edit Guest</h1>
    <a href="{{ route('guests.index') }}" class="text-[#8b7355] hover:text-[#5c3e2a]">
        <i class="fas fa-arrow-left mr-2"></i> Back
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-[#e8e0d5] p-6">
    <form action="{{ route('guests.update', $guest) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label class="block text-[#5c3e2a] font-medium mb-2">Select Event *</label>
                <select name="event_id" class="w-full border border-[#e8e0d5] rounded-xl px-4 py-3 focus:outline-none focus:border-[#d4b88c]" required>
                    @foreach($events ?? [] as $event)
                        <option value="{{ $event->id }}" {{ $guest->event_id == $event->id ? 'selected' : '' }}>
                            {{ $event->title }} ({{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }})
                        </option>
                    @endforeach
                </select>
                @error('event_id')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div>
                <label class="block text-[#5c3e2a] font-medium mb-2">Full Name *</label>
                <input type="text" name="name" class="w-full border border-[#e8e0d5] rounded-xl px-4 py-3 focus:outline-none focus:border-[#d4b88c]" value="{{ old('name', $guest->name) }}" required>
                @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div>
                <label class="block text-[#5c3e2a] font-medium mb-2">Phone Number *</label>
                <input type="text" name="phone" class="w-full border border-[#e8e0d5] rounded-xl px-4 py-3 focus:outline-none focus:border-[#d4b88c]" value="{{ old('phone', $guest->phone) }}" required>
                @error('phone')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div>
                <label class="block text-[#5c3e2a] font-medium mb-2">Email (Optional)</label>
                <input type="email" name="email" class="w-full border border-[#e8e0d5] rounded-xl px-4 py-3 focus:outline-none focus:border-[#d4b88c]" value="{{ old('email', $guest->email) }}">
                @error('email')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div class="md:col-span-2">
                <label class="block text-[#5c3e2a] font-medium mb-2">Notes (Optional)</label>
                <textarea name="notes" rows="3" class="w-full border border-[#e8e0d5] rounded-xl px-4 py-3 focus:outline-none focus:border-[#d4b88c]">{{ old('notes', $guest->notes) }}</textarea>
                @error('notes')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
        </div>
        
        <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-[#e8e0d5]">
            <a href="{{ route('guests.index') }}" class="px-6 py-2 border border-[#e8e0d5] rounded-xl text-[#5c3e2a] hover:bg-gray-50 transition">Cancel</a>
            <button type="submit" class="btn-gradient text-white px-6 py-2 rounded-xl hover:shadow-lg transition-all">
                <i class="fas fa-save mr-2"></i> Update Guest
            </button>
        </div>
    </form>
</div>
@endsection