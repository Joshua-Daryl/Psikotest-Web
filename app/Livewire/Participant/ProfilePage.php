<?php

namespace App\Livewire\Participant;

use App\Models\DataPrivacyRequest;
use App\Services\AuditService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class ProfilePage extends Component
{
    public string $full_name_ktp = '';
    public string $date_of_birth = '';
    public string $passport = '';
    public string $destination_country = '';
    public string $program_type = '';
    public string $domicile_city = '';
    public string $privacy_type = 'correction';
    public string $privacy_description = '';
    public string $message = '';

    public function mount(): void
    {
        $p = auth()->user()->participant;
        $this->full_name_ktp = (string) $p->full_name_ktp;
        $this->date_of_birth = $p->date_of_birth?->format('Y-m-d') ?? '';
        $this->passport = (string) ($p->passport_encrypted ?? '');
        $this->destination_country = (string) $p->destination_country;
        $this->program_type = (string) $p->program_type;
        $this->domicile_city = (string) ($p->domicile_city ?? '');
    }

    public function updateProfile(AuditService $audit): void
    {
        $p = auth()->user()->participant;
        if ($p->profile_locked) {
            $this->addError('full_name_ktp', 'Profil telah dikunci karena tes sudah dimulai. Ajukan permintaan koreksi melalui formulir UU PDP di bawah.');

            return;
        }

        $validated = $this->validate([
            'full_name_ktp' => 'required|string|min:3|max:150',
            'date_of_birth' => 'required|date|before:today',
            'passport' => 'nullable|string|max:32',
            'destination_country' => 'required|string|max:100',
            'program_type' => 'required|string|max:120',
            'domicile_city' => 'nullable|string|max:100',
        ]);

        $p->update([
            'full_name_ktp' => $validated['full_name_ktp'],
            'date_of_birth' => $validated['date_of_birth'],
            'passport_encrypted' => $validated['passport'] ?: null,
            'destination_country' => $validated['destination_country'],
            'program_type' => $validated['program_type'],
            'domicile_city' => $validated['domicile_city'] ?: null,
        ]);

        $audit->log('participant.profile_updated', $p, 'Peserta memperbarui data profil sebelum tes.');
        $this->message = 'Data profil berhasil diperbarui.';
    }

    public function submitPrivacyRequest(AuditService $audit): void
    {
        $this->validate([
            'privacy_type' => 'required|in:access,correction,deletion',
            'privacy_description' => 'required|string|min:10|max:1000',
        ]);

        $req = DataPrivacyRequest::create([
            'user_id' => auth()->id(),
            'request_type' => $this->privacy_type,
            'description' => $this->privacy_description,
            'status' => 'pending',
        ]);

        $audit->log('privacy.request_created', $req, "Pengajuan hak UU PDP: {$this->privacy_type}");
        $this->privacy_description = '';
        $this->message = 'Permintaan privasi data Anda (UU PDP No. 27/2022) telah diterima dan akan ditindaklanjuti admin.';
    }

    public function render()
    {
        return view('livewire.participant.profile-page', [
            'participant' => auth()->user()->participant,
            'countries' => config('psikonusa.destination_countries'),
            'privacyRequests' => DataPrivacyRequest::where('user_id', auth()->id())->latest()->get(),
        ]);
    }
}
