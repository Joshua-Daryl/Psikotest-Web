<?php

namespace App\Livewire\Psychologist;

use App\Enums\ResultStatus;
use App\Enums\UserRole;
use App\Models\TestResult;
use App\Repositories\Contracts\TestResultRepositoryInterface;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class Dashboard extends Component
{
    use WithPagination;

    public string $search = '';
    public string $status = '';
    public string $category = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render(TestResultRepositoryInterface $results)
    {
        $user = auth()->user();
        $psychologistId = $user->role === UserRole::PSYCHOLOGIST ? $user->id : null;

        return view('livewire.psychologist.dashboard', [
            'results' => $results->paginateQueue([
                'search' => $this->search,
                'status' => $this->status,
                'category' => $this->category,
            ], $psychologistId, 15),
            'pendingCount' => TestResult::where('status', ResultStatus::PENDING_REVIEW)->count(),
            'approvedCount' => TestResult::where('status', ResultStatus::APPROVED)->count(),
            'revisionCount' => TestResult::where('status', ResultStatus::NEEDS_REVISION)->count(),
        ]);
    }
}
