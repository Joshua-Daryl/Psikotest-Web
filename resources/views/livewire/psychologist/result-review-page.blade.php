<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="{{ route('psychologist.dashboard') }}" class="text-xs font-bold text-teal-700 hover:underline">← Kembali ke Antrean</a>
            <h1 class="text-2xl font-extrabold text-slate-900 mt-1">Tinjauan Psikolog: {{ $result->participant->full_name_ktp }}</h1>
            <p class="text-sm text-slate-600">{{ $result->participant->category->label() }} • {{ $result->participant->destination_country }} • Versi v{{ $result->version }}</p>
        </div>
        <span class="text-sm font-bold px-3.5 py-1.5 rounded-full {{ $result->status->badgeClasses() }}">
            {{ $result->status->label() }}
        </span>
    </div>

    @if ($message)
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 font-semibold">{{ $message }}</div>
    @endif

    <!-- Scores table (FR-38) -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-slate-900">Skor Mentah & Skor Terstandar (T-Score)</h2>
            <span class="text-sm font-extrabold text-teal-700">Skor Gabungan: {{ number_format($result->overall_score, 2) }}</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase bg-slate-50 text-slate-500 border-b">
                    <tr>
                        <th class="px-4 py-2.5">Aspek / Dimensi</th>
                        <th class="px-4 py-2.5">Skor Mentah</th>
                        <th class="px-4 py-2.5">T-Score</th>
                        <th class="px-4 py-2.5">Persentil</th>
                        <th class="px-4 py-2.5">Kategori Norma</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($result->standard_scores ?? [] as $dimKey => $std)
                        @php $raw = $result->raw_scores[$dimKey] ?? ['raw' => 0, 'max' => 0]; @endphp
                        <tr>
                            <td class="px-4 py-3 font-semibold text-slate-900">{{ $std['title_id'] }}</td>
                            <td class="px-4 py-3 font-mono">{{ $raw['raw'] }} / {{ $raw['max'] }}</td>
                            <td class="px-4 py-3 font-mono font-bold text-teal-700">{{ $std['t_score'] }}</td>
                            <td class="px-4 py-3 font-mono">{{ $std['percentile'] }}%</td>
                            <td class="px-4 py-3"><span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-slate-100">{{ $std['label_id'] }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Proctoring Integrity Panel -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h2 class="font-bold text-slate-900 mb-3">Integritas & Log Pengawasan</h2>
        <div class="grid sm:grid-cols-3 gap-4 text-sm">
            <div class="p-3 rounded-xl bg-slate-50">Skor Kecocokan Wajah: <strong>{{ $result->session->face_match_score ?? '-' }}%</strong></div>
            <div class="p-3 rounded-xl bg-slate-50">Jumlah Snapshot: <strong>{{ $result->session->snapshot_count }}</strong></div>
            <div class="p-3 rounded-xl {{ $result->session->violation_count > 2 ? 'bg-rose-50 text-rose-800' : 'bg-slate-50' }}">Total Pelanggaran: <strong>{{ $result->session->violation_count }}x</strong></div>
        </div>
        @if ($result->session->snapshots->isNotEmpty())
            <div class="mt-4 flex gap-3 overflow-x-auto pb-2">
                @foreach ($result->session->snapshots->take(6) as $snap)
                    <img src="{{ route('proctor.snapshot', $snap->id) }}" alt="Snapshot" class="h-24 w-32 object-cover rounded-lg border {{ $snap->is_flagged ? 'border-rose-500 ring-2 ring-rose-300' : 'border-slate-200' }}">
                @endforeach
            </div>
        @endif
    </div>

    <!-- Psychologist Interpretation Form -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
        <h2 class="font-bold text-slate-900">Interpretasi & Keputusan Akhir Psikolog (FR-39, FR-42)</h2>
        <p class="text-xs text-slate-500">Ringkasan otomatis telah diisi sebagai bahan awal. Keputusan profesional akhir sepenuhnya berada pada psikolog.</p>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Rekomendasi Akhir</label>
                <select wire:model="final_recommendation" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                    <option value="recommended">Direkomendasikan / Memenuhi Syarat Psikologis</option>
                    <option value="recommended_with_notes">Direkomendasikan dengan Catatan Pengembangan</option>
                    <option value="not_recommended">Belum Direkomendasikan / Perlu Asesmen Lanjutan</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Format Dokumen Terbit</label>
                <select wire:model="document_type" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                    <option value="certificate_id">Surat Keterangan Psikologi Resmi (ID)</option>
                    <option value="full_report_bilingual">Laporan Asesmen Lengkap Bilingual (ID/EN)</option>
                    <option value="full_report_en">Psychological Assessment Report (EN Only)</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Interpretasi Psikolog (Bahasa Indonesia) *</label>
            <textarea wire:model="interpretation_id" rows="5" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm"></textarea>
            @error('interpretation_id') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Psychologist Interpretation (English — for Bilingual/Student Reports)</label>
            <textarea wire:model="interpretation_en" rows="4" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm"></textarea>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Saran / Catatan (ID)</label>
                <textarea wire:model="recommendation_notes_id" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm"></textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Recommendations (EN)</label>
                <textarea wire:model="recommendation_notes_en" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm"></textarea>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Alasan Perubahan / Catatan Audit (wajib jika revisi/tolak)</label>
            <input type="text" wire:model="change_reason" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            @error('change_reason') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-wrap gap-3 pt-2">
            <button type="button" wire:click="approveAndIssue" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold">
                ✓ Setujui, Tandatangani & Terbitkan PDF
            </button>
            <button type="button" wire:click="markNeedsRevision" class="px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-sm font-bold">
                Tandai Perlu Tinjauan Ulang
            </button>
            <button type="button" wire:click="rejectResult" class="px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-bold">
                Tolak / Tes Ulang
            </button>
        </div>
    </div>

    <!-- Revision history (FR-41) -->
    @if ($result->revisions->isNotEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <h2 class="font-bold text-slate-900 mb-3">Riwayat Perubahan Skor & Interpretasi</h2>
            <div class="space-y-2 text-xs">
                @foreach ($result->revisions as $rev)
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex justify-between gap-4">
                        <div><strong>v{{ $rev->version }}</strong> oleh {{ $rev->editor->name }} — {{ $rev->change_reason }}</div>
                        <div class="text-slate-500 flex-shrink-0">{{ $rev->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
