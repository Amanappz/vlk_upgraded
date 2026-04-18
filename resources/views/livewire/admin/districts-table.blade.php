<div>
    @include('livewire.admin.partials.table-header')

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>District</th>
                    <th wire:click="sortBy('name')" style="cursor:pointer">
                        Name
                        @if($sortField === 'name')
                            <i class="fa fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fa fa-sort"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('address')" style="cursor:pointer">
                        Address
                        @if($sortField === 'address')
                            <i class="fa fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fa fa-sort"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('status')" style="cursor:pointer">
                        Status
                        @if($sortField === 'status')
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
                @forelse($items as $index => $district)
                <tr>
                    <td>{{ $items->firstItem() + $index }}</td>
                    <td>{{ $schoolNames[$district->district_id] ?? 'N/A' }}</td>
                    <td>{{ $district->name }}</td>
                    <td>{{ $district->address }}</td>
                    <td>
                        <span class="badge badge-{{ $district->status === 'active' ? 'success' : 'danger' }}">
                            {{ ucfirst($district->status) }}
                        </span>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($district->created_at)->format('d-m-Y') }}</td>
                    <td>
                        <button wire:click="toggleStatus({{ $district->id }})" class="btn btn-sm {{ $district->status === 'active' ? 'btn-success' : 'btn-danger' }}" title="Toggle Status">
                            <i class="fa {{ $district->status === 'active' ? 'fa-check' : 'fa-times' }}"></i>
                        </button>
                        <button wire:click="$dispatch('edit-district', { districtId: {{ $district->id }} })" class="btn btn-sm btn-primary" title="Edit">
                            <i class="fa fa-edit"></i>
                        </button>
                        <button wire:click="deleteDistrict({{ $district->id }})" wire:confirm="Are you sure you want to delete this district?" class="btn btn-sm btn-danger" title="Delete">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center">No records found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="d-flex justify-content-between align-items-center mt-2">
        <div>Showing {{ $items->firstItem() ?? 0 }} to {{ $items->lastItem() ?? 0 }} of {{ $items->total() }} entries</div>
        {{ $items->links() }}
    </div>
</div>
