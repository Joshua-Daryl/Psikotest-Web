<div class="max-w-3xl space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Verifikasi Identitas Sebelum Tes</h1>
        <p class="text-sm text-slate-600 mt-1">Unggah foto KTP dan ambil swafoto langsung untuk memastikan kesesuaian identitas peserta (FR-20, FR-21).</p>
    </div>

    <form wire:submit="verifyAndStart" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-6">
        <div class="grid sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-bold text-slate-800 mb-2">1. Foto KTP</label>
                @if ($participant->ktp_photo_path)
                    <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 font-semibold mb-2">✓ Foto KTP sudah tersimpan (private S3).</div>
                @endif
                <input type="file" wire:model="ktpPhoto" accept="image/*" class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-teal-50 file:text-teal-700 file:font-semibold">
                @error('ktpPhoto') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-800 mb-2">2. Swafoto / Kamera Wajah</label>
                @if ($participant->selfie_photo_path)
                    <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 font-semibold mb-2">✓ Swafoto sudah tersimpan.</div>
                @endif
                <input type="file" wire:model="selfiePhoto" accept="image/*" capture="user" class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-teal-50 file:text-teal-700 file:font-semibold">
                @error('selfiePhoto') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror

                <div class="mt-3">
                    <video id="identity-video" autoplay playsinline muted class="w-full h-36 rounded-xl bg-slate-900 object-cover hidden"></video>
                    <button type="button" id="btn-capture-cam" class="mt-2 px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-semibold hover:bg-slate-50">
                        Ambil dari Webcam Browser
                    </button>
                </div>
            </div>
        </div>

        <label class="flex items-start gap-3 p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900 cursor-pointer">
            <input type="checkbox" wire:model="cameraReadyConsent" class="mt-0.5 rounded border-amber-400 text-teal-700">
            <span>Saya memahami bahwa selama tes berlangsung sistem akan mengambil snapshot webcam berkala, mencatat perpindahan tab/aplikasi, dan memblokir copy-paste. Setelah tes dimulai, perubahan data profil hanya dapat dilakukan melalui admin.</span>
        </label>
        @error('cameraReadyConsent') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror

        <button type="submit" class="w-full py-3 rounded-xl bg-teal-700 hover:bg-teal-800 text-white font-bold text-sm transition">
            Verifikasi Identitas & Mulai Ujian →
        </button>
    </form>

    <script>
        document.getElementById('btn-capture-cam')?.addEventListener('click', async () => {
            const video = document.getElementById('identity-video');
            if (!video.srcObject) {
                try {
                    const stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
                    video.srcObject = stream;
                    video.classList.remove('hidden');
                    document.getElementById('btn-capture-cam').textContent = 'Klik Lagi untuk Simpan Foto';
                } catch (e) {
                    alert('Tidak dapat mengakses kamera. Silakan unggah file swafoto.');
                }
                return;
            }
            const canvas = document.createElement('canvas');
            canvas.width = 480;
            canvas.height = 360;
            canvas.getContext('2d').drawImage(video, 0, 0, 480, 360);
            const dataUri = canvas.toDataURL('image/jpeg', 0.8);
            @this.set('capturedSelfieDataUri', dataUri);
            document.getElementById('btn-capture-cam').textContent = '✓ Swafoto Webcam Tertangkap';
        });
    </script>
</div>
