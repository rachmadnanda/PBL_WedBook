@extends('layouts.app')

@section('title', 'Scanner')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="text-center mb-8">
        <div class="w-20 h-20 bg-gradient-to-br from-amber-600 to-orange-600 dark:from-amber-700 dark:to-orange-700 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
            <i class="fas fa-qrcode text-white text-3xl"></i>
        </div>
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white">QR Scanner</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-3">Scan or enter QR codes to check-in guests and distribute souvenirs</p>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 p-8">
        <div class="mb-6">
            <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-3">QR Code Input</label>
            <input type="text" id="qrInput" class="w-full border-2 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 rounded-xl px-4 py-4 text-lg text-gray-900 dark:text-white focus:outline-none focus:border-amber-600 focus:ring-2 focus:ring-amber-600/20 transition" placeholder="Scan or enter QR code..." autofocus>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-8">
            <button id="checkInBtn" class="bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 dark:from-green-700 dark:to-emerald-700 dark:hover:from-green-600 dark:hover:to-emerald-600 text-white py-4 rounded-xl font-bold text-lg flex items-center justify-center gap-2 transition-all hover:shadow-lg">
                <i class="fas fa-check-circle text-xl"></i> Check In
            </button>
            <button id="souvenirBtn" class="bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 dark:from-purple-700 dark:to-pink-700 dark:hover:from-purple-600 dark:hover:to-pink-600 text-white py-4 rounded-xl font-bold text-lg flex items-center justify-center gap-2 transition-all hover:shadow-lg">
                <i class="fas fa-gift text-xl"></i> Souvenir
            </button>
        </div>

        <div id="result" class="hidden p-6 rounded-xl text-center font-semibold text-lg"></div>

        <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700 text-center text-sm text-gray-600 dark:text-gray-400">
            <i class="fas fa-shield-alt mr-2 text-amber-600 dark:text-amber-400"></i>
            <span class="font-medium">Anti Double Check-in & Double Souvenir Protection Active</span>
        </div>
    </div>

    <!-- Information Card -->
    <div class="mt-6 bg-amber-50 dark:bg-amber-900/20 border-2 border-amber-200 dark:border-amber-700 rounded-xl p-6">
        <div class="flex gap-4 items-start">
            <i class="fas fa-info-circle text-amber-600 dark:text-amber-400 text-xl mt-1"></i>
            <div>
                <h3 class="font-semibold text-amber-950 dark:text-amber-100 mb-2">Quick Tips</h3>
                <ul class="text-sm text-amber-900 dark:text-amber-200 space-y-1">
                    <li>• Position your QR code reader over the guest's QR code</li>
                    <li>• Press Enter or click the button to process</li>
                    <li>• Green check confirms successful check-in</li>
                    <li>• Red error means the guest already checked in or QR is invalid</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    const qrInput = document.getElementById('qrInput');
    const checkInBtn = document.getElementById('checkInBtn');
    const souvenirBtn = document.getElementById('souvenirBtn');
    const resultDiv = document.getElementById('result');

    async function scanQR(action) {
        const qrCode = qrInput.value.trim();
        if (!qrCode) {
            showResult('Please scan or enter QR code', 'error');
            return;
        }

        const url = action === 'checkin' ? '/scanner/checkin' : '/scanner/souvenir';
        
        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ qr_code: qrCode })
            });

            const data = await response.json();
            
            if (response.ok) {
                showResult('✅ ' + data.message, 'success');
                qrInput.value = '';
                playSound('success');
            } else {
                showResult('❌ ' + (data.error || 'Invalid QR Code'), 'error');
                playSound('error');
            }
        } catch (error) {
            showResult('❌ Connection error', 'error');
        }
    }

    function showResult(message, type) {
        resultDiv.className = `p-6 rounded-xl text-center font-semibold text-lg ${type === 'success' ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 border-2 border-green-300 dark:border-green-700' : 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 border-2 border-red-300 dark:border-red-700'}`;
        resultDiv.innerHTML = message;
        resultDiv.classList.remove('hidden');
        
        setTimeout(() => {
            resultDiv.classList.add('hidden');
        }, 3000);
    }

    function playSound(type) {
        const audio = new Audio();
        audio.src = type === 'success' 
            ? 'https://www.soundjay.com/misc/sounds/bell-ringing-05.mp3'
            : 'https://www.soundjay.com/misc/sounds/error-01.mp3';
        audio.play().catch(e => console.log('Audio not supported'));
    }

    checkInBtn.onclick = () => scanQR('checkin');
    souvenirBtn.onclick = () => scanQR('souvenir');
    qrInput.onkeypress = (e) => {
        if (e.key === 'Enter') scanQR('checkin');
    };
</script>
@endsection