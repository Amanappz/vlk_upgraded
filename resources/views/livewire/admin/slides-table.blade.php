<div>
    @include('livewire.admin.partials.table-header')
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th wire:click="sortBy('heading')" style="cursor: pointer;">
                        Heading
                        @if($sortField === 'heading')
                            <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('content')" style="cursor: pointer;">
                        Content
                        @if($sortField === 'content')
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
                @forelse($items as $index => $slide)
                <tr>
                    <td>{{ $items->firstItem() + $index }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($slide->heading, 50) }}</td>
                    <td>{{ \Illuminate\Support\Str::limit(strip_tags($slide->content), 125) }}</td>
                    <td>{{ $slide->created_at->format('d-m-Y') }}</td>
                    <td>
                        <button class="btn btn-sm btn-primary" wire:click="$dispatch('edit-slide', { id: {{ $slide->id }} })" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        @if($totalSlides > 1 || $section !== 'slide')
                        <button class="btn btn-sm btn-danger" wire:click="deleteSlide({{ $slide->id }})" wire:confirm="Are you sure you want to delete this slide?" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">No records found</td>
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
