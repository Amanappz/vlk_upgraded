<div>
    @include('livewire.admin.partials.table-header')
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th wire:click="sortBy('value')" style="cursor: pointer;">
                        Value
                        @if($sortField === 'value')
                            <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('created_at')" style="cursor: pointer;">
                        Created At
                        @if($sortField === 'created_at')
                            <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort"></i>
                        @endif
                    </th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $index => $setting)
                <tr>
                    <td>{{ $items->firstItem() + $index }}</td>
                    <td>{{ \Illuminate\Support\Str::limit(strip_tags($setting->value), 125) }}</td>
                    <td>{{ $setting->created_at->format('d-m-Y') }}</td>
                    <td>
                        <button class="btn btn-sm btn-primary" wire:click="$dispatch('edit-key', { id: {{ $setting->id }} })" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                    </td>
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
