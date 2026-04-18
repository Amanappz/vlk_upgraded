<?php

namespace App\Livewire\Admin;

use App\Models\VideoStatistic;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class UserVideoStatsTable extends Component
{
    use WithPagination, WithAdminTable;

    protected $paginationTheme = 'bootstrap';

    public int $userId;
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
        $query = VideoStatistic::where('user_id', $this->userId)
            ->select(
                'video_id',
                DB::raw('count(*) as watched_count'),
                DB::raw('MAX(created_at) as created_at')
            )
            ->groupBy('video_id');

        if ($this->dateFrom) {
            $query->where('created_at', '>=', $this->dateFrom . ' 00:00:00');
        }

        if ($this->dateTo) {
            $query->where('created_at', '<=', $this->dateTo . ' 23:59:59');
        }

        if ($this->search) {
            $query->where('video_id', 'like', "%{$this->search}%");
        }

        $totalUniqueVideos = (clone $query)->distinct('video_id')->count('video_id');
        $totalViews = (clone $query)->get()->sum('watched_count');

        $items = $query->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.admin.user-video-stats-table', compact('items', 'totalUniqueVideos', 'totalViews'));
    }
}
