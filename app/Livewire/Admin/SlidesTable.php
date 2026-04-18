<?php

namespace App\Livewire\Admin;

use App\Models\HomeSlide;
use Livewire\Component;
use Livewire\WithPagination;

class SlidesTable extends Component
{
    use WithPagination, WithAdminTable;

    protected $paginationTheme = 'bootstrap';

    public string $section = 'slide';

    public function deleteSlide(int $id): void
    {
        $count = HomeSlide::where('section', $this->section)->count();

        if ($this->section === 'slide' && $count <= 1) {
            return;
        }

        HomeSlide::findOrFail($id)->delete();
    }

    public function render()
    {
        $items = HomeSlide::where('section', $this->section)
            ->when($this->search, fn($q) => $q->where(function ($q) {
                $q->where('heading', 'like', "%{$this->search}%")
                  ->orWhereRaw("REPLACE(REPLACE(REPLACE(content, '<br>', ' '), '<br/>', ' '), '<br />', ' ') LIKE ?", ["%{$this->search}%"]);
            }))
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        $totalSlides = HomeSlide::where('section', $this->section)->count();

        return view('livewire.admin.slides-table', compact('items', 'totalSlides'));
    }
}
