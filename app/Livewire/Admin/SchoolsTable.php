<?php

namespace App\Livewire\Admin;

use App\Models\School;
use Livewire\Component;
use Livewire\WithPagination;

class SchoolsTable extends Component
{
    use WithPagination, WithAdminTable;

    protected $paginationTheme = 'bootstrap';

    public function toggleStatus($schoolId): void
    {
        $school = School::find($schoolId);
        if ($school) {
            $school->status = $school->status === 'active' ? 'inactive' : 'active';
            $school->save();
        }
    }

    public function deleteSchool($schoolId): void
    {
        $school = School::find($schoolId);
        if ($school) {
            $school->delete();
        }
    }

    public function regenerateCode($schoolId): void
    {
        $school = School::find($schoolId);
        if ($school) {
            $school->referral_code = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));
            $school->save();
        }
    }

    public function render()
    {
        $query = School::where(fn($q) => $q->where('sso_type', '!=', 'ed_link')->orWhereNull('sso_type'));

        if ($this->search) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('contact_person_name', 'like', "%{$search}%")
                  ->orWhere('referral_code', 'like', "%{$search}%");
            });
        }

        $items = $query->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.admin.schools-table', compact('items'));
    }
}
