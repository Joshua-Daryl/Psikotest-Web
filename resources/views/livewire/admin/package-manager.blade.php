<div class="space-y-6">
    <h1 class="text-2xl font-extrabold text-slate-900">Manajemen Paket Tes & Harga (FR-56)</h1>

    @if ($message)
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 font-semibold">{{ $message }}</div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h2 class="font-bold text-slate-900 mb-4">{{ $editingId ? 'Edit Paket' : 'Tambah Paket Baru' }}</h2>
        <form wire:submit="save" class="grid sm:grid-cols-3 gap-4">
            <input type="text" wire:model="code" placeholder="Kode (cth: CPMI-EXP)" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <input type="text" wire:model="name_id" placeholder="Nama Paket (ID)" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <input type="text" wire:model="name_en" placeholder="Package Name (EN)" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <select wire:model="target_category" class="rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="cpmi">CPMI / PMI</option>
                <option value="student">Pelajar</option>
                <option value="professional">Profesional</option>
            </select>
            <input type="number" wire:model="price_idr" placeholder="Harga IDR" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <input type="number" wire:model="duration_minutes" placeholder="Durasi (menit)" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <div class="sm:col-span-3 flex flex-wrap gap-5 text-xs font-semibold text-slate-700">
                <label class="flex items-center gap-2"><input type="checkbox" wire:model="is_bilingual"> Laporan Bilingual (ID/EN)</label>
                <label class="flex items-center gap-2"><input type="checkbox" wire:model="requires_live_proctor"> Wajib Live Proctor</label>
                <label class="flex items-center gap-2"><input type="checkbox" wire:model="is_active"> Aktif</label>
            </div>
            <div class="sm:col-span-3">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-teal-700 hover:bg-teal-800 text-white text-sm font-bold">{{ $editingId ? 'Simpan Perubahan' : 'Tambah Paket' }}</button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b">
                <tr>
                    <th class="px-5 py-3">Kode / Nama</th>
                    <th class="px-5 py-3">Kategori</th>
                    <th class="px-5 py-3">Harga IDR</th>
                    <th class="px-5 py-3">Bagian Soal</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($packages as $pkg)
                    <tr>
                        <td class="px-5 py-3.5">
                            <div class="font-bold">{{ $pkg->name_id }}</div>
                            <div class="font-mono text-xs text-slate-500">{{ $pkg->code }} • {{ $pkg->duration_minutes }} mnt</div>
                        </td>
                        <td class="px-5 py-3.5 text-xs">{{ $pkg->target_category->label() }}</td>
                        <td class="px-5 py-3.5 font-bold">Rp {{ number_format($pkg->price_idr, 0, ',', '.') }}</td>
                        <td class="px-5 py-3.5 text-xs">{{ $pkg->sections_count }} Bagian</td>
                        <td class="px-5 py-3.5 text-right">
                            <button wire:click="edit({{ $pkg->id }})" class="text-xs font-bold text-teal-700 hover:underline">Edit</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
