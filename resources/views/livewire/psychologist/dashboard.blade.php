<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Antrean Tinjauan Psikolog</h1>
        <p class="text-sm text-slate-600 mt-0.5">Tinjau skor mentah & skor terstandar, berikan interpretasi profesional, lalu tandatangani dokumen resmi.</p>
    </div>

    <div class="grid sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-slate-500">Menunggu Interpretasi</div>
            <div class="text-3xl font-extrabold text-amber-600 mt-1">{{ $pendingCount }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-slate-500">Perlu Tinjauan Ulang</div>
            <div class="text-3xl font-extrabold text-sky-600 mt-1">{{ $revisionCount }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-slate-500">Sudah Disetujui</div>
            <div class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $approvedCount }}</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex flex-wrap gap-3">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama peserta / negara..." class="flex-1 min-w-[200px] rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            <select wire:model.live="status" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white">
                <option value="">Semua Status</option>
                <option value="pending_review">Menunggu Interpretasi</option>
                <option value="needs_revision">Perlu Tinjauan Ulang</option>
                <option value="approved">Disetujui</option>
                <option value="rejected">Ditolak</option>
            </select>
            <select wire:model.live="category" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white">
                <option value="">Semua Kategori</option>
                <option value="cpmi">CPMI / PMI</option>
                <option value="student">Pelajar</option>
                <option value="professional">Profesional</option>
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3">Peserta</th>
                        <th class="px-5 py-3">Kategori / Negara</th>
                        <th class="px-5 py-3">Skor T Gabungan</th>
                        <th class="px-5 py-3">Pelanggaran</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($results as $res)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-4">
                                <div class="font-bold text-slate-900">{{ $res->participant->full_name_ktp }}</div>
                                <div class="text-xs text-slate-500">{{ $res->session->package->name_id }}</div>
                            </td>
                            <td class="px-5 py-4">
                                <span class="text-xs font-semibold">{{ $res->participant->category->label() }}</span>
                                <div class="text-xs text-slate-500">{{ $res->participant->destination_country }}</div>
                            </td>
                            <td class="px-5 py-4 font-mono font-bold text-slate-900">{{ number_format($res->overall_score, 1) }}</td>
                            <td class="px-5 py-4">
                                <span class="text-xs font-bold {{ $res->session->violation_count > 2 ? 'text-rose-600' : 'text-slate-600' }}">
                                    {{ $res->session->violation_count }}x
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="text-xs font-bold px-2.5 py-1 rounded-full {{ $res->status->badgeClasses() }}">
                                    {{ $res->status->label() }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('psychologist.results.review', $res->id) }}" class="px-3.5 py-1.5 rounded-lg bg-teal-700 hover:bg-teal-800 text-white text-xs font-bold">
                                    Tinjau & Tandatangani
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-10 text-center text-slate-500">Belum ada hasil dalam antrean.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">{{ $results->links() }}</div>
    </div>
</div>
