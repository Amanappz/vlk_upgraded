<div>
    <div class="row mb-3">
        <div class="col-md-3">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $totalUniqueVideos }}</h3>
                    <p>Unique Videos Watched</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $totalViews }}</h3>
                    <p>Total Views</p>
                </div>
            </div>
        </div>
    </div>

    @include('livewire.admin.partials.table-header')

    <div class="row mb-3">
        <div class="col-sm-6 col-md-3">
            <div class="form-group">
                <label>Date From:</label>
                <input type="date" wire:model.live="dateFrom" class="form-control form-control-sm">
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="form-group">
                <label>Date To:</label>
                <input type="date" wire:model.live="dateTo" class="form-control form-control-sm">
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th wire:click="sortBy('video_id')" style="cursor: pointer;">
                        Video ID
                        @if($sortField === 'video_id')
                            <i class="fa fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fa fa-sort"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('watched_count')" style="cursor: pointer;">
                        Watch Count
                        @if($sortField === 'watched_count')
                            <i class="fa fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fa fa-sort"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('created_at')" style="cursor: pointer;">
                        Last Watched
                        @if($sortField === 'created_at')
                            <i class="fa fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fa fa-sort"></i>
                        @endif
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $index => $stat)
                    <tr>
                        <td>{{ $items->firstItem() + $index }}</td>
                        <td>{{ $stat->video_id }}</td>
                        <td>{{ $stat->watched_count }} times</td>
                        <td>{{ \Carbon\Carbon::parse($stat->created_at)->format('d-m-Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">No video statistics found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-2">
        <div>Showing {{ $items->firstItem() ?? 0 }} to {{ $items->lastItem() ?? 0 }} of {{ $items->total() }} entries</div>
        {{ $items->links() }}
    </div>
</div>
