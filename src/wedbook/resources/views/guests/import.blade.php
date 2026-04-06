@extends('layouts.app')

@section('title', 'Import Guests')

@section('content')
<div class="mb-6">
    <a href="{{ route('guests.index') }}" class="text-[#d4b88c] hover:text-[#c4a26a]">
        <i class="fas fa-arrow-left mr-2"></i> Kembali
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm border border-[#e8e0d5] p-6">
            <h1 class="text-3xl font-serif font-bold text-[#3c2a1f] mb-6">Import Guests dari Excel</h1>

            <form action="{{ route('guests.import') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-[#5c3e2a] text-sm font-semibold mb-2">Pilih Event</label>
                    <select name="event_id" required class="w-full border border-[#e8e0d5] rounded-xl px-4 py-2 focus:outline-none focus:border-[#d4b88c]">
                        <option value="">-- Pilih Event --</option>
                        @foreach($events as $event)
                            <option value="{{ $event->id }}">{{ $event->title }}</option>
                        @endforeach
                    </select>
                    @error('event_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-[#5c3e2a] text-sm font-semibold mb-2">Upload File Excel</label>
                    <div class="border-2 border-dashed border-[#e8e0d5] rounded-xl p-6 text-center cursor-pointer hover:border-[#d4b88c] transition"
                         onclick="document.getElementById('file-input').click()">
                        <i class="fas fa-cloud-upload-alt text-4xl text-[#d4b88c] mb-3"></i>
                        <p class="text-[#5c3e2a] font-medium">Drag file atau klik untuk upload</p>
                        <p class="text-[#8b7355] text-sm mt-1">Format: .xlsx, .xls, .csv</p>
                        <input type="file" id="file-input" name="file" accept=".xlsx,.xls,.csv" required class="hidden"
                               onchange="document.getElementById('file-name').textContent = this.files[0].name">
                    </div>
                    <p id="file-name" class="text-[#8b7355] text-sm mt-2"></p>
                    @error('file')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full btn-gradient text-white px-4 py-3 rounded-xl text-lg font-semibold hover:shadow-lg transition-all">
                    <i class="fas fa-upload mr-2"></i> Import Guests
                </button>
            </form>
        </div>
    </div>

    <div>
        <div class="bg-white rounded-2xl shadow-sm border border-[#e8e0d5] p-6">
            <h3 class="text-lg font-serif font-bold text-[#3c2a1f] mb-4">Format Excel</h3>
            <div class="space-y-3 text-sm text-[#8b7355]">
                <p><strong>Kolom yang diperlukan:</strong></p>
                <ul class="list-disc list-inside space-y-1 ml-2">
                    <li><strong>name</strong> (wajib)</li>
                    <li><strong>phone</strong> (wajib)</li>
                    <li>email (opsional)</li>
                    <li>category (opsional)</li>
                    <li>notes (opsional)</li>
                </ul>
            </div>

            <div class="bg-[#faf7f2] rounded-xl p-4 mt-6">
                <p class="text-[#5c3e2a] font-semibold text-sm mb-2">Contoh:</p>
                <div class="text-xs font-mono text-[#8b7355] space-y-1">
                    <p>name | phone | email</p>
                    <p>--- | --- | ---</p>
                    <p>John Doe | 081234567890 | john@email.com</p>
                    <p>Jane Smith | 082345678901 | jane@email.com</p>
                </div>
            </div>

            <a href="{{ route('export.all-guests-excel') }}" class="block mt-4 text-center px-4 py-2 bg-gray-100 text-[#5c3e2a] rounded-xl hover:bg-gray-200 transition text-sm font-medium">
                📥 Download Template
            </a>
        </div>
    </div>
</div>
@endsection
