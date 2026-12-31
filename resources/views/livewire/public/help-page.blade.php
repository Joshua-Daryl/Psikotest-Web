<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-extrabold text-slate-900">Pusat Bantuan & FAQ</h1>
        <p class="mt-2 text-sm text-slate-600">Jawaban atas pertanyaan umum seputar pendaftaran, pembayaran, proctoring, dan dokumen resmi.</p>
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari pertanyaan..." class="mt-5 w-full max-w-md rounded-xl border border-slate-300 px-4 py-2.5 text-sm bg-white">
    </div>

    <div class="space-y-4">
        @foreach ($faqs as $faq)
            <details class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm group" @if ($loop->first) open @endif>
                <summary class="font-bold text-slate-900 cursor-pointer flex justify-between items-center gap-4">
                    <span>{{ $faq->localizedQuestion() }}</span>
                    <span class="text-xs px-2 py-0.5 rounded-full bg-slate-100 text-slate-600">{{ $faq->category }}</span>
                </summary>
                <p class="mt-3 text-sm text-slate-600 leading-relaxed">{{ $faq->localizedAnswer() }}</p>
            </details>
        @endforeach
    </div>

    <div class="mt-10 rounded-2xl bg-teal-900 text-white p-7 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold">Masih membutuhkan bantuan?</h2>
            <p class="text-sm text-teal-100 mt-1">Tim dukungan kami siap membantu melalui WhatsApp resmi.</p>
        </div>
        <a href="https://wa.me/{{ $whatsappNumber }}" target="_blank" rel="noopener" class="px-5 py-3 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-sm">
            Hubungi via WhatsApp →
        </a>
    </div>
</div>
