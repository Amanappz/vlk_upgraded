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
                    <th>Address</th>
                    <th wire:click="sortBy('email')" style="cursor:pointer">
                        Email
                        @if($sortField === 'email')
                            <i class="fa fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fa fa-sort"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('contact_person_name')" style="cursor:pointer">
                        Contact Person
                        @if($sortField === 'contact_person_name')
                            <i class="fa fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fa fa-sort"></i>
                        @endif
                    </th>
                    <th>Contact Number</th>
                    <th wire:click="sortBy('referral_code')" style="cursor:pointer">
                        Referral Code
                        @if($sortField === 'referral_code')
                            <i class="fa fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fa fa-sort"></i>
                        @endif
                    </th>
                    <th>No of Users</th>
                    <th wire:click="sortBy('status')" style="cursor:pointer">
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
                @forelse($items as $index => $school)
                <tr>
                    <td>{{ $items->firstItem() + $index }}</td>
                    <td>{{ $school->name }}</td>
                    <td>{{ $school->address }}</td>
                    <td>{{ $school->email }}</td>
                    <td>{{ $school->contact_person_name }}</td>
                    <td>{{ $school->contact_number }}</td>
                    <td>{{ $school->referral_code }}</td>
                    <td>{{ $school->no_of_users ?? 0 }}</td>
                    <td>
                        <span class="badge badge-{{ $school->status === 'active' ? 'success' : 'danger' }}">
                            {{ ucfirst($school->status) }}
                        </span>
                    </td>
                    <td>
                        <button wire:click="$dispatch('edit-school', { schoolId: {{ $school->id }} })" class="btn btn-sm btn-primary" title="Edit">
                            <i class="fa fa-edit"></i>
                        </button>
                        <button wire:click="toggleStatus({{ $school->id }})" class="btn btn-sm {{ $school->status === 'active' ? 'btn-success' : 'btn-danger' }}" title="Toggle Status">
                            <i class="fa {{ $school->status === 'active' ? 'fa-check' : 'fa-times' }}"></i>
                        </button>
                        <button wire:click="deleteSchool({{ $school->id }})" wire:confirm="Are you sure you want to delete this school?" class="btn btn-sm btn-danger" title="Delete">
                            <i class="fa fa-trash"></i>
                        </button>
                        <button wire:click="regenerateCode({{ $school->id }})" class="btn btn-sm btn-warning" title="Regenerate Code">
                            <i class="fa fa-refresh"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="10" class="text-center">No records found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="d-flex justify-content-between align-items-center mt-2">
        <div>Showing {{ $items->firstItem() ?? 0 }} to {{ $items->lastItem() ?? 0 }} of {{ $items->total() }} entries</div>
        {{ $items->links() }}
    </div>
</div>
