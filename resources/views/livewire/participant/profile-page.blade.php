<div class="space-y-6 max-w-4xl">
    <h1 class="text-2xl font-extrabold text-slate-900">Profil Peserta & Privasi Data (UU PDP)</h1>

    @if ($message)
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 font-medium">{{ $message }}</div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-slate-900">Data Identitas Peserta</h2>
            @if ($participant->profile_locked)
                <span class="text-xs font-bold px-3 py-1 rounded-full bg-amber-50 text-amber-700">Terkunci (Tes Sudah Dimulai)</span>
            @endif
        </div>
        <form wire:submit="updateProfile" class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">NIK (Terenkripsi AES-256)</label>
                <input type="text" value="{{ $participant->masked_nik }}" disabled class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm font-mono">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Sesuai KTP</label>
                <input type="text" wire:model="full_name_ktp" @disabled($participant->profile_locked) class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm disabled:bg-slate-50">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Lahir</label>
                <input type="date" wire:model="date_of_birth" @disabled($participant->profile_locked) class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm disabled:bg-slate-50">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Nomor Paspor</label>
                <input type="text" wire:model="passport" @disabled($participant->profile_locked) class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm disabled:bg-slate-50">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Negara Tujuan</label>
                <select wire:model="destination_country" @disabled($participant->profile_locked) class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white disabled:bg-slate-50">
                    @foreach ($countries as $c)
                        <option value="{{ $c }}">{{ $c }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Program / Posisi</label>
                <input type="text" wire:model="program_type" @disabled($participant->profile_locked) class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm disabled:bg-slate-50">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Kota Domisili</label>
                <input type="text" wire:model="domicile_city" @disabled($participant->profile_locked) class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm disabled:bg-slate-50">
            </div>
            @if (! $participant->profile_locked)
                <div class="sm:col-span-2">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-teal-700 hover:bg-teal-800 text-white text-sm font-bold">Simpan Perubahan</button>
                </div>
            @endif
        </form>
    </div>

    <!-- UU PDP Rights Form (NFR-15) -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
        <div>
            <h2 class="font-bold text-slate-900">Hak Subjek Data Pribadi ({{ config('psikonusa.privacy.law_reference') }})</h2>
            <p class="text-xs text-slate-600 mt-1">Ajukan permintaan akses salinan data, koreksi setelah tes, atau penghapusan data pribadi Anda.</p>
        </div>
        <form wire:submit="submitPrivacyRequest" class="space-y-3">
            <select wire:model="privacy_type" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white">
                <option value="access">Permintaan Akses / Salinan Data</option>
                <option value="correction">Permintaan Koreksi Data (Pasca Tes)</option>
                <option value="deletion">Permintaan Penghapusan Data</option>
            </select>
            <textarea wire:model="privacy_description" rows="3" placeholder="Jelaskan permintaan Anda..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm"></textarea>
            @error('privacy_description') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold">Kirim Permintaan UU PDP</button>
        </form>

        @if ($privacyRequests->isNotEmpty())
            <div class="pt-4 border-t border-slate-100 space-y-2 text-xs">
                @foreach ($privacyRequests as $req)
                    <div class="flex items-center justify-between bg-slate-50 p-3 rounded-xl">
                        <span><strong>{{ strtoupper($req->request_type) }}</strong> — {{ $req->description }}</span>
                        <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-semibold">{{ $req->status }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
