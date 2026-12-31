<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900">Katalog Paket Psikotes</h1>
            <p class="text-sm text-slate-600 mt-1">Pilih paket sesuai kebutuhan keberangkatan Anda (CPMI/PMI, Pelajar, atau Profesional).</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <select wire:model.live="category" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium">
                <option value="">Semua Kategori</option>
                <option value="cpmi">CPMI / PMI</option>
                <option value="student">Pelajar / Mahasiswa</option>
                <option value="professional">Profesional Global</option>
            </select>
            <select wire:model.live="currency" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium">
                @foreach ($currencies as $code => $meta)
                    <option value="{{ $code }}">{{ $code }} ({{ $meta['symbol'] }})</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($packages as $pkg)
            @php $price = $pkg->priceInCurrency($currency); @endphp
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-teal-50 text-teal-700">{{ $pkg->target_category->label() }}</span>
                    <div class="flex items-center gap-1.5">
                        @if ($pkg->requires_live_proctor)
                            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-amber-50 text-amber-700">Live Proctor</span>
                        @endif
                        @if ($pkg->is_bilingual)
                            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700">ID/EN</span>
                        @endif
                    </div>
                </div>
                <h2 class="mt-4 text-lg font-bold text-slate-900">{{ $pkg->localizedName() }}</h2>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $pkg->localizedDescription() }}</p>
                <div class="mt-4 flex items-baseline gap-2">
                    <span class="text-2xl font-extrabold text-slate-900">{{ $price['formatted'] }}</span>
                    <span class="text-xs text-slate-500">• {{ $pkg->duration_minutes }} mnt • SLA {{ $pkg->sla_hours }} jam</span>
                </div>
                <ul class="mt-4 space-y-2 text-sm text-slate-600 flex-1">
                    @foreach ($pkg->localizedDocuments() as $doc)
                        <li class="flex gap-2"><span class="text-teal-600 font-bold">✓</span><span>{{ $doc }}</span></li>
                    @endforeach
                </ul>
                <a href="{{ route('participant.checkout', $pkg->slug) }}" class="mt-6 w-full text-center px-4 py-2.5 rounded-xl bg-teal-700 hover:bg-teal-800 text-white text-sm font-bold transition">
                    Pesan Paket Ini
                </a>
            </div>
        @empty
            <div class="md:col-span-3 bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">
                Belum ada paket pada kategori ini.
            </div>
        @endforelse
    </div>
</div>
