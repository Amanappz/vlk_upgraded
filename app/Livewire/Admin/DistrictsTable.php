<?php

namespace App\Livewire\Admin;

use App\Models\DistrictSchool;
use App\Models\School;
use Livewire\Component;
use Livewire\WithPagination;

class DistrictsTable extends Component
{
    use WithPagination, WithAdminTable;

    protected $paginationTheme = 'bootstrap';

    public function toggleStatus($districtId): void
    {
        $district = DistrictSchool::find($districtId);
        if ($district) {
            $district->status = $district->status === 'active' ? 'inactive' : 'active';
            $district->save();
        }
    }

    public function deleteDistrict($districtId): void
    {
        $district = DistrictSchool::find($districtId);
        if ($district) {
            $district->deleted_at = now();
            $district->save();
        }
    }

    public function render()
    {
        $query = DistrictSchool::where(fn($q) => $q->where('sso_type', '!=', 'ed_link')->orWhereNull('sso_type'))
            ->whereNull('deleted_at');

        if ($this->search) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        $items = $query->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        // Preload district (school) names
        $districtIds = $items->pluck('district_id')->unique()->filter();
        $schoolNames = School::whereIn('id', $districtIds)->pluck('name', 'id');

        return view('livewire.admin.districts-table', compact('items', 'schoolNames'));
    }
}
