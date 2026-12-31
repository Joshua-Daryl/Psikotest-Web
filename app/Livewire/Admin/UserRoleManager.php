<?php

namespace App\Livewire\Admin;

use App\Enums\UserRole;
use App\Models\User;
use App\Services\AuditService;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class UserRoleManager extends Component
{
    use WithPagination;

    public string $search = '';
    public string $message = '';

    public function updateRole(int $userId, string $roleValue, AuditService $audit): void
    {
        $user = User::findOrFail($userId);
        $role = UserRole::from($roleValue);
        $user->update(['role' => $role]);

        $audit->log('superadmin.role_changed', $user, "Peran {$user->email} diubah menjadi {$role->value}.");
        $this->message = "Peran {$user->name} berhasil diubah menjadi {$role->label()}.";
    }

    public function toggleActive(int $userId, AuditService $audit): void
    {
        $user = User::findOrFail($userId);
        if ($user->id === auth()->id()) {
            return;
        }
        $user->update(['is_active' => ! $user->is_active]);
        $audit->log('superadmin.user_toggled', $user, 'Status aktif diubah.');
    }

    public function render()
    {
        $users = User::query()
            ->when($this->search !== '', function ($q) {
                $term = '%'.$this->search.'%';
                $q->where('name', 'like', $term)->orWhere('email', 'like', $term);
            })
            ->latest()
            ->paginate(20);

        return view('livewire.admin.user-role-manager', [
            'users' => $users,
            'roles' => UserRole::cases(),
        ]);
    }
}
