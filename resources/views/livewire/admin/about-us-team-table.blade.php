<div>
    @include('livewire.admin.partials.table-header')

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>Content</th>
                    <th wire:click="sortBy('member_name')" style="cursor: pointer;">
                        Member Name
                        @if($sortField === 'member_name')
                            <i class="fa fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fa fa-sort"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('member_designation')" style="cursor: pointer;">
                        Member Designation
                        @if($sortField === 'member_designation')
                            <i class="fa fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fa fa-sort"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('created_at')" style="cursor: pointer;">
                        Created At
                        @if($sortField === 'created_at')
                            <i class="fa fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fa fa-sort"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('status')" style="cursor: pointer;">
                        Status
                        @if($sortField === 'status')
                            <i class="fa fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fa fa-sort"></i>
                        @endif
                    </th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td>{{ \Illuminate\Support\Str::limit(strip_tags($item->content), 125) }}</td>
                        <td>{{ $item->member_name }}</td>
                        <td>{{ $item->member_designation }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}</td>
                        <td>{{ ucfirst($item->status) }}</td>
                        <td>
                            <button wire:click="toggleStatus({{ $item->id }})"
                                class="btn btn-sm {{ $item->status === 'active' ? 'btn-success' : 'btn-danger' }}"
                                title="Toggle Status">
                                <i class="fa {{ $item->status === 'active' ? 'fa-check' : 'fa-times' }}"></i>
                            </button>
                            <button wire:click="$dispatch('edit-key', { id: {{ $item->id }} })"
                                class="btn btn-sm btn-primary" title="Edit">
                                <i class="fa fa-edit"></i>
                            </button>
                            <button wire:click="deleteMember({{ $item->id }})"
                                wire:confirm="Are you sure you want to delete this team member?"
                                class="btn btn-sm btn-danger" title="Delete">
                                <i class="fa fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No team members found.</td>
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
