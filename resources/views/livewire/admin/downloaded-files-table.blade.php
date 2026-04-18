<div>
    @include('livewire.admin.partials.table-header')

    <div class="row mb-3">
        <div class="col-md-3">
            <label>Date From:</label>
            <input type="date" wire:model.live="dateFrom" class="form-control form-control-sm">
        </div>
        <div class="col-md-3">
            <label>Date To:</label>
            <input type="date" wire:model.live="dateTo" class="form-control form-control-sm">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th wire:click="sortBy('file_name')" style="cursor: pointer;">
                        File Name
                        @if($sortField === 'file_name')
                            <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort"></i>
                        @endif
                    </th>
                    <th>User</th>
                    <th wire:click="sortBy('created_at')" style="cursor: pointer;">
                        Created At
                        @if($sortField === 'created_at')
                            <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort"></i>
                        @endif
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $index => $file)
                <tr>
                    <td>{{ $items->firstItem() + $index }}</td>
                    <td>{{ $file->file_name }}</td>
                    <td>{{ $users[$file->user_id] ?? 'N/A' }}</td>
                    <td>{{ $file->created_at->format('d-m-Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">No records found</td>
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
