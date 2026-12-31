<?php

namespace App\Livewire\Admin;

use App\Repositories\Contracts\AuditLogRepositoryInterface;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class AuditLogIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $action = '';

    public function render(AuditLogRepositoryInterface $auditLogs)
    {
        return view('livewire.admin.audit-log-index', [
            'logs' => $auditLogs->paginateLatest([
                'search' => $this->search,
                'action' => $this->action,
            ], 30),
        ]);
    }
}
