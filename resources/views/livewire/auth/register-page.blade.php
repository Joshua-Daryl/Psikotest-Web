<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <div class="mb-6">
            <h1 class="text-2xl font-extrabold text-slate-900">Pendaftaran Peserta Baru</h1>
            <p class="text-sm text-slate-600 mt-1">Isi data sesuai KTP untuk keperluan penerbitan Surat Keterangan / Laporan Psikologi resmi.</p>
        </div>

        <form wire:submit="register" class="space-y-5">
            <!-- Kategori -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Kategori Peserta</label>
                <div class="grid grid-cols-3 gap-3">
                    @foreach (['cpmi' => 'CPMI / PMI', 'student' => 'Pelajar', 'professional' => 'Profesional'] as $val => $lbl)
                        <label class="cursor-pointer rounded-xl border p-3 text-center text-sm font-semibold {{ $category === $val ? 'border-teal-600 bg-teal-50 text-teal-800' : 'border-slate-200 text-slate-700' }}">
                            <input type="radio" wire:model.live="category" value="{{ $val }}" class="sr-only">
                            {{ $lbl }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap sesuai KTP *</label>
                    <input type="text" wire:model="full_name_ktp" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    @error('full_name_ktp') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">NIK (16 digit) *</label>
                    <input type="text" wire:model="nik" maxlength="16" placeholder="320101xxxxxxxxxx" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    @error('nik') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Email Aktif *</label>
                    <input type="email" wire:model="email" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nomor WhatsApp *</label>
                    <input type="text" wire:model="whatsapp" placeholder="6281234567890" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    @error('whatsapp') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tanggal Lahir *</label>
                    <input type="date" wire:model="date_of_birth" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    @error('date_of_birth') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Jenis Kelamin *</label>
                    <select wire:model="gender" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Negara Tujuan *</label>
                    <select wire:model="destination_country" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                        @foreach ($countries as $country)
                            <option value="{{ $country }}">{{ $country }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Jenis Program / Posisi *</label>
                    <input type="text" wire:model="program_type" placeholder="Contoh: Caregiver / S2 Engineering" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    @error('program_type') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nomor Paspor (opsional)</label>
                    <input type="text" wire:model="passport" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Kirim OTP melalui</label>
                    <select wire:model="otp_channel" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                        <option value="whatsapp">WhatsApp</option>
                        <option value="email">Email</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Kata Sandi *</label>
                    <input type="password" wire:model="password" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    @error('password') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Konfirmasi Kata Sandi *</label>
                    <input type="password" wire:model="password_confirmation" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <!-- UU PDP Consent (NFR-14) -->
            <label class="flex items-start gap-3 p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 cursor-pointer">
                <input type="checkbox" wire:model="pdp_consent" class="mt-0.5 rounded border-slate-300 text-teal-700">
                <span>
                    Saya memberikan <strong>persetujuan eksplisit</strong> kepada {{ config('psikonusa.institution.name') }} untuk memproses data identitas (KTP/Paspor), foto swafoto, rekaman proctoring, serta hasil pemeriksaan psikologi saya sesuai <strong>{{ config('psikonusa.privacy.law_reference') }}</strong>.
                </span>
            </label>
            @error('pdp_consent') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror

            <button type="submit" class="w-full py-3 rounded-xl bg-teal-700 hover:bg-teal-800 text-white font-bold text-sm transition">
                Daftar & Kirim Kode OTP
            </button>

            <p class="text-center text-sm text-slate-600">
                Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-teal-700 hover:underline">Masuk di sini</a>
            </p>
        </form>
    </div>
</div>
