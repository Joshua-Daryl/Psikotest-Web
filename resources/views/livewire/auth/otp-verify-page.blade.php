<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white rounded-2xl border border-slate-200 p-7 shadow-sm text-center">
        <h1 class="text-2xl font-extrabold text-slate-900">Verifikasi OTP</h1>
        <p class="text-sm text-slate-600 mt-2">Masukkan 6 digit kode verifikasi yang dikirim ke WhatsApp atau email Anda.</p>

        @if (session('debug_otp_code'))
            <div class="mt-4 p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800">
                Mode Dev/Testing — Kode OTP: <strong class="font-mono text-sm">{{ session('debug_otp_code') }}</strong>
            </div>
        @endif

        @if ($statusMessage)
            <div class="mt-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800">{{ $statusMessage }}</div>
        @endif

        <form wire:submit="verify" class="mt-6 space-y-4">
            <input type="text" wire:model="code" maxlength="6" placeholder="000000"
                   class="w-full text-center tracking-[0.5em] font-mono text-2xl rounded-xl border border-slate-300 px-4 py-3">
            @error('code') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror

            <button type="submit" class="w-full py-3 rounded-xl bg-teal-700 hover:bg-teal-800 text-white font-bold text-sm">
                Verifikasi Akun
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-center gap-3 text-xs">
            <select wire:model="channel" class="rounded-lg border border-slate-300 px-2 py-1.5">
                <option value="whatsapp">WhatsApp</option>
                <option value="email">Email</option>
            </select>
            <button type="button" wire:click="resend" class="font-bold text-teal-700 hover:underline">Kirim Ulang OTP</button>
        </div>
    </div>
</div>
