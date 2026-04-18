<?php

namespace App\Livewire\Admin;

use App\Models\Review;
use Livewire\Component;
use Livewire\WithPagination;

class ReviewsTable extends Component
{
    use WithPagination, WithAdminTable;

    protected $paginationTheme = 'bootstrap';

    public array $selectedReviews = [];
    public bool $selectAll = false;

    public function updatedSelectAll($value): void
    {
        if ($value) {
            $this->selectedReviews = Review::pluck('id')->map(fn($id) => (string) $id)->toArray();
        } else {
            $this->selectedReviews = [];
        }
    }

    public function deleteSelected(): void
    {
        Review::whereIn('id', $this->selectedReviews)->delete();
        $this->selectedReviews = [];
        $this->selectAll = false;
    }

    public function deleteReview(int $id): void
    {
        Review::findOrFail($id)->delete();
        $this->selectedReviews = array_values(array_diff($this->selectedReviews, [(string) $id]));
    }

    public function render()
    {
        $items = Review::query()
            ->when($this->search, fn($q) => $q->where(function ($q) {
                $q->where('comment', 'like', "%{$this->search}%")
                  ->orWhere('reviewer', 'like', "%{$this->search}%");
            }))
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.admin.reviews-table', compact('items'));
    }
}
