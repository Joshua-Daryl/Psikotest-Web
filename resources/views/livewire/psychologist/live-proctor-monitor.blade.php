<div class="space-y-6" wire:poll.15s>
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Pemantauan Sesi Langsung (Live Proctor)</h1>
        <p class="text-sm text-slate-600 mt-0.5">Memantau peserta yang sedang mengerjakan tes secara real-time (FR-26). Diperbarui otomatis tiap 15 detik.</p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($sessions as $s)
            <div class="bg-white rounded-2xl border {{ $s->violation_count >= 3 ? 'border-rose-400' : 'border-slate-200' }} p-5 shadow-sm space-y-3">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <div class="font-bold text-slate-900">{{ $s->participant->full_name_ktp }}</div>
                        <div class="text-xs text-slate-500">{{ $s->package->name_id }}</div>
                    </div>
                    <span class="text-[11px] font-bold px-2 py-0.5 rounded-full {{ $s->status->value === 'flagged' ? 'bg-rose-100 text-rose-700' : 'bg-emerald-50 text-emerald-700' }}">
                        {{ $s->status->label() }}
                    </span>
                </div>
                @if ($s->snapshots->first())
                    <img src="{{ route('proctor.snapshot', $s->snapshots->first()->id) }}" alt="Live snap" class="w-full h-36 object-cover rounded-xl bg-slate-900">
                @else
                    <div class="w-full h-36 rounded-xl bg-slate-100 flex items-center justify-center text-xs text-slate-500">Menunggu snapshot webcam...</div>
                @endif
                <div class="flex justify-between text-xs text-slate-600">
                    <span>Sisa: <strong class="font-mono">{{ gmdate('i:s', max(0, $s->remaining_seconds)) }}</strong></span>
                    <span>Pelanggaran: <strong class="{{ $s->violation_count > 2 ? 'text-rose-600' : '' }}">{{ $s->violation_count }}x</strong></span>
                </div>
            </div>
        @empty
            <div class="md:col-span-3 bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500 text-sm">
                Tidak ada sesi ujian aktif saat ini.
            </div>
        @endforelse
    </div>
</div>
