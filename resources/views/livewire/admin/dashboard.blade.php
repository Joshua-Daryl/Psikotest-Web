<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Ringkasan Operasional Admin</h1>
        <p class="text-sm text-slate-600">Pantau peserta, transaksi pembayaran, antrean psikolog, dan penerbitan dokumen.</p>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-slate-500">Total Peserta</div>
            <div class="text-3xl font-extrabold text-slate-900 mt-1">{{ $totalParticipants }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-slate-500">Order Lunas</div>
            <div class="text-3xl font-extrabold text-emerald-700 mt-1">{{ $paidOrdersCount }}</div>
            <div class="text-xs text-slate-500 mt-1">Rp {{ number_format($paidRevenue, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-slate-500">Antrean Psikolog</div>
            <div class="text-3xl font-extrabold text-amber-600 mt-1">{{ $pendingReviewsCount }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-slate-500">Dokumen Terbit</div>
            <div class="text-3xl font-extrabold text-teal-700 mt-1">{{ $issuedDocumentsCount }}</div>
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 font-bold text-slate-900">Pesanan Terbaru</div>
            <div class="divide-y divide-slate-100 text-sm">
                @forelse ($recentOrders as $ord)
                    <div class="px-5 py-3.5 flex justify-between items-center gap-3">
                        <div>
                            <div class="font-semibold">{{ $ord->participant->full_name_ktp }}</div>
                            <div class="text-xs text-slate-500 font-mono">{{ $ord->order_code }} • {{ $ord->package->code }}</div>
                        </div>
                        <span class="text-xs font-bold px-2.5 py-0.5 rounded-full {{ $ord->status->badgeClasses() }}">{{ $ord->status->label() }}</span>
                    </div>
                @empty
                    <div class="p-6 text-center text-slate-500 text-xs">Belum ada pesanan.</div>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 font-bold text-slate-900">Dokumen Terakhir Terbit</div>
            <div class="divide-y divide-slate-100 text-sm">
                @forelse ($recentDocuments as $doc)
                    <div class="px-5 py-3.5 flex justify-between items-center gap-3">
                        <div>
                            <div class="font-mono font-bold text-xs">{{ $doc->document_number }}</div>
                            <div class="text-xs text-slate-500">{{ $doc->participant->full_name_ktp }} • {{ $doc->signer->name }}</div>
                        </div>
                        <a href="{{ route('documents.download', $doc->id) }}" class="text-xs font-bold text-teal-700 hover:underline">PDF</a>
                    </div>
                @empty
                    <div class="p-6 text-center text-slate-500 text-xs">Belum ada dokumen terbit.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
