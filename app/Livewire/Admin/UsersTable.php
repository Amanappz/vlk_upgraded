<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class UsersTable extends Component
{
    use WithPagination, WithAdminTable;

    protected $paginationTheme = 'bootstrap';

    public string $statusFilter = '';
    public string $roleFilter = '';

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatingRoleFilter(): void
    {
        $this->resetPage();
    }

    public function toggleStatus($userId): void
    {
        $user = User::find($userId);
        if ($user) {
            $user->status = $user->status === 'active' ? 'inactive' : 'active';
            $user->save();
        }
    }

    public function render()
    {
        $query = User::where('role_id', '!=', 3)
            ->whereNull('deleted_at')
            ->where(fn($q) => $q->where('sso_type', '!=', 'ed_link')->orWhereNull('sso_type'))
            ->with('districtSchoolUser');

        if ($this->search) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($this->statusFilter !== '') {
            $query->where('status', $this->statusFilter);
        }

        if ($this->roleFilter !== '') {
            $query->where('role_id', $this->roleFilter);
        }

        $items = $query->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.admin.users-table', compact('items'));
    }
}
