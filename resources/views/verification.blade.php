<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/ico" href="/img/yuhlezlogo.png">
    <title>Verifikasi Identitas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Mencegah mirroring pada kamera belakang */
        video {
            transform: scaleX(1);
        }

        /* Scan Overlay Animation (Opsional: Efek scanning) */
        .scan-line {
            width: 100%;
            height: 2px;
            background: #3b82f6;
            position: absolute;
            top: 0;
            left: 0;
            animation: scan 2s infinite linear;
            box-shadow: 0 0 4px #3b82f6;
        }

        @keyframes scan {
            0% {
                top: 10%;
                opacity: 0;
            }

            10% {
                opacity: 1;
            }

            90% {
                opacity: 1;
            }

            100% {
                top: 90%;
                opacity: 0;
            }
        }
    </style>
</head>

<body class="bg-gray-50 min-h-screen flex flex-col items-center justify-center p-4 md:p-6 font-sans">
    @if (session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
        {{ session('error') }}
    </div>
    @endif

    <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl overflow-hidden flex flex-col">
        <div class="px-6 pt-6 pb-2 text-center">
            <h1 class="text-2xl font-bold text-gray-800">Verifikasi Kartu Identitas</h1>
            <p class="text-gray-500 text-sm mt-1">Posisikan kartu Anda di dalam kotak frame.</p>
        </div>

        <div class="relative w-full bg-black aspect-[4/3] md:aspect-video overflow-hidden group">

            <video id="video" class="w-full h-full object-cover absolute inset-0 z-10" autoplay playsinline muted></video>

            <canvas id="canvas" class="hidden w-full h-full object-cover absolute inset-0 z-20"></canvas>

            <div id="loading-overlay" class="hidden absolute inset-0 z-30 flex flex-col items-center justify-center bg-black/80 text-white">
                <svg class="animate-spin h-10 w-10 text-blue-500 mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span class="text-sm font-medium tracking-wide">Menyiapkan Kamera...</span>
            </div>

            <div id="guide-overlay" class="hidden absolute inset-0 z-20 flex items-center justify-center pointer-events-none">
                <div class="relative w-[85%] max-w-[320px] aspect-[1.58/1] border-2 border-white/80 rounded-lg shadow-[0_0_0_9999px_rgba(0,0,0,0.5)]">
                    <div class="absolute top-0 left-0 w-4 h-4 border-t-4 border-l-4 border-blue-500 -mt-1 -ml-1"></div>
                    <div class="absolute top-0 right-0 w-4 h-4 border-t-4 border-r-4 border-blue-500 -mt-1 -mr-1"></div>
                    <div class="absolute bottom-0 left-0 w-4 h-4 border-b-4 border-l-4 border-blue-500 -mb-1 -ml-1"></div>
                    <div class="absolute bottom-0 right-0 w-4 h-4 border-b-4 border-r-4 border-blue-500 -mb-1 -mr-1"></div>

                    <div class="scan-line"></div>
                </div>
            </div>

            <div id="camera-placeholder" class="absolute inset-0 flex items-center justify-center bg-gray-100 z-0">
                <div class="text-center text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span class="text-sm">Kamera belum aktif</span>
                </div>
            </div>
        </div>

        <div class="p-6 bg-white">

            <button id="start-btn" type="button" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl shadow-md hover:shadow-lg transition-all transform active:scale-95 flex items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M4 5a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V7a2 2 0 00-2-2h-1.586a1 1 0 01-.707-.293l-1.121-1.121A2 2 0 0011.172 3H8.828a2 2 0 00-1.414.586L6.293 4.707A1 1 0 015.586 5H4zm6 9a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd" />
                </svg>
                Aktifkan Kamera
            </button>

            <button id="snap-btn" type="button" class="hidden w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl shadow-lg shadow-blue-500/30 transition-all transform active:scale-95 flex items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                Ambil Foto
            </button>

            <div id="action-buttons" class="hidden flex flex-col gap-3">
                <form action="{{ route('verify.submit') }}" method="POST" id="verification-form">
                    @csrf
                    <input type="hidden" name="image" id="image-input">

                    <button type="submit" id="submit-btn" class="w-full py-3 bg-green-600 hover:bg-green-700 text-white font-bold rounded-xl shadow-md transition-all flex items-center justify-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                        Kirim Verifikasi
                    </button>
                </form>

                <button id="retake-btn" type="button" class="w-full py-2.5 bg-white border border-gray-300 text-gray-700 font-medium rounded-xl hover:bg-gray-50 transition-colors flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Foto Ulang
                </button>
            </div>
        </div>
    </div>

    <script>
        // DOM Elements
        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        const context = canvas.getContext('2d');
        const imageInput = document.getElementById('image-input');

        // Buttons & UI
        const startBtn = document.getElementById('start-btn');
        const snapBtn = document.getElementById('snap-btn');
        const retakeBtn = document.getElementById('retake-btn');
        const actionButtons = document.getElementById('action-buttons');
        const loadingOverlay = document.getElementById('loading-overlay');
        const guideOverlay = document.getElementById('guide-overlay');
        const placeholder = document.getElementById('camera-placeholder');

        // Form Elements (BARU)
        const verificationForm = document.getElementById('verification-form');
        const submitBtn = document.getElementById('submit-btn');

        let stream = null;

        // 1. Start Camera
        startBtn.addEventListener('click', async () => {
            loadingOverlay.classList.remove('hidden');

            try {
                const constraints = {
                    audio: false,
                    video: {
                        facingMode: {
                            ideal: "environment"
                        }
                    }
                };

                stream = await navigator.mediaDevices.getUserMedia(constraints);
                video.srcObject = stream;

                video.onloadedmetadata = () => {
                    loadingOverlay.classList.add('hidden');
                    placeholder.classList.add('hidden');
                    startBtn.classList.add('hidden');

                    guideOverlay.classList.remove('hidden');
                    snapBtn.classList.remove('hidden');
                };

            } catch (err) {
                loadingOverlay.classList.add('hidden');
                alert("Gagal mengakses kamera: " + err.message);
                console.error(err);
            }
        });

        // 2. Take Photo
        snapBtn.addEventListener('click', () => {
            if (!stream) return;

            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            context.drawImage(video, 0, 0, canvas.width, canvas.height);

            const dataURL = canvas.toDataURL('image/jpeg', 0.85);
            imageInput.value = dataURL;

            video.classList.add('hidden');
            guideOverlay.classList.add('hidden');
            canvas.classList.remove('hidden');

            snapBtn.classList.add('hidden');
            actionButtons.classList.remove('hidden');
        });

        // 3. Retake Photo
        retakeBtn.addEventListener('click', () => {
            imageInput.value = '';
            canvas.classList.add('hidden');
            video.classList.remove('hidden');
            guideOverlay.classList.remove('hidden');

            actionButtons.classList.add('hidden');
            snapBtn.classList.remove('hidden');
        });

        // 4. Handle Submit Loading (BARU DITAMBAHKAN)
        verificationForm.addEventListener('submit', function() {
            // Disable tombol submit
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-75', 'cursor-not-allowed');

            // Tampilkan spinner loading
            submitBtn.innerHTML = `
                <svg class="animate-spin -ml-1 mr-2 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Mengirim...
            `;

            // Disable tombol retake juga
            retakeBtn.disabled = true;
            retakeBtn.classList.add('opacity-50', 'cursor-not-allowed');
        });
    </script>
</body>

</html>