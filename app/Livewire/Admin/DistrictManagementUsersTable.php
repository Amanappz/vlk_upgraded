<?php

namespace App\Livewire\Admin;

use App\Models\DistrictSchoolUser;
use App\Models\User;
use App\Models\VideoStatistic;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class DistrictManagementUsersTable extends Component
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

    public function render()
    {
        $loggedInUser = Auth::user();

        // Get district of logged-in user
        $districtId = DistrictSchoolUser::where('user_id', $loggedInUser->id)->value('district_id');

        // Get all user IDs in the same district
        $districtUserIds = DistrictSchoolUser::where('district_id', $districtId)->pluck('user_id');

        $query = User::whereIn('id', $districtUserIds)
            ->whereNull('deleted_at');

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

        // Check which users have video stats
        $usersWithStats = VideoStatistic::whereIn('user_id', $items->pluck('id'))
            ->distinct('user_id')
            ->pluck('user_id')
            ->toArray();

        // Check which users have students (teachers with role_id=1)
        $roleMap = [1 => 'Teacher', 2 => 'Student', 3 => 'Admin', 4 => 'District Management'];

        return view('livewire.admin.district-management-users-table', compact('items', 'usersWithStats', 'roleMap'));
    }
}
