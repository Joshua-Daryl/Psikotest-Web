<div class="max-w-2xl">
    <h1 class="text-2xl font-extrabold text-slate-900">Pengaturan Keamanan 2FA (TOTP)</h1>
    <p class="text-sm text-slate-600 mt-1">Direkomendasikan dan wajib bagi akun Admin, Psikolog, dan Staf Keuangan (NFR-09).</p>

    @if ($message)
        <div class="mt-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-800">{{ $message }}</div>
    @endif

    <div class="mt-6 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-5">
        @if (auth()->user()->hasTwoFactorEnabled())
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-900 font-semibold">
                ✓ 2FA saat ini AKTIF pada akun Anda.
            </div>
            @if (! empty($recoveryCodes))
                <div>
                    <h2 class="text-sm font-bold text-slate-800 mb-2">Kode Pemulihan (simpan di tempat aman):</h2>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 font-mono text-xs bg-slate-50 p-3 rounded-xl border border-slate-200">
                        @foreach ($recoveryCodes as $code)
                            <div class="text-center py-1">{{ $code }}</div>
                        @endforeach
                    </div>
                </div>
            @endif
            <button wire:click="disable" class="px-4 py-2.5 rounded-xl bg-rose-600 text-white text-sm font-semibold hover:bg-rose-700">Nonaktifkan 2FA</button>
        @else
            <div class="space-y-3 text-sm text-slate-700">
                <p>1. Buka Google Authenticator / Authy / Microsoft Authenticator.</p>
                <p>2. Tambahkan akun manual menggunakan kunci rahasia (Secret Key) berikut:</p>
                <div class="p-3 rounded-xl bg-slate-100 font-mono text-sm font-bold break-all select-all">{{ $secret }}</div>
                <p class="text-xs text-slate-500 break-all">URI: {{ $otpAuthUri }}</p>
            </div>
            <form wire:submit="enable" class="space-y-3">
                <label class="block text-sm font-semibold text-slate-700">3. Masukkan 6 digit kode konfirmasi</label>
                <input type="text" wire:model="confirmCode" maxlength="6" placeholder="000000" class="w-48 rounded-xl border border-slate-300 px-4 py-2.5 font-mono text-lg text-center">
                @error('confirmCode') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                <div>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-teal-700 text-white text-sm font-bold hover:bg-teal-800">Aktifkan 2FA</button>
                </div>
            </form>
        @endif
    </div>
</div>
