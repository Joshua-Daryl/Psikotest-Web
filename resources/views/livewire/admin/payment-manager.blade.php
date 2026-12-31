<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Rekonsiliasi Pembayaran & Refund</h1>
        <p class="text-sm text-slate-600">Pantau status webhook Midtrans/Xendit/PayPal, konfirmasi manual, dan proses refund (FR-18).</p>
    </div>

    @if ($message)
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 font-semibold">{{ $message }}</div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex flex-wrap gap-3">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari kode pesanan / invoice / nama..." class="flex-1 min-w-[220px] rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <select wire:model.live="status" class="rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">Semua Status</option>
                @foreach ($statuses as $st)
                    <option value="{{ $st->value }}">{{ $st->label() }}</option>
                @endforeach
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b">
                    <tr>
                        <th class="px-4 py-3">Order / Invoice</th>
                        <th class="px-4 py-3">Peserta</th>
                        <th class="px-4 py-3">Nominal</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($orders as $ord)
                        <tr>
                            <td class="px-4 py-3.5">
                                <div class="font-mono font-bold text-xs">{{ $ord->order_code }}</div>
                                <div class="text-xs text-slate-500">{{ $ord->invoice_number ?: '-' }}</div>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="font-semibold">{{ $ord->participant->full_name_ktp }}</div>
                                <div class="text-xs text-slate-500">{{ $ord->package->code }}</div>
                            </td>
                            <td class="px-4 py-3.5 font-semibold">{{ $ord->formatted_amount }}</td>
                            <td class="px-4 py-3.5">
                                <span class="text-xs font-bold px-2.5 py-0.5 rounded-full {{ $ord->status->badgeClasses() }}">{{ $ord->status->label() }}</span>
                            </td>
                            <td class="px-4 py-3.5 text-right text-xs space-x-2">
                                @if ($ord->status->value === 'pending')
                                    <button wire:click="markPaid({{ $ord->id }})" class="font-bold text-emerald-700 hover:underline">Konfirmasi Lunas</button>
                                @endif
                                @if ($ord->status->value === 'paid')
                                    <button wire:click="openRefund({{ $ord->id }})" class="font-bold text-rose-600 hover:underline">Refund</button>
                                @endif
                                <a href="{{ route('orders.invoice', $ord->id) }}" class="font-semibold text-slate-600 hover:underline">Invoice</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">{{ $orders->links() }}</div>
    </div>

    @if ($refundOrderId)
        <div class="fixed inset-0 z-50 bg-slate-900/60 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-md w-full p-6 space-y-4">
                <h3 class="font-bold text-slate-900">Proses Refund Pembayaran</h3>
                <div>
                    <label class="block text-xs font-semibold mb-1">Nominal Refund (IDR)</label>
                    <input type="number" wire:model="refundAmount" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Alasan Refund</label>
                    <textarea wire:model="refundReason" rows="3" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <button wire:click="$set('refundOrderId', null)" class="px-4 py-2 rounded-xl border text-xs font-bold">Batal</button>
                    <button wire:click="processRefund" class="px-4 py-2 rounded-xl bg-rose-600 text-white text-xs font-bold">Simpan Refund</button>
                </div>
            </div>
        </div>
    @endif
</div>
