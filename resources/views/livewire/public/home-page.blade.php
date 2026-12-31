<div>
    <!-- Hero -->
    <section class="relative overflow-hidden bg-gradient-to-br from-slate-900 via-teal-950 to-slate-900 text-white">
        <div class="absolute inset-0 opacity-20 bg-[radial-gradient(circle_at_top_right,_#14b8a6,_transparent_50%)]"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28 grid lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-teal-500/15 border border-teal-400/30 text-teal-200 text-xs font-semibold mb-6">
                    <span>✓ Psikolog Ber-SIPP Aktif</span>
                    <span>•</span>
                    <span>QR Code Verifikasi Resmi</span>
                    <span>•</span>
                    <span>UU PDP No. 27/2022</span>
                </div>
                <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                    @if (app()->getLocale() === 'en')
                        Official Online Psychological Assessment for Indonesians Going Abroad
                    @else
                        Pemeriksaan Psikologi Online Resmi untuk WNI ke Luar Negeri
                    @endif
                </h1>
                <p class="mt-5 text-lg text-slate-300 leading-relaxed max-w-2xl">
                    @if (app()->getLocale() === 'en')
                        Fast, compliant, and proctored psychological screening for CPMI/PMI migrant workers, international students, and global professionals — with verifiable digital certificates & bilingual English reports.
                    @else
                        Layanan psikotes resmi yang sah, cepat, dan mudah diakses bagi <strong class="text-white">CPMI/PMI</strong> yang membutuhkan surat keterangan psikologi serta <strong class="text-white">pelajar/profesional</strong> yang membutuhkan laporan berbahasa Inggris.
                    @endif
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('register', ['category' => 'cpmi']) }}" class="px-6 py-3.5 rounded-xl bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold text-sm shadow-lg transition">
                        {{ app()->getLocale() === 'en' ? 'Start as CPMI / PMI' : 'Daftar sebagai CPMI / PMI' }}
                    </a>
                    <a href="{{ route('register', ['category' => 'student']) }}" class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold text-sm transition">
                        {{ app()->getLocale() === 'en' ? 'Student / Professional (EN)' : 'Pelajar / Profesional (EN)' }}
                    </a>
                    <a href="{{ route('documents.verify') }}" class="px-5 py-3.5 rounded-xl border border-teal-400/40 text-teal-200 hover:bg-teal-900/40 font-semibold text-sm transition">
                        Verifikasi Dokumen →
                    </a>
                </div>
            </div>

            <!-- Trust Summary Card -->
            <div class="lg:col-span-5">
                <div class="bg-white/10 backdrop-blur border border-white/15 rounded-2xl p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-white/10 pb-3">
                        <span class="text-sm font-bold text-white">Standar Layanan PsikoNusa</span>
                        <span class="text-xs px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-300 font-semibold">SLA ≤ 6 Jam</span>
                    </div>
                    <div class="grid grid-cols-2 gap-3 text-sm">
                        <div class="rounded-xl bg-slate-900/50 p-3.5">
                            <div class="text-2xl font-extrabold text-teal-300">6 Jam</div>
                            <div class="text-xs text-slate-300 mt-1">Target Penerbitan Dokumen</div>
                        </div>
                        <div class="rounded-xl bg-slate-900/50 p-3.5">
                            <div class="text-2xl font-extrabold text-teal-300">ID & EN</div>
                            <div class="text-xs text-slate-300 mt-1">Surat Resmi & Laporan Bilingual</div>
                        </div>
                        <div class="rounded-xl bg-slate-900/50 p-3.5">
                            <div class="text-2xl font-extrabold text-teal-300">500+</div>
                            <div class="text-xs text-slate-300 mt-1">Kapasitas Peserta Bersamaan</div>
                        </div>
                        <div class="rounded-xl bg-slate-900/50 p-3.5">
                            <div class="text-2xl font-extrabold text-teal-300">QR Sah</div>
                            <div class="text-xs text-slate-300 mt-1">Verifikasi Publik Real-Time</div>
                        </div>
                    </div>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Didukung pembayaran QRIS, Virtual Account, e-Wallet (Midtrans/Xendit), Kartu Kredit & PayPal untuk peserta di luar negeri.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Two Segments -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 relative z-10 grid md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-7 shadow-sm hover:shadow-md transition">
            <span class="inline-flex text-xs font-bold px-3 py-1 rounded-full bg-teal-50 text-teal-700">Segmen CPMI / PMI & Mitra P3MI</span>
            <h2 class="mt-3 text-xl font-bold text-slate-900">Surat Keterangan Psikologi Resmi</h2>
            <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                Dirancang untuk kebutuhan keberangkatan pekerja migran ke Taiwan, Jepang, Korea Selatan, Hong Kong, Singapura, Malaysia, Timur Tengah, dan Eropa. Mendukung pendaftaran massal mitra P3MI melalui unggah Excel.
            </p>
            <a href="{{ route('catalog', ['category' => 'cpmi']) }}" class="mt-4 inline-flex items-center text-sm font-bold text-teal-700 hover:underline">Lihat Paket CPMI →</a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-7 shadow-sm hover:shadow-md transition">
            <span class="inline-flex text-xs font-bold px-3 py-1 rounded-full bg-indigo-50 text-indigo-700">Segmen Pelajar & Profesional Global</span>
            <h2 class="mt-3 text-xl font-bold text-slate-900">Psychological Assessment Report (EN/ID)</h2>
            <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                Laporan asesmen psikologi lengkap berbahasa Inggris untuk studi luar negeri, beasiswa, relokasi ekspatriat, dan kebutuhan perusahaan multinasional dengan dukungan pembayaran multi-mata uang.
            </p>
            <a href="{{ route('catalog', ['category' => 'student']) }}" class="mt-4 inline-flex items-center text-sm font-bold text-indigo-700 hover:underline">View Student & Pro Packages →</a>
        </div>
    </section>

    <!-- Featured Packages -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-extrabold text-slate-900">Paket Pemeriksaan Unggulan</h2>
                <p class="text-sm text-slate-600 mt-1">Harga transparan dalam Rupiah dan mata uang internasional.</p>
            </div>
            <div class="flex items-center gap-2">
                <label class="text-xs font-semibold text-slate-500">Mata Uang:</label>
                <select wire:model.live="currency" class="rounded-lg border border-slate-300 text-sm px-3 py-1.5 bg-white">
                    @foreach ($currencies as $code => $meta)
                        <option value="{{ $code }}">{{ $code }} ({{ $meta['symbol'] }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            @foreach ($packages as $pkg)
                @php $price = $pkg->priceInCurrency($currency); @endphp
                <div class="bg-white rounded-2xl border {{ $pkg->is_featured ? 'border-teal-600 ring-1 ring-teal-600/20' : 'border-slate-200' }} p-6 flex flex-col shadow-sm">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold uppercase tracking-wide text-teal-700">{{ $pkg->target_category->label() }}</span>
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700">{{ $pkg->duration_minutes }} Menit</span>
                    </div>
                    <h3 class="mt-3 text-lg font-bold text-slate-900">{{ $pkg->localizedName() }}</h3>
                    <p class="mt-2 text-sm text-slate-600 line-clamp-3">{{ $pkg->localizedDescription() }}</p>
                    <div class="mt-5 text-2xl font-extrabold text-slate-900">{{ $price['formatted'] }}</div>
                    <ul class="mt-4 space-y-2 text-sm text-slate-600 flex-1">
                        @foreach ($pkg->localizedDocuments() as $doc)
                            <li class="flex items-start gap-2">
                                <span class="text-teal-600 font-bold">✓</span>
                                <span>{{ $doc }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <a href="{{ route('participant.checkout', $pkg->slug) }}" class="mt-6 w-full text-center px-4 py-2.5 rounded-xl bg-teal-700 hover:bg-teal-800 text-white text-sm font-bold transition">
                        Pilih Paket
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    <!-- 10-step Flow Summary -->
    <section class="bg-white border-y border-slate-200 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-extrabold text-slate-900 text-center">Alur Pemeriksaan Cepat & Transparan</h2>
            <p class="text-sm text-slate-600 text-center mt-2">Seluruh proses dari pendaftaran hingga unduh dokumen resmi dapat diselesaikan mandiri secara daring.</p>
            <div class="mt-10 grid sm:grid-cols-2 lg:grid-cols-5 gap-4">
                @foreach ([
                    ['01', 'Daftar & OTP', 'Isi KTP/NIK, pilih kategori & verifikasi OTP WA/Email.'],
                    ['02', 'Pilih & Bayar', 'QRIS, VA, e-Wallet, Kartu Kredit atau PayPal.'],
                    ['03', 'Verifikasi Wajah', 'Unggah KTP & swafoto sebelum sesi dimulai.'],
                    ['04', 'Kerjakan Tes', 'Timer otomatis, autosave 2 detik & pengawasan proctor.'],
                    ['05', 'Unduh Dokumen', 'Ditandatangani psikolog ber-SIPP + QR verifikasi.'],
                ] as [$num, $title, $desc])
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                        <div class="text-xs font-extrabold text-teal-700">LANGKAH {{ $num }}</div>
                        <div class="mt-1 font-bold text-slate-900">{{ $title }}</div>
                        <p class="mt-1.5 text-xs text-slate-600 leading-relaxed">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</div>
