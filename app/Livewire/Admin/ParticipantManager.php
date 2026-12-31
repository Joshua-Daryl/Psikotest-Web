<?php

namespace App\Livewire\Admin;

use App\Enums\UserRole;
use App\Models\Document;
use App\Models\Participant;
use App\Models\User;
use App\Repositories\Contracts\ParticipantRepositoryInterface;
use App\Services\AuditService;
use App\Services\DocumentService;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class ParticipantManager extends Component
{
    use WithPagination;

    public string $search = '';
    public string $category = '';
    public string $destination_country = '';
    public string $date_from = '';
    public string $date_to = '';
    public string $revokeReason = '';
    public ?int $revokingDocId = null;
    public string $message = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function assignPsychologist(int $participantId, int $psychologistId, AuditService $audit): void
    {
        $participant = Participant::findOrFail($participantId);
        $participant->update(['assigned_psychologist_id' => $psychologistId ?: null]);

        if ($latestResult = $participant->results()->latest()->first()) {
            $latestResult->update(['psychologist_id' => $psychologistId ?: null]);
        }

        $audit->log('admin.assign_psychologist', $participant, "Penetapan psikolog ID {$psychologistId} ke peserta {$participant->full_name_ktp}.");
        $this->message = 'Psikolog penanggung jawab berhasil diperbarui.';
    }

    public function openRevoke(int $documentId): void
    {
        $this->revokingDocId = $documentId;
        $this->revokeReason = '';
    }

    public function confirmRevokeReissue(DocumentService $documents): void
    {
        $this->validate(['revokeReason' => 'required|string|min:5']);
        $doc = Document::findOrFail($this->revokingDocId);
        $newDoc = $documents->revokeAndReissue($doc, auth()->user(), $this->revokeReason, true);
        $this->revokingDocId = null;
        $this->revokeReason = '';
        $this->message = "Dokumen lama dibatalkan & diterbitkan ulang sebagai {$newDoc?->document_number}.";
    }

    public function render(ParticipantRepositoryInterface $participants)
    {
        return view('livewire.admin.participant-manager', [
            'participants' => $participants->paginateFiltered([
                'search' => $this->search,
                'category' => $this->category,
                'destination_country' => $this->destination_country,
                'date_from' => $this->date_from,
                'date_to' => $this->date_to,
            ], 15),
            'psychologists' => User::where('role', UserRole::PSYCHOLOGIST)->where('is_active', true)->orderBy('name')->get(),
            'countries' => config('psikonusa.destination_countries'),
        ]);
    }
}
