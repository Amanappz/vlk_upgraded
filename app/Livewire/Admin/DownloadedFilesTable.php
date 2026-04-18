<?php

namespace App\Livewire\Admin;

use App\Models\FileActionLog;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class DownloadedFilesTable extends Component
{
    use WithPagination, WithAdminTable;

    protected $paginationTheme = 'bootstrap';

    public int $districtId;
    public int $schoolId;
    public string $dateFrom = '';
    public string $dateTo = '';

    public function updatingDateFrom(): void
    {
        $this->resetPage();
    }

    public function updatingDateTo(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $items = FileActionLog::where('district_id', $this->districtId)
            ->when($this->schoolId > 0, fn($q) => $q->where('school_id', $this->schoolId))
            ->when($this->dateFrom, fn($q) => $q->whereDate('created_at', '>=', $this->dateFrom))
            ->when($this->dateTo, fn($q) => $q->whereDate('created_at', '<=', $this->dateTo))
            ->when($this->search, fn($q) => $q->where('file_name', 'like', "%{$this->search}%"))
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        $userIds = $items->pluck('user_id')->unique()->filter();
        $users = User::whereIn('id', $userIds)->pluck('name', 'id');

        return view('livewire.admin.downloaded-files-table', compact('items', 'users'));
    }
}
