<?php

namespace App\Livewire\Admin;

use App\Models\AboutUsUpperSetting;
use Livewire\Component;
use Livewire\WithPagination;

class AboutUsCardsTable extends Component
{
    use WithPagination, WithAdminTable;

    protected $paginationTheme = 'bootstrap';

    public function toggleStatus(int $id): void
    {
        $card = AboutUsUpperSetting::find($id);
        if ($card) {
            $card->status = $card->status === 'active' ? 'inactive' : 'active';
            $card->save();
        }
    }

    public function deleteCard(int $id): void
    {
        AboutUsUpperSetting::where('id', $id)->where('section', 'card')->delete();
    }

    public function render()
    {
        $query = AboutUsUpperSetting::where('section', 'card');

        if ($this->search) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->where('heading', 'like', "%{$search}%")
                  ->orWhere('sub_heading', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $items = $query->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.admin.about-us-cards-table', compact('items'));
    }
}
