<?php

namespace App\Livewire\Admin;

use App\Models\AboutUsUpperSetting;
use Livewire\Component;
use Livewire\WithPagination;

class AboutUsHeadingTable extends Component
{
    use WithPagination, WithAdminTable;

    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        $query = AboutUsUpperSetting::where('section', 'text');

        if ($this->search) {
            $query->where('heading', 'like', "%{$this->search}%");
        }

        $items = $query->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.admin.about-us-heading-table', compact('items'));
    }
}
