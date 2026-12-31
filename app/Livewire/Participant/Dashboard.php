<?php

namespace App\Livewire\Participant;

use App\Repositories\Contracts\DocumentRepositoryInterface;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Dashboard extends Component
{
    public function render(OrderRepositoryInterface $orders, DocumentRepositoryInterface $documents)
    {
        $participant = auth()->user()->participant;
        abort_unless($participant !== null, 404, 'Profil peserta tidak ditemukan.');

        return view('livewire.participant.dashboard', [
            'participant' => $participant,
            'orders' => $orders->forParticipant($participant->id),
            'documents' => $documents->paginateForParticipant($participant->id, 10),
        ]);
    }
}
