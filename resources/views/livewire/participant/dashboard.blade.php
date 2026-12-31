<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Dashboard Peserta</h1>
            <p class="text-sm text-slate-600 mt-0.5">{{ $participant->category->label() }} • Tujuan: {{ $participant->destination_country }} ({{ $participant->program_type }})</p>
        </div>
        <a href="{{ route('catalog') }}" class="inline-flex items-center px-4 py-2.5 rounded-xl bg-teal-700 hover:bg-teal-800 text-white text-sm font-bold transition">
            + Pesan Paket Tes
        </a>
    </div>

    <!-- Orders & Exam Sessions -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-bold text-slate-900">Pesanan & Sesi Psikotes</h2>
            <span class="text-xs text-slate-500">SLA Dokumen: Maks. {{ config('psikonusa.documents.sla_hours') }} Jam</span>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse ($orders as $order)
                <div class="p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-xs font-bold text-slate-500">{{ $order->order_code }}</span>
                            <span class="text-xs font-bold px-2.5 py-0.5 rounded-full {{ $order->status->badgeClasses() }}">{{ $order->status->label() }}</span>
                            @if ($order->examSession)
                                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700">{{ $order->examSession->status->label() }}</span>
                            @endif
                        </div>
                        <div class="mt-1.5 font-bold text-slate-900">{{ $order->package->localizedName() }}</div>
                        <div class="text-xs text-slate-500 mt-1">{{ $order->formatted_amount }} • Dipesan {{ $order->created_at->format('d/m/Y H:i') }}</div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('participant.orders.show', $order->order_code) }}" class="px-3.5 py-2 rounded-xl border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50">Detail / Invoice</a>
                        @if ($order->isPaidOrAuthorized() && $order->examSession && ! $order->examSession->status->isTerminal())
                            @if ($order->examSession->started_at)
                                <a href="{{ route('participant.exam.room', $order->examSession->session_uuid) }}" class="px-4 py-2 rounded-xl bg-teal-700 hover:bg-teal-800 text-white text-xs font-bold">Lanjutkan Tes →</a>
                            @else
                                <a href="{{ route('participant.exam.identity', $order->examSession->session_uuid) }}" class="px-4 py-2 rounded-xl bg-teal-700 hover:bg-teal-800 text-white text-xs font-bold">Verifikasi & Mulai Tes →</a>
                            @endif
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-10 text-center text-sm text-slate-500">
                    Anda belum memiliki pesanan paket tes. <a href="{{ route('catalog') }}" class="text-teal-700 font-bold hover:underline">Pilih paket sekarang →</a>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Issued Documents -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="font-bold text-slate-900">Surat Keterangan & Laporan Resmi</h2>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse ($documents as $doc)
                <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-slate-900">{{ $doc->document_number }}</span>
                            <span class="text-xs font-bold px-2.5 py-0.5 rounded-full {{ $doc->status->isValid() ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">{{ $doc->status->label() }}</span>
                        </div>
                        <p class="text-xs text-slate-600 mt-1">{{ $doc->type_label }} • Terbit {{ $doc->issued_at->format('d/m/Y H:i') }} • Kode QR: <span class="font-mono font-bold">{{ $doc->verification_code }}</span></p>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('documents.verify', ['code' => $doc->verification_code]) }}" target="_blank" class="px-3.5 py-2 rounded-xl border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50">Cek QR</a>
                        <a href="{{ route('documents.download', $doc->id) }}" class="px-4 py-2 rounded-xl bg-teal-700 hover:bg-teal-800 text-white text-xs font-bold">Unduh PDF</a>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-500">Dokumen akan muncul di sini setelah hasil ditinjau dan ditandatangani oleh psikolog.</div>
            @endforelse
        </div>
    </div>
</div>
