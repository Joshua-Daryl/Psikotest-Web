<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Audit Log Aktivitas & Keamanan (NFR-10)</h1>
        <p class="text-sm text-slate-600">Seluruh akses data peserta, perubahan skor, penerbitan dokumen, dan aktivitas autentikasi tercatat permanen.</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex flex-wrap gap-3">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari deskripsi log..." class="flex-1 rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <input type="text" wire:model.live.debounce.300ms="action" placeholder="Filter action (cth: document.issued)" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 uppercase text-slate-500 border-b">
                    <tr>
                        <th class="px-4 py-3">Waktu</th>
                        <th class="px-4 py-3">Aktor</th>
                        <th class="px-4 py-3">Action</th>
                        <th class="px-4 py-3">Deskripsi</th>
                        <th class="px-4 py-3">IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($logs as $log)
                        <tr>
                            <td class="px-4 py-2.5 font-mono text-slate-500">{{ $log->created_at?->format('Y-m-d H:i:s') }}</td>
                            <td class="px-4 py-2.5 font-semibold">{{ $log->user?->email ?? 'system/guest' }}</td>
                            <td class="px-4 py-2.5 font-mono text-teal-700 font-bold">{{ $log->action }}</td>
                            <td class="px-4 py-2.5 text-slate-700">{{ $log->description }}</td>
                            <td class="px-4 py-2.5 font-mono text-slate-500">{{ $log->ip_address }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">{{ $logs->links() }}</div>
    </div>
</div>
