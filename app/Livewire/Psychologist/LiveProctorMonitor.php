<?php

namespace App\Livewire\Psychologist;

use App\Repositories\Contracts\ExamSessionRepositoryInterface;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class LiveProctorMonitor extends Component
{
    public function render(ExamSessionRepositoryInterface $sessions)
    {
        return view('livewire.psychologist.live-proctor-monitor', [
            'sessions' => $sessions->getActiveSessionsForProctoring(),
        ]);
    }
}
