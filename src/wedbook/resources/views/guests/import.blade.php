@extends('layouts.main-layout')

@section('title', 'Impor Tamu')

@section('header')
<div>
    <h2 class="text-2xl text-stone-900 font-bold">Impor Tamu</h2>
    <p class="text-xs text-stone-500 mt-1">Impor daftar tamu secara massal menggunakan berkas Excel</p>
</div>
<a href="{{ route('guests.index') }}" class="flex items-center gap-2 px-4 py-2 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl transition-colors font-bold text-sm">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
    Batal
</a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm border border-stone-200/60 p-6">
            <h3 class="text-lg font-bold text-stone-900 mb-6">Unggah Berkas Excel</h3>

            <form action="{{ route('guests.import') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-stone-800 text-sm font-bold mb-2">Pilih Acara</label>
                    <select name="event_id" required class="w-full border border-stone-200/60 rounded-xl px-4 py-3 focus:outline-none focus:border-[#7a5d47] focus:ring-1 focus:ring-[#7a5d47] transition">
                        <option value="">-- Pilih Acara --</option>
                        @foreach($events as $event)
                            <option value="{{ $event->id }}">{{ $event->title }}</option>
                        @endforeach
                    </select>
                    @error('event_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-stone-800 text-sm font-bold mb-2">Unggah File Excel</label>
                    <div class="border-2 border-dashed border-stone-300 rounded-xl p-6 text-center cursor-pointer hover:border-[#7a5d47] transition"
                         onclick="document.getElementById('file-input').click()">
                        <i class="fas fa-cloud-upload-alt text-4xl text-[#7a5d47] mb-3"></i>
                        <p class="text-stone-800 font-medium">Seret file ke sini atau klik untuk unggah</p>
                        <p class="text-stone-500 text-sm mt-1">Format: .xlsx, .xls, .csv</p>
                        <input type="file" id="file-input" name="file" accept=".xlsx,.xls,.csv" required class="hidden"
                               onchange="document.getElementById('file-name').textContent = this.files[0].name">
                    </div>
                    <p id="file-name" class="text-stone-600 text-sm mt-2"></p>
                    @error('file')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full bg-[#7a5d47] hover:bg-[#6a4f3d] text-white px-4 py-3 rounded-xl text-md font-bold hover:shadow-lg transition-all flex items-center justify-center gap-2">
                    <i class="fas fa-upload"></i> Impor Tamu
                </button>
            </form>
        </div>
    </div>

    <div>
        <div class="bg-white rounded-2xl shadow-sm border border-stone-200/60 p-6">
            <h3 class="text-lg font-bold text-stone-900 mb-4">Format Excel</h3>
            <div class="space-y-3 text-sm text-stone-600">
                <p><strong>Kolom yang diperlukan:</strong></p>
                <ul class="list-disc list-inside space-y-1 ml-2">
                    <li><strong>name</strong> (wajib)</li>
                    <li><strong>phone</strong> (wajib)</li>
                    <li>email (opsional)</li>
                    <li>category (opsional)</li>
                    <li>notes (opsional)</li>
                </ul>
            </div>

            <div class="bg-[#faf9f8] rounded-xl p-4 mt-6 border border-stone-200/60">
                <p class="text-stone-800 font-bold text-sm mb-2">Contoh:</p>
                <div class="text-xs font-mono text-stone-600 space-y-1">
                    <p>name | phone | email</p>
                    <p>--- | --- | ---</p>
                    <p>John Doe | 081234567890 | john@email.com</p>
                    <p>Jane Smith | 082345678901 | jane@email.com</p>
                </div>
            </div>

            <a href="{{ route('export.all-guests-excel') }}" class="block mt-4 text-center px-4 py-2.5 bg-stone-100 text-stone-700 rounded-xl hover:bg-stone-200 transition text-sm font-bold border border-stone-200">
                📥 Unduh Templat
            </a>
        </div>
    </div>
</div>
@endsection
