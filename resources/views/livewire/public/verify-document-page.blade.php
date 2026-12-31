<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="text-center mb-8">
        <span class="inline-flex text-xs font-bold px-3 py-1 rounded-full bg-teal-50 text-teal-700">Verifikasi Publik (FR-48)</span>
        <h1 class="mt-3 text-3xl font-extrabold text-slate-900">Verifikasi Keaslian Dokumen</h1>
        <p class="mt-2 text-sm text-slate-600">Masukkan Nomor Dokumen (contoh: PKN/PSI/2026/12/00001) atau Kode QR Verifikasi.</p>
    </div>

    <form wire:submit="verify" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col sm:flex-row gap-3">
        <input type="text" wire:model="query" placeholder="Contoh: XXXX-XXXX-XXXX atau PKN/PSI/..."
               class="flex-1 rounded-xl border border-slate-300 px-4 py-3 text-sm uppercase focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
        <button type="submit" class="px-6 py-3 rounded-xl bg-teal-700 hover:bg-teal-800 text-white text-sm font-bold transition">
            Periksa Dokumen
        </button>
    </form>
    @error('query') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror

    @if ($searched)
        <div class="mt-8">
            @if ($document && $document->status->isValid())
                <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-6">
                    <div class="flex items-center gap-3">
                        <span class="w-10 h-10 rounded-full bg-emerald-600 text-white inline-flex items-center justify-center font-bold text-lg">✓</span>
                        <div>
                            <h2 class="text-lg font-extrabold text-emerald-900">DOKUMEN SAH & TERVERIFIKASI</h2>
                            <p class="text-xs text-emerald-700">Terdaftar dalam basis data resmi {{ config('psikonusa.institution.name') }}.</p>
                        </div>
                    </div>
                    <dl class="mt-5 grid sm:grid-cols-2 gap-4 text-sm bg-white rounded-xl p-4 border border-emerald-100">
                        <div><dt class="text-xs text-slate-500">Nomor Dokumen</dt><dd class="font-bold text-slate-900">{{ $document->document_number }}</dd></div>
                        <div><dt class="text-xs text-slate-500">Kode Verifikasi</dt><dd class="font-mono font-bold text-teal-700">{{ $document->verification_code }}</dd></div>
                        <div><dt class="text-xs text-slate-500">Nama Peserta</dt><dd class="font-semibold text-slate-900">{{ $document->participant->full_name_ktp }}</dd></div>
                        <div><dt class="text-xs text-slate-500">Jenis Dokumen</dt><dd class="font-semibold text-slate-900">{{ $document->type_label }}</dd></div>
                        <div><dt class="text-xs text-slate-500">Psikolog Penanggung Jawab</dt><dd class="font-semibold text-slate-900">{{ $document->signer->psychologistProfile?->full_title_name ?? $document->signer->name }}</dd></div>
                        <div><dt class="text-xs text-slate-500">Nomor SIPP</dt><dd class="font-mono text-slate-800">{{ $document->signer->psychologistProfile?->sipp_number ?? '-' }}</dd></div>
                        <div><dt class="text-xs text-slate-500">Tanggal Terbit</dt><dd class="text-slate-900">{{ $document->issued_at->translatedFormat('d F Y H:i') }} WIB</dd></div>
                        <div><dt class="text-xs text-slate-500">Berlaku Hingga</dt><dd class="text-slate-900">{{ $document->valid_until?->translatedFormat('d F Y') ?? '-' }}</dd></div>
                    </dl>
                    <p class="mt-3 text-[11px] font-mono text-emerald-800 break-all">SHA-256: {{ $document->sha256_hash }}</p>
                </div>
            @elseif ($document)
                <div class="bg-amber-50 border border-amber-300 rounded-2xl p-6">
                    <h2 class="text-lg font-extrabold text-amber-900">DOKUMEN SUDAH DIBATALKAN (REVOKED)</h2>
                    <p class="mt-2 text-sm text-amber-800">Nomor {{ $document->document_number }} telah dibatalkan pada {{ $document->revoked_at?->format('d/m/Y H:i') }}.</p>
                    <p class="mt-1 text-xs text-amber-700">Alasan: {{ $document->revocation_reason }}</p>
                </div>
            @else
                <div class="bg-rose-50 border border-rose-200 rounded-2xl p-6 text-center">
                    <h2 class="text-lg font-extrabold text-rose-800">DOKUMEN TIDAK DITEMUKAN</h2>
                    <p class="mt-1 text-sm text-rose-700">Pastikan nomor dokumen atau kode QR yang dimasukkan sudah benar. Hubungi dukungan kami bila Anda mencurigai pemalsuan dokumen.</p>
                </div>
            @endif
        </div>
    @endif
</div>
