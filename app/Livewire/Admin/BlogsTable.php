<?php

namespace App\Livewire\Admin;

use App\Models\Blog;
use Livewire\Component;
use Livewire\WithPagination;

class BlogsTable extends Component
{
    use WithPagination, WithAdminTable;

    protected $paginationTheme = 'bootstrap';

    public ?int $folderId = null;

    public function deleteBlog(int $id): void
    {
        Blog::findOrFail($id)->delete();
    }

    public function render()
    {
        $items = Blog::query()
            ->when($this->folderId, fn($q) => $q->where('folder_id', $this->folderId))
            ->when(!$this->folderId, fn($q) => $q->whereNull('folder_id'))
            ->when($this->search, fn($q) => $q->where(function ($q) {
                $q->where('heading', 'like', "%{$this->search}%")
                  ->orWhere('sub_heading', 'like', "%{$this->search}%");
            }))
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.admin.blogs-table', compact('items'));
    }
}
