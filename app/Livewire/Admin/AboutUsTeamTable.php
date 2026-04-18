<?php

namespace App\Livewire\Admin;

use App\Models\AboutUsUpperSetting;
use Livewire\Component;
use Livewire\WithPagination;

class AboutUsTeamTable extends Component
{
    use WithPagination, WithAdminTable;

    protected $paginationTheme = 'bootstrap';

    public function toggleStatus(int $id): void
    {
        $member = AboutUsUpperSetting::find($id);
        if ($member) {
            $member->status = $member->status === 'active' ? 'inactive' : 'active';
            $member->save();
        }
    }

    public function deleteMember(int $id): void
    {
        AboutUsUpperSetting::where('id', $id)->where('section', 'team')->delete();
    }

    public function render()
    {
        $query = AboutUsUpperSetting::where('section', 'team');

        if ($this->search) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->where('member_name', 'like', "%{$search}%")
                  ->orWhere('member_designation', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $items = $query->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.admin.about-us-team-table', compact('items'));
    }
}
