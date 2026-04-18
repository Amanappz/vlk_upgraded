<div>
    @include('livewire.admin.partials.table-header')

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th wire:click="sortBy('name')" style="cursor:pointer">
                        Name
                        @if($sortField === 'name')
                            <i class="fa fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fa fa-sort"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('created_at')" style="cursor:pointer">
                        Created At
                        @if($sortField === 'created_at')
                            <i class="fa fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fa fa-sort"></i>
                        @endif
                    </th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $index => $state)
                <tr>
                    <td>{{ $items->firstItem() + $index }}</td>
                    <td>{{ $state->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($state->created_at)->format('d-m-Y') }}</td>
                    <td>
                        <button wire:click="$dispatch('edit-state', { stateId: {{ $state->id }} })" class="btn btn-sm btn-primary" title="Edit">
                            <i class="fa fa-edit"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center">No records found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="d-flex justify-content-between align-items-center mt-2">
        <div>Showing {{ $items->firstItem() ?? 0 }} to {{ $items->lastItem() ?? 0 }} of {{ $items->total() }} entries</div>
        {{ $items->links() }}
    </div>
</div>
