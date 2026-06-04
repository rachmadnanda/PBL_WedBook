<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Scanner - {{ $event->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Liberation+Serif&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Manrope', sans-serif; background-color: #ffffff; }
        .serif-font { font-family: 'Liberation Serif', serif; }
    </style>
</head>
<body class="flex h-screen overflow-hidden text-stone-900">

    <aside class="w-64 bg-[#f8f6f4] h-full flex flex-col shadow-[4px_0_24px_rgba(0,0,0,0.02)] z-20 flex-shrink-0">
        <div class="p-8 pb-4">
            <h1 class="serif-font text-2xl text-[#8b7355] mb-1">Evently</h1>
            <p class="text-[10px] text-stone-500 font-bold uppercase tracking-widest">Evently</p>
        </div>

        <nav class="flex-1 px-4 pt-6 space-y-1">
            <a href="{{ route('scanner.index') }}" class="flex items-center gap-3 px-4 py-3 bg-white rounded-xl shadow-sm text-[#7a5d47] font-bold">
                <i class="fas fa-qrcode w-5 h-5"></i>
                Scanner
            </a>
            <a href="{{ route('guests.index') }}" class="flex items-center gap-3 px-4 py-3 text-stone-600 hover:bg-stone-200/50 rounded-xl transition-colors">
                <i class="fas fa-users w-5 h-5"></i>
                Bantuan
            </a>
        </nav>

        <div class="p-4 border-t border-stone-200">
            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 bg-[#7a5d47] text-white rounded-xl hover:bg-[#6a4f3d] transition-colors font-bold">
                    <i class="fas fa-sign-out-alt w-5 h-5"></i>
                    Log out
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-full overflow-hidden bg-white">
        <header class="h-20 px-10 flex items-center justify-between flex-shrink-0 border-b border-stone-200/60">
            <div>
                <h2 class="text-2xl text-stone-900 font-bold">QR Scanner</h2>
                <p class="text-xs text-stone-500 mt-1">Check-in tamu secara langsung</p>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-10 pt-6">
<div class="max-w-6xl mx-auto">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-bold text-gray-900">Scanner Mode</h1>
                    <p class="text-gray-600 mt-2">Event: <span class="font-semibold text-amber-600">{{ $event->title }}</span></p>
                </div>
                <div class="bg-gradient-to-br from-amber-100 to-orange-100 rounded-2xl p-6">
                    <i class="fas fa-qrcode text-4xl text-amber-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Guests</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $totalGuests }}</p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Checked In</p>
                    <p class="text-3xl font-bold text-green-600 mt-1">{{ $checkedIn }}</p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Souvenir Given</p>
                    <p class="text-3xl font-bold text-purple-600 mt-1">{{ $souvenirGiven }}</p>
                </div>
                <div class="bg-purple-100 rounded-full p-3">
                    <i class="fas fa-gift text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Pending</p>
                    <p class="text-3xl font-bold text-orange-600 mt-1">{{ $pending }}</p>
                </div>
                <div class="bg-orange-100 rounded-full p-3">
                    <i class="fas fa-hourglass-end text-orange-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Scanner Section -->
    <div class="grid grid-cols-3 gap-8 mb-8">
        <!-- Scanner Input -->
        <div class="col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
                <div class="mb-6">
                    <label class="block text-gray-900 font-semibold mb-4 text-lg">QR Code Input</label>
                    <input 
                        type="text" 
                        id="qrInput" 
                        class="w-full border-2 border-gray-300 bg-white rounded-xl px-5 py-4 text-lg text-gray-900 focus:outline-none focus:border-amber-600 focus:ring-2 focus:ring-amber-400/30 transition" 
                        placeholder="Scan or enter QR code..." 
                        autofocus>
                </div>

                <div id="result" class="hidden p-6 rounded-xl text-center font-semibold text-lg mb-6 border-2"></div>

                <div class="grid grid-cols-3 gap-3">
                    <button id="checkInBtn" class="bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white py-4 rounded-xl font-bold text-lg flex items-center justify-center gap-2 transition-all hover:shadow-lg">
                        <i class="fas fa-check-circle text-xl"></i> Check In
                    </button>
                    <button id="clearBtn" class="bg-gradient-to-r from-gray-400 to-gray-500 hover:from-gray-500 hover:to-gray-600 text-white py-4 rounded-xl font-bold text-lg flex items-center justify-center gap-2 transition-all hover:shadow-lg">
                        <i class="fas fa-times text-xl"></i> Clear
                    </button>
                    <button id="focusBtn" class="bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-700 hover:to-cyan-700 text-white py-4 rounded-xl font-bold text-lg flex items-center justify-center gap-2 transition-all hover:shadow-lg">
                        <i class="fas fa-keyboard text-xl"></i> Focus
                    </button>
                </div>

                <div class="mt-6 bg-gray-50 border border-gray-200 rounded-xl p-4">
                    <div class="flex flex-wrap items-center gap-3 mb-4">
                        <button id="startCameraBtn" type="button" class="bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white px-4 py-2 rounded-lg font-semibold text-sm flex items-center gap-2 transition-all">
                            <i class="fas fa-camera"></i> Start Camera
                        </button>
                        <button id="stopCameraBtn" type="button" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg font-semibold text-sm flex items-center gap-2 transition-all" disabled>
                            <i class="fas fa-stop-circle"></i> Stop Camera
                        </button>
                        <span id="cameraStatus" class="text-sm text-gray-600">Camera belum aktif</span>
                    </div>
                    <div class="mb-4">
                        <label for="cameraSelect" class="block text-sm font-semibold text-gray-700 mb-2">Pilih Kamera</label>
                        <select id="cameraSelect" class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white text-gray-900 focus:outline-none focus:border-amber-600">
                            <option value="">Memuat daftar kamera...</option>
                        </select>
                        <p class="text-xs text-gray-500 mt-2">Pilih opsi kamera yang tersedia.</p>
                    </div>
                    <div id="camera-reader" class="hidden w-full max-w-md mx-auto rounded-lg overflow-hidden border border-gray-300"></div>
                </div>

                <!-- Info Box -->
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <div class="bg-amber-50 border-l-4 border-amber-600 p-4 rounded">
                        <p class="text-amber-900 text-sm">
                            <i class="fas fa-info-circle mr-2 text-amber-600"></i>
                            <strong>Tip:</strong> QR scanner akan secara otomatis memproses ketika QR code terdeteksi. 
                            Pastikan kamera atau pembaca QR sudah siap. Hasil akan ditampilkan di atas.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats & Instructions -->
        <div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Panduan Cepat</h3>
                <div class="space-y-4 text-sm">
                    <div class="bg-green-50 border border-green-200 rounded-lg p-3">
                        <p class="font-semibold text-green-900 text-base">✓ Check In</p>
                        <p class="text-green-800 text-xs mt-1">Scan QR code tamu untuk check-in dan memberi souvenir sekaligus</p>
                    </div>
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                        <p class="font-semibold text-blue-900 text-base">🎯 Enter Manually</p>
                        <p class="text-blue-800 text-xs mt-1">Ketik QR code secara manual jika pembaca QR tidak tersedia</p>
                    </div>
                    <div class="bg-purple-50 border border-purple-200 rounded-lg p-3">
                        <p class="font-semibold text-purple-900 text-base">🔒 Anti-Fraud</p>
                        <p class="text-purple-800 text-xs mt-1">Sistem mencegah double check-in otomatis</p>
                    </div>
                </div>

                <div class="mt-6 pt-6 border-t border-gray-200">
                    <h4 class="text-sm font-bold text-gray-900 mb-3">Event Details</h4>
                    <div class="space-y-2 text-sm text-gray-600">
                        <p><span class="text-gray-900 font-semibold">Tanggal:</span> {{ $event->event_date->format('d M Y') }}</p>
                        <p><span class="text-gray-900 font-semibold">Waktu:</span> {{ $event->event_time->format('H:i') }}</p>
                        <p><span class="text-gray-900 font-semibold">Lokasi:</span> {{ $event->venue_name }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Scans -->
    @if($recentScans->count() > 0)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Scan Terbaru</h2>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50">
                        <th class="text-left px-4 py-3 font-semibold text-gray-900">Waktu</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-900">Nama Tamu</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-900">Kategori</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-900">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentScans as $scan)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                        <td class="px-4 py-3 text-sm text-gray-600">
                            <span class="tooltipped" title="{{ $scan->scanned_at->format('d M Y H:i:s') }}">
                                {{ $scan->scanned_at->diffForHumans() }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $scan->guest->name }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold
                                @if($scan->guest->category === 'Family')
                                    bg-blue-100 text-blue-800
                                @elseif($scan->guest->category === 'Friends')
                                    bg-green-100 text-green-800
                                @elseif($scan->guest->category === 'Colleagues')
                                    bg-purple-100 text-purple-800
                                @else
                                    bg-gray-100 text-gray-800
                                  @endif
                            ">
                                {{ $scan->guest->category }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold text-white bg-green-600">
                                ✓ Check In
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>

<script src="https://unpkg.com/html5-qrcode" defer></script>
<script>
    const qrInput = document.getElementById('qrInput');
    const checkInBtn = document.getElementById('checkInBtn');
    const clearBtn = document.getElementById('clearBtn');
    const focusBtn = document.getElementById('focusBtn');
    const resultDiv = document.getElementById('result');
    const startCameraBtn = document.getElementById('startCameraBtn');
    const stopCameraBtn = document.getElementById('stopCameraBtn');
    const cameraSelect = document.getElementById('cameraSelect');
    const cameraReader = document.getElementById('camera-reader');
    const cameraStatus = document.getElementById('cameraStatus');

    let html5QrCode = null;
    let cameraActive = false;
    let isProcessingScan = false;
    let availableCameras = [];

    function normalizeCameraLabel(label) {
        return (label || '').toLowerCase();
    }

    function chooseDefaultCamera(cameras) {
        const savedCameraId = localStorage.getItem('scanner-camera-id');
        if (savedCameraId) {
            const savedCamera = cameras.find((camera) => camera.id === savedCameraId);
            if (savedCamera) {
                return savedCamera;
            }
        }

        const preferredLabels = [/usb/i, /integrated/i, /webcam/i, /camera/i, /hd/i];
        const blockedLabels = [/droidcam/i, /obs/i, /virtual/i, /snap/i, /nvidia/i, /logitech capture/i];

        const filtered = cameras.filter((camera) => {
            const label = normalizeCameraLabel(camera.label);
            return !blockedLabels.some((pattern) => pattern.test(label));
        });

        for (const pattern of preferredLabels) {
            const match = filtered.find((camera) => pattern.test(normalizeCameraLabel(camera.label)));
            if (match) {
                return match;
            }
        }

        return filtered[0] || cameras[0];
    }

    function renderCameraOptions(cameras) {
        cameraSelect.innerHTML = '';

        cameras.forEach((camera) => {
            const option = document.createElement('option');
            option.value = camera.id;
            option.textContent = camera.label || `Camera ${camera.id}`;
            cameraSelect.appendChild(option);
        });

        const defaultCamera = chooseDefaultCamera(cameras);
        if (defaultCamera) {
            cameraSelect.value = defaultCamera.id;
        }
    }

    async function scanQR() {
        const qrCode = qrInput.value.trim();
        if (!qrCode) {
            showResult('Silakan scan atau masukkan QR code', 'error');
            return;
        }

        try {
            const response = await fetch('/scanner/checkin', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ qr_code: qrCode })
            });

            const data = await response.json();
            
            if (response.ok) {
                showResult(`✓ ${data.message}`, 'success');
                qrInput.value = '';
                playSound('success');
            } else {
                showResult(`✗ ${data.error || 'Invalid QR Code'}`, 'error');
                playSound('error');
            }
        } catch (error) {
            showResult('✗ Connection error', 'error');
        }
    }

    function showResult(message, type) {
        resultDiv.className = `p-6 rounded-xl text-center font-semibold text-lg border-2 ${
            type === 'success' 
                ? 'bg-green-50 text-green-700 border-green-300' 
                : 'bg-red-50 text-red-700 border-red-300'
        }`;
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

    function setCameraStatus(message, isError = false) {
        cameraStatus.textContent = message;
        cameraStatus.className = isError ? 'text-sm text-red-600' : 'text-sm text-gray-600';
    }

    async function startCameraScanner() {
        if (cameraActive) {
            return;
        }

        if (!window.Html5Qrcode) {
            setCameraStatus('Library kamera gagal dimuat. Refresh halaman.', true);
            return;
        }

        try {
            const cameras = await Html5Qrcode.getCameras();
            availableCameras = cameras || [];

            if (availableCameras.length > 0) {
                renderCameraOptions(availableCameras);
            }

            if (!availableCameras || availableCameras.length === 0) {
                setCameraStatus('Kamera tidak ditemukan di perangkat ini.', true);
                return;
            }

            const selectedCameraId = cameraSelect.value || chooseDefaultCamera(availableCameras)?.id;
            const selectedCamera = availableCameras.find((camera) => camera.id === selectedCameraId) || chooseDefaultCamera(availableCameras);

            if (!selectedCamera) {
                setCameraStatus('Tidak ada kamera yang bisa dipilih.', true);
                return;
            }

            cameraReader.classList.remove('hidden');
            html5QrCode = new Html5Qrcode('camera-reader');

            await html5QrCode.start(
                { deviceId: { exact: selectedCamera.id } },
                { fps: 10, qrbox: { width: 240, height: 240 } },
                async (decodedText) => {
                    if (isProcessingScan) {
                        return;
                    }

                    isProcessingScan = true;
                    qrInput.value = decodedText;
                    await scanQR();
                    setTimeout(() => {
                        isProcessingScan = false;
                    }, 1200);
                },
                () => {
                    // Ignore decode errors to keep scanner running continuously.
                }
            );

            cameraActive = true;
            localStorage.setItem('scanner-camera-id', selectedCamera.id);
            startCameraBtn.disabled = true;
            stopCameraBtn.disabled = false;
            startCameraBtn.classList.add('opacity-60', 'cursor-not-allowed');
            stopCameraBtn.classList.remove('opacity-60', 'cursor-not-allowed');
            setCameraStatus(`Camera aktif: ${selectedCamera.label || 'kamera terpilih'}. Arahkan ke QR code untuk scan otomatis.`);
        } catch (error) {
            cameraReader.classList.add('hidden');
            setCameraStatus('Gagal mengakses kamera. Izinkan permission kamera di browser.', true);
            console.error(error);
        }
    }

    async function stopCameraScanner() {
        if (!html5QrCode || !cameraActive) {
            return;
        }

        try {
            await html5QrCode.stop();
            await html5QrCode.clear();
        } catch (error) {
            console.error(error);
        }

        html5QrCode = null;
        cameraActive = false;
        cameraReader.classList.add('hidden');
        startCameraBtn.disabled = false;
        stopCameraBtn.disabled = true;
        startCameraBtn.classList.remove('opacity-60', 'cursor-not-allowed');
        stopCameraBtn.classList.add('opacity-60', 'cursor-not-allowed');
        setCameraStatus('Camera berhenti.');
    }

    checkInBtn.onclick = () => scanQR();
    clearBtn.onclick = () => {
        qrInput.value = '';
        resultDiv.classList.add('hidden');
        qrInput.focus();
    };
    focusBtn.onclick = () => qrInput.focus();
    
    qrInput.onkeypress = (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            scanQR();
        }
    };

    startCameraBtn.onclick = () => startCameraScanner();
    stopCameraBtn.onclick = () => stopCameraScanner();
    cameraSelect.onchange = () => {
        if (cameraSelect.value) {
            localStorage.setItem('scanner-camera-id', cameraSelect.value);
        }
    };

    // Auto focus on load
    window.addEventListener('DOMContentLoaded', () => {
        qrInput.focus();
        stopCameraBtn.classList.add('opacity-60', 'cursor-not-allowed');

        if (window.Html5Qrcode) {
            Html5Qrcode.getCameras()
                .then((cameras) => {
                    availableCameras = cameras || [];
                    if (availableCameras.length > 0) {
                        renderCameraOptions(availableCameras);
                    } else {
                        cameraSelect.innerHTML = '<option value="">Kamera tidak ditemukan</option>';
                    }
                })
                .catch(() => {
                    cameraSelect.innerHTML = '<option value="">Gagal memuat kamera</option>';
                });
        }
    });

    window.addEventListener('beforeunload', () => {
        if (cameraActive) {
            stopCameraScanner();
        }
    });
</script>

<style>
    .tooltipped {
        cursor: help;
        border-bottom: 1px dotted #d1d5db;
    }
    h1, h2, h3, h4, h5, h6 { font-family: 'Manrope', sans-serif; }
</style>
        </div>
    </main>
</body>
</html>