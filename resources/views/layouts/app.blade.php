<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Dashboard — PsikoNusa' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    @php
        $user = auth()->user();
        $role = $user?->role?->value;
    @endphp
    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Sidebar -->
        <aside class="w-full lg:w-64 bg-slate-900 text-slate-200 flex-shrink-0">
            <div class="p-5 flex items-center justify-between border-b border-slate-800">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-extrabold text-white">
                    <span class="w-8 h-8 rounded-lg bg-teal-600 inline-flex items-center justify-center text-sm">PN</span>
                    <span>PsikoNusa</span>
                </a>
                <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-slate-800 text-teal-300">{{ $user?->role?->label() }}</span>
            </div>

            <nav class="p-3 space-y-1 text-sm font-medium">
                @if ($role === 'participant')
                    <a href="{{ route('participant.dashboard') }}" class="block px-3.5 py-2.5 rounded-xl {{ request()->routeIs('participant.dashboard') ? 'bg-teal-700 text-white' : 'hover:bg-slate-800' }}">Ringkasan & Tes</a>
                    <a href="{{ route('catalog') }}" class="block px-3.5 py-2.5 rounded-xl hover:bg-slate-800">Pilih Paket Baru</a>
                    <a href="{{ route('participant.profile') }}" class="block px-3.5 py-2.5 rounded-xl {{ request()->routeIs('participant.profile') ? 'bg-teal-700 text-white' : 'hover:bg-slate-800' }}">Profil & Hak UU PDP</a>
                @endif

                @if (in_array($role, ['psychologist', 'super_admin']))
                    <div class="pt-3 pb-1 px-3 text-[11px] uppercase tracking-wider text-slate-500">Psikolog</div>
                    <a href="{{ route('psychologist.dashboard') }}" class="block px-3.5 py-2.5 rounded-xl {{ request()->routeIs('psychologist.dashboard') ? 'bg-teal-700 text-white' : 'hover:bg-slate-800' }}">Antrean Interpretasi</a>
                    <a href="{{ route('psychologist.proctor.live') }}" class="block px-3.5 py-2.5 rounded-xl {{ request()->routeIs('psychologist.proctor.live') ? 'bg-teal-700 text-white' : 'hover:bg-slate-800' }}">Live Proctor Monitor</a>
                @endif

                @if (in_array($role, ['partner', 'super_admin']))
                    <div class="pt-3 pb-1 px-3 text-[11px] uppercase tracking-wider text-slate-500">Mitra P3MI</div>
                    <a href="{{ route('partner.dashboard') }}" class="block px-3.5 py-2.5 rounded-xl {{ request()->routeIs('partner.dashboard') ? 'bg-teal-700 text-white' : 'hover:bg-slate-800' }}">Portal Mitra & Batch</a>
                @endif

                @if (in_array($role, ['admin', 'super_admin', 'finance']))
                    <div class="pt-3 pb-1 px-3 text-[11px] uppercase tracking-wider text-slate-500">Operasional</div>
                    <a href="{{ route('admin.dashboard') }}" class="block px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-teal-700 text-white' : 'hover:bg-slate-800' }}">Ringkasan Admin</a>
                    <a href="{{ route('admin.payments') }}" class="block px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.payments') ? 'bg-teal-700 text-white' : 'hover:bg-slate-800' }}">Pembayaran & Refund</a>
                @endif

                @if (in_array($role, ['admin', 'super_admin']))
                    <a href="{{ route('admin.participants') }}" class="block px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.participants') ? 'bg-teal-700 text-white' : 'hover:bg-slate-800' }}">Peserta & Dokumen</a>
                    <a href="{{ route('admin.packages') }}" class="block px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.packages') ? 'bg-teal-700 text-white' : 'hover:bg-slate-800' }}">Paket Tes & Harga</a>
                    <a href="{{ route('admin.audit-logs') }}" class="block px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.audit-logs') ? 'bg-teal-700 text-white' : 'hover:bg-slate-800' }}">Audit Log Keamanan</a>
                @endif

                @if ($role === 'super_admin')
                    <a href="{{ route('admin.users') }}" class="block px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.users') ? 'bg-teal-700 text-white' : 'hover:bg-slate-800' }}">Pengguna & Hak Akses</a>
                @endif

                <div class="pt-4 mt-4 border-t border-slate-800 space-y-1">
                    @if ($user?->role?->requiresTwoFactor())
                        <a href="{{ route('two-factor.setup') }}" class="block px-3.5 py-2 rounded-xl text-xs hover:bg-slate-800">Keamanan 2FA ({{ $user->hasTwoFactorEnabled() ? 'Aktif' : 'Belum Aktif' }})</a>
                    @endif
                    <a href="{{ route('documents.verify') }}" class="block px-3.5 py-2 rounded-xl text-xs hover:bg-slate-800">Verifikasi Dokumen</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-3.5 py-2 rounded-xl text-xs text-rose-300 hover:bg-slate-800">Keluar</button>
                    </form>
                </div>
            </nav>
        </aside>

        <!-- Main content -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-slate-200 px-6 h-16 flex items-center justify-between gap-4">
                <div class="text-sm text-slate-500 truncate">
                    Selamat datang, <span class="font-semibold text-slate-900">{{ $user?->name }}</span>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('locale.switch', app()->getLocale() === 'id' ? 'en' : 'id') }}" class="text-xs font-semibold px-2.5 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50">
                        {{ app()->getLocale() === 'id' ? 'Bahasa: ID' : 'Language: EN' }}
                    </a>
                    <a href="{{ route('help') }}" class="text-xs font-semibold text-teal-700 hover:underline">Bantuan</a>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                @if (session('success'))
                    <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 font-medium">
                        {{ session('success') }}
                    </div>
                @endif
                {{ $slot }}
            </main>
        </div>
    </div>

    @livewireScripts
</body>
</html>
