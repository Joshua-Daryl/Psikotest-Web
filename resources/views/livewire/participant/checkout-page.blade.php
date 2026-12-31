<div class="max-w-4xl grid lg:grid-cols-12 gap-6">
    <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-5">
        <h1 class="text-xl font-extrabold text-slate-900">Pemesanan Paket Psikotes</h1>

        <form wire:submit="placeOrder" class="space-y-5">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Mata Uang Pembayaran</label>
                <select wire:model.live="currency" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                    @foreach ($currencies as $code => $meta)
                        <option value="{{ $code }}">{{ $meta['label'] }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Metode Pembayaran</label>
                <div class="grid sm:grid-cols-3 gap-2.5 text-xs font-semibold">
                    @foreach (['midtrans' => 'QRIS / VA / e-Wallet (Midtrans)', 'xendit' => 'VA / QRIS (Xendit)', 'paypal' => 'Kartu Kredit / PayPal (Overseas)'] as $val => $lbl)
                        @continue(! in_array($val, $gateways, true))
                        <label class="cursor-pointer rounded-xl border p-3 {{ $gateway === $val ? 'border-teal-600 bg-teal-50 text-teal-800' : 'border-slate-200 text-slate-700' }}">
                            <input type="radio" wire:model.live="gateway" value="{{ $val }}" class="sr-only">
                            {{ $lbl }}
                        </label>
                    @endforeach
                </div>
                @if (empty($gateways))
                    <p class="text-xs text-amber-700">Pembayaran online belum tersedia. Silakan hubungi admin.</p>
                @endif
                @error('gateway') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Jadwal Pelaksanaan Tes (FR-11)</label>
                <div class="space-y-2 text-sm">
                    <label class="flex items-center gap-2">
                        <input type="radio" wire:model.live="start_immediately" value="1" class="text-teal-700">
                        <span>Kerjakan segera setelah pembayaran terkonfirmasi</span>
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="radio" wire:model.live="start_immediately" value="0" class="text-teal-700">
                        <span>Jadwalkan pada waktu tertentu</span>
                    </label>
                </div>
                @if (! $start_immediately)
                    <input type="datetime-local" wire:model="scheduled_at" class="mt-3 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    @error('scheduled_at') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                @endif
            </div>

            <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-xs text-slate-600 space-y-1.5">
                <div class="font-bold text-slate-800">Syarat & Ketentuan (FR-12)</div>
                <p>• Peserta wajib menggunakan perangkat berkamera aktif dan koneksi internet stabil.</p>
                <p>• Dilarang berpindah tab, menyalin soal, atau menerima bantuan pihak lain selama sesi berlangsung.</p>
                <p>• Pembatalan/refund diproses sesuai kebijakan lembaga sebelum sesi ujian dimulai.</p>
                <label class="flex items-center gap-2 pt-2 font-semibold text-slate-800 cursor-pointer">
                    <input type="checkbox" wire:model="terms_accepted" class="rounded border-slate-300 text-teal-700">
                    <span>Saya menyetujui Syarat & Ketentuan di atas.</span>
                </label>
                @error('terms_accepted') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-teal-700 hover:bg-teal-800 text-white font-bold text-sm transition">
                Buat Pesanan & Lanjut ke Pembayaran
            </button>
        </form>
    </div>

    <!-- Summary -->
    <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm h-fit space-y-4">
        <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-teal-50 text-teal-700">{{ $package->target_category->label() }}</span>
        <h2 class="text-lg font-extrabold text-slate-900">{{ $package->localizedName() }}</h2>
        <p class="text-xs text-slate-600 leading-relaxed">{{ $package->localizedDescription() }}</p>
        <div class="border-t border-slate-100 pt-4 space-y-2 text-sm">
            <div class="flex justify-between"><span class="text-slate-500">Durasi</span><span class="font-semibold">{{ $package->duration_minutes }} menit</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Target SLA Dokumen</span><span class="font-semibold">≤ {{ $package->sla_hours }} jam</span></div>
            <div class="flex justify-between text-lg font-extrabold text-slate-900 pt-2 border-t border-slate-100">
                <span>Total</span>
                <span class="text-teal-700">{{ $price['formatted'] }}</span>
            </div>
        </div>
    </div>
</div>
