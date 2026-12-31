<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white rounded-2xl border border-slate-200 p-7 shadow-sm">
        <h1 class="text-2xl font-extrabold text-slate-900">Masuk ke PsikoNusa</h1>
        <p class="text-sm text-slate-600 mt-1">Untuk Peserta, Psikolog, Mitra P3MI, dan Admin.</p>

        <form wire:submit="login" class="mt-6 space-y-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                <input type="email" wire:model="email" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Kata Sandi</label>
                <input type="password" wire:model="password" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" wire:model="remember" class="rounded border-slate-300 text-teal-700">
                <span>Ingat saya</span>
            </label>
            <button type="submit" class="w-full py-3 rounded-xl bg-teal-700 hover:bg-teal-800 text-white font-bold text-sm transition">
                Masuk
            </button>
        </form>

        <p class="mt-5 text-center text-sm text-slate-600">
            Belum memiliki akun peserta? <a href="{{ route('register') }}" class="font-bold text-teal-700 hover:underline">Daftar Sekarang</a>
        </p>
    </div>
</div>
