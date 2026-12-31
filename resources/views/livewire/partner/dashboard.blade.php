<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Dashboard Mitra: {{ $partner->organization_name }}</h1>
        <p class="text-sm text-slate-600">{{ $partner->license_number }} • Kode: <span class="font-mono font-bold">{{ $partner->code }}</span> (FR-58 s/d FR-62)</p>
    </div>

    <div class="grid sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-slate-500">Sisa Kuota</div>
            <div class="text-2xl font-extrabold text-teal-700 mt-1">{{ $partner->remaining_quota }} / {{ $partner->quota_total }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-slate-500">Saldo Termin Terutang</div>
            <div class="text-2xl font-extrabold text-slate-900 mt-1">Rp {{ number_format($partner->outstanding_balance, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-slate-500">Limit Kredit</div>
            <div class="text-2xl font-extrabold text-emerald-700 mt-1">Rp {{ number_format($partner->credit_limit, 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- Bulk Upload Form -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="font-bold text-slate-900">Pendaftaran Massal Peserta (Excel / CSV)</h2>
                <p class="text-xs text-slate-500">Unggah file .xlsx atau .csv berisi daftar peserta CPMI Anda.</p>
            </div>
            <a href="{{ route('partner.template.download') }}" class="text-xs font-bold text-teal-700 hover:underline">↓ Unduh Template CSV</a>
        </div>

        <form wire:submit="importParticipants" class="grid sm:grid-cols-4 gap-3 items-end">
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Pilih Paket</label>
                <select wire:model="selectedPackageId" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                    @foreach ($packages as $pkg)
                        <option value="{{ $pkg->id }}">{{ $pkg->name_id }} — Rp {{ number_format($pkg->price_idr, 0, ',', '.') }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">File Excel/CSV</label>
                <input type="file" wire:model="importFile" accept=".xlsx,.csv" class="block w-full text-xs text-slate-600">
            </div>
            <button type="submit" class="py-2.5 px-4 rounded-xl bg-teal-700 hover:bg-teal-800 text-white text-sm font-bold">Unggah Batch</button>
        </form>
        <label class="inline-flex items-center gap-2 text-xs text-slate-700">
            <input type="checkbox" wire:model="useCreditTerm" class="rounded border-slate-300 text-teal-700">
            <span>Gunakan fasilitas pembayaran termin mitra ({{ $partner->payment_term_days }} hari)</span>
        </label>

        @if (! empty($importReport))
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                <div class="font-bold text-emerald-700">✓ Berhasil mengimpor {{ $importReport['imported'] ?? 0 }} peserta.</div>
                @if (! empty($importReport['errors']))
                    <ul class="mt-2 text-xs text-rose-600 list-disc list-inside space-y-1">
                        @foreach ($importReport['errors'] as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endif
    </div>

    <!-- Partner Participants (isolated strictly to own partner_id - FR-62) -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between gap-4">
            <h2 class="font-bold text-slate-900">Daftar Peserta Organisasi Anda</h2>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama / negara..." class="rounded-xl border border-slate-300 px-3 py-1.5 text-sm">
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b">
                    <tr>
                        <th class="px-5 py-3">Nama KTP</th>
                        <th class="px-5 py-3">Negara Tujuan</th>
                        <th class="px-5 py-3">Pembayaran</th>
                        <th class="px-5 py-3">Status Tes</th>
                        <th class="px-5 py-3 text-right">Dokumen</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($participants as $p)
                        @php
                            $ord = $p->orders->first();
                            $ses = $p->examSessions->first();
                            $doc = $p->documents->first();
                        @endphp
                        <tr>
                            <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $p->full_name_ktp }}</td>
                            <td class="px-5 py-3.5 text-xs text-slate-600">{{ $p->destination_country }}</td>
                            <td class="px-5 py-3.5 text-xs font-semibold">{{ $ord?->status?->label() ?? '-' }}</td>
                            <td class="px-5 py-3.5 text-xs">{{ $ses?->status?->label() ?? 'Belum mulai' }}</td>
                            <td class="px-5 py-3.5 text-right">
                                @if ($doc)
                                    <a href="{{ route('documents.download', $doc->id) }}" class="text-xs font-bold text-teal-700 hover:underline">Unduh PDF</a>
                                @else
                                    <span class="text-xs text-slate-400">Menunggu</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada peserta terdaftar dari organisasi Anda.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">{{ $participants->links() }}</div>
    </div>
</div>
