<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name', 'PsikoNusa') . ' — Pemeriksaan Psikologi Resmi WNI ke Luar Negeri' }}</title>
    <meta name="description" content="Layanan pemeriksaan psikologi online resmi untuk CPMI/PMI, pelajar, dan profesional Indonesia ke luar negeri. Dilengkapi proctoring, tanda tangan Psikolog ber-SIPP, dan QR Code verifikasi.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-900">
    <!-- Top Header -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-extrabold text-slate-900 tracking-tight">
                <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-teal-700 text-white shadow-sm">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                    </svg>
                </span>
                <span class="text-lg">Psiko<span class="text-teal-700">Nusa</span></span>
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
                <a href="{{ route('home') }}" class="hover:text-teal-700 transition">{{ app()->getLocale() === 'en' ? 'Home' : 'Beranda' }}</a>
                <a href="{{ route('catalog') }}" class="hover:text-teal-700 transition">{{ app()->getLocale() === 'en' ? 'Packages' : 'Paket Tes' }}</a>
                <a href="{{ route('documents.verify') }}" class="hover:text-teal-700 transition">{{ app()->getLocale() === 'en' ? 'Verify Document' : 'Verifikasi Dokumen' }}</a>
                <a href="{{ route('help') }}" class="hover:text-teal-700 transition">{{ app()->getLocale() === 'en' ? 'Help & FAQ' : 'Bantuan' }}</a>
            </nav>

            <div class="flex items-center gap-2.5">
                <div class="inline-flex rounded-lg border border-slate-200 p-0.5 text-xs font-semibold">
                    <a href="{{ route('locale.switch', 'id') }}" class="px-2 py-1 rounded-md {{ app()->getLocale() === 'id' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:text-slate-900' }}">ID</a>
                    <a href="{{ route('locale.switch', 'en') }}" class="px-2 py-1 rounded-md {{ app()->getLocale() === 'en' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:text-slate-900' }}">EN</a>
                </div>

                @auth
                    <a href="{{ route(auth()->user()->role->dashboardRoute()) }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-teal-700 text-white text-sm font-semibold hover:bg-teal-800 transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center px-3.5 py-2 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition">
                        {{ app()->getLocale() === 'en' ? 'Sign In' : 'Masuk' }}
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-teal-700 text-white text-sm font-semibold hover:bg-teal-800 shadow-sm transition">
                        {{ app()->getLocale() === 'en' ? 'Register' : 'Daftar' }}
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-300 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="md:col-span-2">
                <div class="flex items-center gap-2 text-white font-extrabold text-lg mb-3">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-teal-600">PN</span>
                    <span>{{ config('psikonusa.institution.name') }}</span>
                </div>
                <p class="text-sm text-slate-400 leading-relaxed max-w-md">
                    {{ config('psikonusa.institution.license') }}.<br>
                    {{ config('psikonusa.institution.address') }}.
                </p>
                <p class="mt-3 text-xs text-slate-500">
                    Kepatuhan Privasi: {{ config('psikonusa.privacy.law_reference') }} • Enkripsi TLS & AES-256.
                </p>
            </div>
            <div>
                <h4 class="text-white font-semibold text-sm mb-3">Layanan</h4>
                <ul class="space-y-2 text-sm text-slate-400">
                    <li><a href="{{ route('catalog', ['category' => 'cpmi']) }}" class="hover:text-white">Psikotes Resmi CPMI / PMI</a></li>
                    <li><a href="{{ route('catalog', ['category' => 'student']) }}" class="hover:text-white">Asesmen Pelajar (EN/ID)</a></li>
                    <li><a href="{{ route('catalog', ['category' => 'professional']) }}" class="hover:text-white">Asesmen Profesional Global</a></li>
                    <li><a href="{{ route('documents.verify') }}" class="hover:text-white">Verifikasi Surat Keterangan</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-semibold text-sm mb-3">Dukungan</h4>
                <ul class="space-y-2 text-sm text-slate-400">
                    <li>{{ config('psikonusa.institution.email') }}</li>
                    <li>{{ config('psikonusa.institution.phone') }}</li>
                    <li><a href="https://wa.me/{{ config('services.whatsapp.support_number') }}" target="_blank" rel="noopener" class="text-teal-400 hover:text-teal-300 font-medium">Chat WhatsApp Bantuan →</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-slate-800 py-4 text-center text-xs text-slate-500">
            © {{ date('Y') }} {{ config('psikonusa.institution.short_name') }}. Seluruh hak cipta dilindungi.
        </div>
    </footer>

    <!-- Floating WhatsApp Button (FR-66) -->
    <a href="https://wa.me/{{ config('services.whatsapp.support_number') }}?text=Halo%20PsikoNusa%2C%20saya%20membutuhkan%20bantuan%20psikotes."
       target="_blank" rel="noopener"
       class="fixed bottom-5 right-5 z-30 inline-flex items-center gap-2 px-4 py-3 rounded-full bg-emerald-600 text-white text-sm font-semibold shadow-lg hover:bg-emerald-700 transition">
        <span>WhatsApp</span>
    </a>

    @livewireScripts
</body>
</html>
