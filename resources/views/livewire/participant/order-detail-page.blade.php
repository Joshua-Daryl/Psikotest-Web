<div class="max-w-3xl space-y-6">
    @if ($message)
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 font-semibold">{{ $message }}</div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-5">
        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-4">
            <div>
                <div class="font-mono text-xs text-slate-500">Kode Pesanan</div>
                <h1 class="text-2xl font-extrabold text-slate-900 font-mono">{{ $order->order_code }}</h1>
            </div>
            <span class="text-sm font-bold px-3.5 py-1.5 rounded-full {{ $order->status->badgeClasses() }}">
                {{ $order->status->label() }}
            </span>
        </div>

        <dl class="grid sm:grid-cols-2 gap-4 text-sm">
            <div><dt class="text-xs text-slate-500">Paket</dt><dd class="font-bold">{{ $order->package->localizedName() }}</dd></div>
            <div><dt class="text-xs text-slate-500">Total Tagihan</dt><dd class="font-extrabold text-teal-700 text-lg">{{ $order->formatted_amount }}</dd></div>
            <div><dt class="text-xs text-slate-500">No. Invoice</dt><dd class="font-mono">{{ $order->invoice_number ?: 'Diterbitkan setelah lunas' }}</dd></div>
            <div><dt class="text-xs text-slate-500">Gateway</dt><dd class="uppercase font-semibold">{{ $order->payment_gateway ?: '-' }}</dd></div>
        </dl>

        <div class="flex flex-wrap gap-3 pt-2">
            @if ($order->status->value === 'pending')
                @if ($order->payment_url && $order->payment_url !== route('participant.orders.show', $order->order_code))
                    <a href="{{ $order->payment_url }}" target="_blank" class="px-5 py-2.5 rounded-xl bg-teal-700 hover:bg-teal-800 text-white text-sm font-bold">Bayar Sekarang via {{ strtoupper($order->payment_gateway) }} →</a>
                @endif
                @if (\App\Services\PaymentGatewayService::sandboxAllowed())
                <button wire:click="simulateSandboxPayment" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold">
                    Konfirmasi Pembayaran (Mode Sandbox)
                </button>
                @endif
            @endif

            @if ($order->isPaidOrAuthorized() && $order->examSession && ! $order->examSession->status->isTerminal())
                <a href="{{ route('participant.exam.identity', $order->examSession->session_uuid) }}" class="px-5 py-2.5 rounded-xl bg-teal-700 hover:bg-teal-800 text-white text-sm font-bold">
                    Lanjut Verifikasi Identitas & Mulai Tes →
                </a>
            @endif

            <a href="{{ route('orders.invoice', $order->id) }}" class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50">
                Unduh Invoice PDF
            </a>
        </div>
    </div>

    <div class="bg-sky-50 border border-sky-200 rounded-2xl p-5 text-sm text-sky-900 space-y-1.5">
        <div class="font-bold">Instruksi Persiapan Tes (FR-13)</div>
        <p>1. Siapkan KTP asli untuk diunggah dan pastikan wajah terlihat jelas dengan pencahayaan cukup.</p>
        <p>2. Gunakan browser Chrome/Edge/Safari/Firefox terbaru dengan koneksi internet minimal 4G stabil.</p>
        <p>3. Cari tempat tenang tanpa gangguan karena sistem melakukan pengawasan kamera & log tab otomatis.</p>
    </div>
</div>
