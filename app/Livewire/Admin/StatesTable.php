<?php

namespace App\Livewire\Admin;

use App\Models\State;
use Livewire\Component;
use Livewire\WithPagination;

class StatesTable extends Component
{
    use WithPagination, WithAdminTable;

    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        $query = State::query();

        if ($this->search) {
            $query->where('name', 'like', "%{$this->search}%");
        }

        $items = $query->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.admin.states-table', compact('items'));
    }
}
