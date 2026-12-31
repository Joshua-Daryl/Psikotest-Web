<div class="space-y-6">
    <h1 class="text-2xl font-extrabold text-slate-900">Manajemen Pengguna & Hak Akses (FR-57)</h1>

    @if ($message)
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 font-semibold">{{ $message }}</div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-100">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama atau email pengguna..." class="w-full max-w-sm rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b">
                    <tr>
                        <th class="px-5 py-3">Pengguna</th>
                        <th class="px-5 py-3">WhatsApp</th>
                        <th class="px-5 py-3">Peran (RBAC)</th>
                        <th class="px-5 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($users as $u)
                        <tr>
                            <td class="px-5 py-3.5">
                                <div class="font-bold">{{ $u->name }}</div>
                                <div class="text-xs text-slate-500">{{ $u->email }}</div>
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs">{{ $u->whatsapp }}</td>
                            <td class="px-5 py-3.5">
                                <select wire:change="updateRole({{ $u->id }}, $event.target.value)" class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs bg-white">
                                    @foreach ($roles as $r)
                                        <option value="{{ $r->value }}" @selected($u->role === $r)>{{ $r->label() }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="px-5 py-3.5">
                                <button wire:click="toggleActive({{ $u->id }})" class="text-xs font-bold px-3 py-1 rounded-full {{ $u->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                    {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">{{ $users->links() }}</div>
    </div>
</div>
