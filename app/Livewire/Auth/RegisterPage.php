<?php

namespace App\Livewire\Auth;

use App\Enums\ParticipantCategory;
use App\Enums\UserRole;
use App\Models\Participant;
use App\Models\User;
use App\Services\AuditService;
use App\Services\OtpService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.public')]
class RegisterPage extends Component
{
    public string $full_name_ktp = '';
    public string $email = '';
    public string $whatsapp = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $nik = '';
    public string $passport = '';
    public string $date_of_birth = '';
    public string $gender = 'L';
    public string $category = 'cpmi';
    public string $destination_country = 'Taiwan';
    public string $program_type = '';
    public string $otp_channel = 'whatsapp';
    public bool $pdp_consent = false;

    public function mount(): void
    {
        $cat = (string) request()->query('category', '');
        if (in_array($cat, ['cpmi', 'student', 'professional'], true)) {
            $this->category = $cat;
        }
    }

    public function register(OtpService $otpService, AuditService $audit)
    {
        $validated = $this->validate([
            'full_name_ktp' => 'required|string|min:3|max:150',
            'email' => 'required|email|max:150|unique:users,email',
            'whatsapp' => 'required|string|min:9|max:20|unique:users,whatsapp',
            'password' => 'required|string|min:8|confirmed',
            'nik' => 'required|digits:16',
            'passport' => 'nullable|string|max:32',
            'date_of_birth' => 'required|date|before:today',
            'gender' => ['required', Rule::in(['L', 'P'])],
            'category' => ['required', Rule::in(['cpmi', 'student', 'professional'])],
            'destination_country' => 'required|string|max:100',
            'program_type' => 'required|string|max:120',
            'otp_channel' => ['required', Rule::in(['whatsapp', 'email'])],
            'pdp_consent' => 'accepted',
        ], [
            'nik.digits' => 'NIK wajib terdiri dari tepat 16 digit angka sesuai KTP.',
            'pdp_consent.accepted' => 'Anda wajib menyetujui pemrosesan data sesuai UU PDP No. 27/2022.',
        ]);

        // Each registration sends an OTP to a number the visitor typed.
        if (! RateLimiter::attempt('register|'.request()->ip(), 5, fn () => true, 3600)) {
            $this->addError('email', 'Terlalu banyak pendaftaran dari jaringan ini. Coba lagi nanti.');

            return;
        }

        $nikHash = hash('sha256', $validated['nik']);
        if (Participant::where('nik_hash', $nikHash)->exists()) {
            $this->addError('nik', 'NIK ini sudah terdaftar dalam sistem.');

            return;
        }

        $user = DB::transaction(function () use ($validated, $nikHash) {
            $user = User::create([
                'name' => $validated['full_name_ktp'],
                'email' => strtolower($validated['email']),
                'whatsapp' => preg_replace('/\D+/', '', $validated['whatsapp']),
                'role' => UserRole::PARTICIPANT,
                'password' => $validated['password'],
                'locale' => $validated['category'] === 'student' ? 'en' : 'id',
                'is_active' => true,
            ]);

            Participant::create([
                'user_id' => $user->id,
                'nik_encrypted' => $validated['nik'],
                'nik_hash' => $nikHash,
                'passport_encrypted' => $validated['passport'] ?: null,
                'full_name_ktp' => $validated['full_name_ktp'],
                'date_of_birth' => $validated['date_of_birth'],
                'gender' => $validated['gender'],
                'category' => ParticipantCategory::from($validated['category']),
                'destination_country' => $validated['destination_country'],
                'program_type' => $validated['program_type'],
                'pdp_consent_at' => now(),
                'pdp_consent_ip' => request()->ip(),
                'pdp_consent_version' => '1.0',
            ]);

            return $user;
        });

        Auth::login($user);
        session()->regenerate();

        $audit->log('auth.registered', $user, "Peserta baru mendaftar ({$validated['category']}).");
        $otpService->generateAndSend($user, $validated['otp_channel'], 'registration');

        return redirect()->route('otp.verify');
    }

    public function render()
    {
        return view('livewire.auth.register-page', [
            'countries' => config('psikonusa.destination_countries'),
        ]);
    }
}
