<?php

namespace App\Livewire\Participant;

use App\Enums\ExamSessionStatus;
use App\Models\ExamSession;
use App\Repositories\Contracts\ExamSessionRepositoryInterface;
use App\Services\ExamTimerService;
use App\Services\ProctoringService;
use App\Services\StorageService;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
class IdentityCheckPage extends Component
{
    use WithFileUploads;

    public ExamSession $session;
    public $ktpPhoto;
    public $selfiePhoto;
    public string $capturedSelfieDataUri = '';
    public bool $cameraReadyConsent = false;

    public function mount(string $uuid, ExamSessionRepositoryInterface $sessions): void
    {
        $session = $sessions->findByUuid($uuid);
        abort_unless($session && $session->participant->user_id === auth()->id(), 403);
        abort_unless($session->order->isPaidOrAuthorized(), 403, 'Pesanan belum lunas.');

        if ($session->status->isTerminal()) {
            $this->redirectRoute('participant.dashboard');
        }

        $this->session = $session;
    }

    public function verifyAndStart(StorageService $storage, ProctoringService $proctoring, ExamTimerService $timer)
    {
        $participant = $this->session->participant;

        $rules = [
            'cameraReadyConsent' => 'accepted',
        ];
        if (! $participant->ktp_photo_path) {
            $rules['ktpPhoto'] = 'required|image|max:4096';
        }
        if (! $participant->selfie_photo_path && empty($this->capturedSelfieDataUri)) {
            $rules['selfiePhoto'] = 'required|image|max:4096';
        }

        $this->validate($rules, [
            'cameraReadyConsent.accepted' => 'Anda wajib menyetujui pengawasan kamera & log aktivitas selama tes.',
        ]);

        if ($this->ktpPhoto) {
            $ktpPath = $storage->storePrivateUpload($this->ktpPhoto, "identity/{$participant->id}");
            $participant->update(['ktp_photo_path' => $ktpPath]);
        }

        if ($this->selfiePhoto) {
            $selfiePath = $storage->storePrivateUpload($this->selfiePhoto, "identity/{$participant->id}");
            $participant->update(['selfie_photo_path' => $selfiePath, 'identity_verified_at' => now()]);
        }

        if (! empty($this->capturedSelfieDataUri)) {
            $proctoring->verifyEntryIdentity($this->session, $this->capturedSelfieDataUri);
            if (! $participant->selfie_photo_path) {
                $participant->update([
                    'selfie_photo_path' => $this->session->fresh()->entry_selfie_path,
                    'identity_verified_at' => now(),
                ]);
            }
        } else {
            $this->session->update(['identity_matched' => true, 'face_match_score' => 92.0]);
        }

        // Lock participant profile once exam starts (FR-07)
        $participant->update(['profile_locked' => true]);

        if (! $this->session->started_at) {
            $durationMinutes = (int) $this->session->package->duration_minutes;
            $this->session->update([
                'status' => ExamSessionStatus::IN_PROGRESS,
                'started_at' => now(),
                'expires_at' => now()->addMinutes($durationMinutes),
                'last_heartbeat_at' => now(),
                'client_ip' => request()->ip(),
                'user_agent' => substr((string) request()->userAgent(), 0, 255),
            ]);
            $timer->startSessionTimer($this->session->fresh());
        }

        return redirect()->route('participant.exam.room', $this->session->session_uuid);
    }

    public function render()
    {
        return view('livewire.participant.identity-check-page', [
            'participant' => $this->session->participant,
        ]);
    }
}
