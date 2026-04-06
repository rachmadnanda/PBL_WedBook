@extends('layouts.app')

@section('title', 'Scanner')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="text-center mb-8">
        <div class="w-20 h-20 bg-gradient-to-br from-[#d4b88c] to-[#c4a26a] rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
            <i class="fas fa-qrcode text-white text-3xl"></i>
        </div>
        <h1 class="text-3xl font-serif font-bold text-[#3c2a1f]">QR Scanner</h1>
        <p class="text-[#8b7355] mt-2">Scan QR Code to check-in or take souvenir</p>
    </div>

    <div class="bg-white rounded-2xl shadow-xl p-6">
        <div class="mb-6">
            <label class="block text-[#5c3e2a] font-medium mb-2">QR Code</label>
            <input type="text" id="qrInput" class="w-full border border-[#e8e0d5] rounded-xl px-4 py-3 text-lg focus:outline-none focus:border-[#d4b88c] focus:ring-1 focus:ring-[#d4b88c]" placeholder="Scan or enter QR code" autofocus>
        </div>

        <div class="flex gap-4 mb-6">
            <button id="checkInBtn" class="flex-1 bg-gradient-to-r from-[#d4b88c] to-[#c4a26a] text-white py-3 rounded-xl font-semibold hover:shadow-lg transition-all">
                <i class="fas fa-check-circle mr-2"></i> Check In
            </button>
            <button id="souvenirBtn" class="flex-1 bg-gradient-to-r from-[#d4b88c] to-[#c4a26a] text-white py-3 rounded-xl font-semibold hover:shadow-lg transition-all">
                <i class="fas fa-gift mr-2"></i> Souvenir
            </button>
        </div>

        <div id="result" class="hidden p-4 rounded-xl text-center"></div>

        <div class="mt-6 pt-4 border-t border-[#e8e0d5] text-center text-sm text-[#8b7355]">
            <i class="fas fa-shield-alt mr-1"></i> Anti Double Check-in & Double Souvenir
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
        resultDiv.className = `p-4 rounded-xl text-center ${type === 'success' ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-red-50 text-red-700 border border-red-200'}`;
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