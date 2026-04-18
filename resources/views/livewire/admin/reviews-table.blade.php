<div>
    @include('livewire.admin.partials.table-header')

    @if(count($selectedReviews) > 0)
    <div class="mb-2">
        <button class="btn btn-sm btn-danger" wire:click="deleteSelected" wire:confirm="Are you sure you want to delete the selected reviews?">
            <i class="fas fa-trash"></i> Delete Selected ({{ count($selectedReviews) }})
        </button>
    </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th style="width: 40px;">
                        <input type="checkbox" wire:model.live="selectAll">
                    </th>
                    <th>#</th>
                    <th wire:click="sortBy('comment')" style="cursor: pointer;">
                        Comment
                        @if($sortField === 'comment')
                            <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('ratings')" style="cursor: pointer;">
                        Ratings
                        @if($sortField === 'ratings')
                            <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('reviewer')" style="cursor: pointer;">
                        Reviewer
                        @if($sortField === 'reviewer')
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
                @forelse($items as $index => $review)
                <tr>
                    <td>
                        <input type="checkbox" wire:model.live="selectedReviews" value="{{ $review->id }}">
                    </td>
                    <td>{{ $items->firstItem() + $index }}</td>
                    <td>{{ \Illuminate\Support\Str::limit(strip_tags($review->comment), 100) }}</td>
                    <td>{{ $review->ratings }}</td>
                    <td>{{ $review->reviewer }}</td>
                    <td>{{ $review->created_at->format('d-m-Y') }}</td>
                    <td>
                        <button class="btn btn-sm btn-primary" wire:click="$dispatch('edit-review', { id: {{ $review->id }} })" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" wire:click="deleteReview({{ $review->id }})" wire:confirm="Are you sure you want to delete this review?" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">No records found</td>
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
