<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Manajemen Peserta & Dokumen</h1>
            <p class="text-sm text-slate-600">Filter kategori/negara/tanggal, tetapkan psikolog, ekspor Excel/CSV, atau batalkan & terbitkan ulang dokumen.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.participants.export', ['format' => 'xlsx', 'category' => $category, 'destination_country' => $destination_country]) }}" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold">Export Excel (.xlsx)</a>
            <a href="{{ route('admin.participants.export', ['format' => 'csv', 'category' => $category, 'destination_country' => $destination_country]) }}" class="px-4 py-2 rounded-xl border border-slate-300 bg-white text-slate-700 text-xs font-bold">Export CSV</a>
        </div>
    </div>

    @if ($message)
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 font-semibold">{{ $message }}</div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-100 grid sm:grid-cols-5 gap-2.5">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama / email / WA..." class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <select wire:model.live="category" class="rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">Semua Kategori</option>
                <option value="cpmi">CPMI / PMI</option>
                <option value="student">Pelajar</option>
                <option value="professional">Profesional</option>
            </select>
            <select wire:model.live="destination_country" class="rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">Semua Negara</option>
                @foreach ($countries as $c)
                    <option value="{{ $c }}">{{ $c }}</option>
                @endforeach
            </select>
            <input type="date" wire:model.live="date_from" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <input type="date" wire:model.live="date_to" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b">
                    <tr>
                        <th class="px-4 py-3">Peserta</th>
                        <th class="px-4 py-3">Kategori / Negara</th>
                        <th class="px-4 py-3">Status Bayar / Tes</th>
                        <th class="px-4 py-3">Psikolog PJ</th>
                        <th class="px-4 py-3 text-right">Dokumen</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($participants as $p)
                        @php
                            $ord = $p->orders->first();
                            $ses = $p->examSessions->first();
                            $doc = $p->documents->first();
                        @endphp
                        <tr>
                            <td class="px-4 py-3.5">
                                <div class="font-bold text-slate-900">{{ $p->full_name_ktp }}</div>
                                <div class="text-xs text-slate-500">{{ $p->user->email }} • {{ $p->masked_nik }}</div>
                            </td>
                            <td class="px-4 py-3.5 text-xs">
                                <div class="font-semibold">{{ $p->category->label() }}</div>
                                <div class="text-slate-500">{{ $p->destination_country }}</div>
                            </td>
                            <td class="px-4 py-3.5 text-xs">
                                <div>Bayar: <strong>{{ $ord?->status?->label() ?? '-' }}</strong></div>
                                <div class="text-slate-500">Tes: {{ $ses?->status?->label() ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3.5">
                                <select wire:change="assignPsychologist({{ $p->id }}, $event.target.value)" class="rounded-lg border border-slate-300 px-2 py-1.5 text-xs bg-white">
                                    <option value="0">— Belum Ditetapkan —</option>
                                    @foreach ($psychologists as $psy)
                                        <option value="{{ $psy->id }}" @selected($p->assigned_psychologist_id === $psy->id)>{{ $psy->name }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="px-4 py-3.5 text-right text-xs space-x-2">
                                @if ($doc)
                                    <a href="{{ route('documents.download', $doc->id) }}" class="font-bold text-teal-700 hover:underline">PDF</a>
                                    <button wire:click="openRevoke({{ $doc->id }})" class="font-bold text-rose-600 hover:underline">Reissue</button>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">{{ $participants->links() }}</div>
    </div>

    @if ($revokingDocId)
        <div class="fixed inset-0 z-50 bg-slate-900/60 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-md w-full p-6 space-y-4">
                <h3 class="font-bold text-slate-900">Batalkan & Terbitkan Ulang Dokumen (FR-49)</h3>
                <textarea wire:model="revokeReason" rows="3" placeholder="Alasan pembatalan & penerbitan ulang..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
                @error('revokeReason') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                <div class="flex justify-end gap-2">
                    <button wire:click="$set('revokingDocId', null)" class="px-4 py-2 rounded-xl border text-xs font-bold">Batal</button>
                    <button wire:click="confirmRevokeReissue" class="px-4 py-2 rounded-xl bg-rose-600 text-white text-xs font-bold">Batalkan & Terbitkan Ulang</button>
                </div>
            </div>
        </div>
    @endif
</div>
