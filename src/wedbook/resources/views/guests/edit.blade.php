@extends('layouts.main-layout')

@section('title', 'Edit Guest')

@section('header')
<div>
    <h2 class="serif-font text-2xl text-stone-900 font-bold">Edit Guest</h2>
    <p class="text-xs text-stone-500 mt-1">Update information for {{ $guest->name }}</p>
</div>
<a href="{{ route('guests.index') }}" class="flex items-center gap-2 px-4 py-2 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl transition-colors font-bold text-sm">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
    Cancel
</a>
@endsection

@section('content')
<div class="max-w-2xl mx-auto">
    @if ($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200/60 rounded-xl p-4">
            <p class="text-red-700 font-bold text-sm mb-2">Please fix the following errors:</p>
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li class="text-red-600 text-sm">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-[#faf9f8] rounded-2xl overflow-hidden border border-stone-200/60 p-8">
        <form action="{{ route('guests.update', $guest) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-bold text-stone-900 mb-2">Select Event *</label>
                <select name="event_id" class="w-full border border-stone-200/60 bg-white rounded-xl px-4 py-3 text-stone-900 font-medium focus:outline-none focus:ring-2 focus:ring-[#7a5d47]/20 focus:border-[#7a5d47] transition" required>
                    @foreach($events ?? [] as $event)
                        <option value="{{ $event->id }}" {{ $guest->event_id == $event->id ? 'selected' : '' }}>
                            {{ $event->title }} ({{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }})
                        </option>
                    @endforeach
                </select>
                @error('event_id')<p class="text-red-600 text-sm mt-1 font-medium">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-stone-900 mb-2">Full Name *</label>
                    <input type="text" name="name" class="w-full border border-stone-200/60 bg-white rounded-xl px-4 py-3 text-stone-900 font-medium focus:outline-none focus:ring-2 focus:ring-[#7a5d47]/20 focus:border-[#7a5d47] transition" value="{{ old('name', $guest->name) }}" required>
                    @error('name')<p class="text-red-600 text-sm mt-1 font-medium">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-stone-900 mb-2">Phone Number *</label>
                    <input type="text" name="phone" class="w-full border border-stone-200/60 bg-white rounded-xl px-4 py-3 text-stone-900 font-medium focus:outline-none focus:ring-2 focus:ring-[#7a5d47]/20 focus:border-[#7a5d47] transition" value="{{ old('phone', $guest->phone) }}" required>
                    @error('phone')<p class="text-red-600 text-sm mt-1 font-medium">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-stone-900 mb-2">Email Address <span class="text-stone-400 font-normal">(Optional)</span></label>
                <input type="email" name="email" class="w-full border border-stone-200/60 bg-white rounded-xl px-4 py-3 text-stone-900 font-medium focus:outline-none focus:ring-2 focus:ring-[#7a5d47]/20 focus:border-[#7a5d47] transition" value="{{ old('email', $guest->email) }}">
                @error('email')<p class="text-red-600 text-sm mt-1 font-medium">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-stone-900 mb-2">Notes <span class="text-stone-400 font-normal">(Optional)</span></label>
                <textarea name="notes" rows="4" class="w-full border border-stone-200/60 bg-white rounded-xl px-4 py-3 text-stone-900 font-medium focus:outline-none focus:ring-2 focus:ring-[#7a5d47]/20 focus:border-[#7a5d47] transition resize-none">{{ old('notes', $guest->notes) }}</textarea>
                @error('notes')<p class="text-red-600 text-sm mt-1 font-medium">{{ $message }}</p>@enderror
            </div>

            <div class="flex justify-end gap-3 pt-6 border-t border-stone-200/60">
                <a href="{{ route('guests.index') }}" class="px-6 py-2 border border-stone-200/60 bg-white text-stone-600 hover:bg-stone-100 rounded-xl font-bold transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-[#7a5d47] hover:bg-[#6a4f3d] text-white rounded-xl font-bold transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Update Guest
                </button>
            </div>
        </form>
    </div>
</div>
@endsection