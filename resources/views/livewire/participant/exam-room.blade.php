<div class="min-h-screen flex flex-col" wire:poll.10s="tick">
    <!-- Top Exam Bar -->
    <header class="sticky top-0 z-30 bg-slate-900 text-white border-b border-slate-700 px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
        <div class="min-w-0">
            <div class="text-xs text-teal-300 font-bold truncate">{{ $session->package->localizedName($language) }}</div>
            <div class="text-sm font-semibold truncate">{{ $section?->localizedTitle($language) }}</div>
        </div>

        <div class="flex items-center gap-3 flex-shrink-0">
            @if ($session->package->is_bilingual)
                <div class="hidden sm:inline-flex rounded-lg bg-slate-800 p-0.5 text-xs font-bold">
                    <button wire:click="switchLanguage('id')" class="px-2 py-1 rounded {{ $language === 'id' ? 'bg-teal-600 text-white' : 'text-slate-300' }}">ID</button>
                    <button wire:click="switchLanguage('en')" class="px-2 py-1 rounded {{ $language === 'en' ? 'bg-teal-600 text-white' : 'text-slate-300' }}">EN</button>
                </div>
            @endif

            <div class="text-right">
                <div class="text-[10px] uppercase tracking-wide text-slate-400">Sisa Bagian</div>
                <div class="font-mono font-extrabold text-sm text-amber-300">{{ gmdate('i:s', max(0, $sectionRemainingSeconds)) }}</div>
            </div>
            <div class="text-right pl-3 border-l border-slate-700">
                <div class="text-[10px] uppercase tracking-wide text-slate-400">Total Waktu</div>
                <div class="font-mono font-extrabold text-sm text-white">{{ gmdate('H:i:s', max(0, $sessionRemainingSeconds)) }}</div>
            </div>
        </div>
    </header>

    <!-- Warning Banner -->
    <div id="proctor-warning-banner" class="hidden bg-rose-600 text-white px-6 py-2.5 text-center text-sm font-bold"></div>

    <!-- Progress -->
    <div class="bg-white border-b border-slate-200 px-4 sm:px-6 py-2 flex items-center justify-between text-xs text-slate-600 gap-4">
        <div class="flex items-center gap-3 flex-1">
            <span class="font-bold">Progres: {{ $answeredCount }}/{{ $totalQuestions }} ({{ $progressPct }}%)</span>
            <div class="flex-1 max-w-xs h-2 rounded-full bg-slate-200 overflow-hidden">
                <div class="h-full bg-teal-600 transition-all" style="width: {{ $progressPct }}%"></div>
            </div>
        </div>
        <div class="flex items-center gap-3">
            @if ($lastSavedLabel)
                <span class="text-emerald-700 font-semibold">✓ Tersimpan {{ $lastSavedLabel }}</span>
            @endif
            <span class="text-slate-500">Pelanggaran: <strong id="violation-badge">{{ $session->violation_count }}</strong></span>
        </div>
    </div>

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 py-6 grid lg:grid-cols-12 gap-6">
        <div class="lg:col-span-9">
            @if ($showInstruction && $section)
                <div class="bg-white rounded-2xl border border-slate-200 p-8 shadow-sm space-y-5">
                    <span class="inline-flex text-xs font-bold px-3 py-1 rounded-full bg-teal-50 text-teal-700">
                        Instruksi Bagian {{ $currentSectionIndex + 1 }} dari {{ $sections->count() }}
                    </span>
                    <h1 class="text-2xl font-extrabold text-slate-900">{{ $section->localizedTitle($language) }}</h1>
                    <p class="text-base text-slate-700 leading-relaxed">{{ $section->localizedInstruction($language) }}</p>
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-sm text-slate-600 flex flex-wrap gap-6">
                        <span>⏱ Durasi Bagian: <strong>{{ $section->duration_minutes }} Menit</strong></span>
                        <span>📝 Jumlah Soal: <strong>{{ $questions->count() }} Soal</strong></span>
                    </div>
                    <button wire:click="beginSection" class="px-6 py-3 rounded-xl bg-teal-700 hover:bg-teal-800 text-white font-bold text-sm">
                        {{ $language === 'en' ? 'Start Section →' : 'Mulai Bagian Ini →' }}
                    </button>
                </div>
            @elseif ($currentQuestion)
                <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-6">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-teal-700">
                            {{ $language === 'en' ? 'Question' : 'Soal' }} {{ $currentQuestionIndex + 1 }} / {{ $questions->count() }}
                        </span>
                        <span class="text-xs text-slate-500">{{ $currentQuestion->type->label() }}</span>
                    </div>

                    <div class="text-lg font-semibold text-slate-900 leading-relaxed">
                        {{ $currentQuestion->localizedPrompt($language) }}
                    </div>

                    <div class="space-y-3">
                        @php $selected = $answers[$currentQuestion->id] ?? null; @endphp
                        @if ($currentQuestion->type->value === 'short_text')
                            <textarea
                                wire:change="selectAnswer({{ $currentQuestion->id }}, $event.target.value)"
                                rows="3"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm"
                                placeholder="{{ $language === 'en' ? 'Type your answer...' : 'Tulis jawaban Anda...' }}">{{ $selected }}</textarea>
                        @else
                            @foreach ($currentQuestion->options_json ?? [] as $opt)
                                @php
                                    $optKey = (string) ($opt['key'] ?? '');
                                    $optText = $language === 'en' ? ($opt['text_en'] ?? $opt['text_id'] ?? '') : ($opt['text_id'] ?? '');
                                    $isSelected = $selected === $optKey;
                                @endphp
                                <button
                                    type="button"
                                    wire:click="selectAnswer({{ $currentQuestion->id }}, '{{ $optKey }}')"
                                    class="w-full text-left flex items-center gap-3.5 p-4 rounded-xl border transition {{ $isSelected ? 'border-teal-600 bg-teal-50 text-teal-950 font-semibold ring-1 ring-teal-500' : 'border-slate-200 hover:bg-slate-50 text-slate-800' }}">
                                    <span class="w-8 h-8 rounded-lg flex items-center justify-center text-sm font-bold flex-shrink-0 {{ $isSelected ? 'bg-teal-700 text-white' : 'bg-slate-100 text-slate-700' }}">
                                        {{ $optKey }}
                                    </span>
                                    <span>{{ $optText }}</span>
                                </button>
                            @endforeach
                        @endif
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                        <button type="button" wire:click="prevQuestion" @disabled($currentQuestionIndex === 0)
                                class="px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700 disabled:opacity-40">
                            ← {{ $language === 'en' ? 'Previous' : 'Sebelumnya' }}
                        </button>

                        @if ($currentQuestionIndex + 1 < $questions->count())
                            <button type="button" wire:click="nextQuestion"
                                    class="px-5 py-2.5 rounded-xl bg-teal-700 hover:bg-teal-800 text-white text-sm font-bold">
                                {{ $language === 'en' ? 'Next Question →' : 'Soal Berikutnya →' }}
                            </button>
                        @else
                            <button type="button" wire:click="completeSection"
                                    wire:confirm="Yakin ingin menyelesaikan bagian ini?"
                                    class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold">
                                {{ $currentSectionIndex + 1 < $sections->count()
                                    ? ($language === 'en' ? 'Finish Section & Continue →' : 'Selesaikan Bagian & Lanjut →')
                                    : ($language === 'en' ? 'Submit Final Exam ✓' : 'Kumpulkan Seluruh Tes ✓') }}
                            </button>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <!-- Proctoring Sidebar & Navigator -->
        <aside class="lg:col-span-3 space-y-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold text-slate-700">Pengawasan Kamera</span>
                    <span class="inline-flex items-center gap-1 text-[11px] text-emerald-700 font-semibold">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Aktif
                    </span>
                </div>
                <video id="proctor-webcam" autoplay playsinline muted class="w-full h-36 rounded-xl bg-slate-900 object-cover"></video>
                <p class="mt-2 text-[11px] text-slate-500">Snapshot diambil otomatis setiap {{ $snapshotInterval }} detik.</p>
            </div>

            @if (! $showInstruction)
                <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
                    <div class="text-xs font-bold text-slate-700 mb-3">Navigasi Soal Bagian Ini</div>
                    <div class="grid grid-cols-5 gap-2">
                        @foreach ($questions as $idx => $q)
                            @php
                                $isCurrent = $idx === $currentQuestionIndex;
                                $isAnswered = isset($answers[$q->id]);
                            @endphp
                            <button type="button" wire:click="goToQuestion({{ $idx }})"
                                    class="h-9 rounded-lg text-xs font-bold border transition {{ $isCurrent ? 'bg-slate-900 text-white border-slate-900' : ($isAnswered ? 'bg-teal-100 text-teal-900 border-teal-300' : 'bg-white text-slate-600 border-slate-200') }}">
                                {{ $idx + 1 }}
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif
        </aside>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof window.initExamProctor === 'function') {
                window.initExamProctor({
                    violationUrl: @json(route('exam.violation', $session->session_uuid)),
                    snapshotUrl: @json(route('exam.snapshot', $session->session_uuid)),
                    heartbeatUrl: @json(route('exam.heartbeat', $session->session_uuid)),
                    snapshotIntervalSeconds: {{ $snapshotInterval }},
                    onWarning: (msg, count) => {
                        const banner = document.getElementById('proctor-warning-banner');
                        const badge = document.getElementById('violation-badge');
                        if (banner) {
                            banner.textContent = msg;
                            banner.classList.remove('hidden');
                        }
                        if (badge) {
                            badge.textContent = count;
                        }
                    }
                });
            }
        });
    </script>
</div>
