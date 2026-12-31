<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white rounded-2xl border border-slate-200 p-7 shadow-sm">
        <h1 class="text-xl font-extrabold text-slate-900">Verifikasi Dua Faktor (2FA)</h1>
        <p class="text-sm text-slate-600 mt-1">
            {{ $useRecovery ? 'Masukkan salah satu kode pemulihan Anda.' : 'Masukkan 6 digit kode dari aplikasi Authenticator (Google/Microsoft/Authy).' }}
        </p>

        <form wire:submit="verify" class="mt-5 space-y-4">
            <input type="text" wire:model="code" placeholder="{{ $useRecovery ? 'XXXXX-XXXXX' : '000000' }}"
                   class="w-full text-center font-mono text-lg rounded-xl border border-slate-300 px-4 py-3">
            @error('code') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror

            <button type="submit" class="w-full py-3 rounded-xl bg-teal-700 hover:bg-teal-800 text-white font-bold text-sm">Verifikasi</button>
        </form>

        <button type="button" wire:click="$toggle('useRecovery')" class="mt-4 w-full text-center text-xs font-semibold text-teal-700 hover:underline">
            {{ $useRecovery ? 'Gunakan kode Authenticator' : 'Gunakan kode pemulihan darurat' }}
        </button>
    </div>
</div>
