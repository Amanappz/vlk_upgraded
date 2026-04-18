<div>
    @include('livewire.admin.partials.table-header')

    <div class="row mb-3">
        <div class="col-sm-6 col-md-3">
            <div class="form-group">
                <label>Status</label>
                <select wire:model.live="statusFilter" class="form-control form-control-sm">
                    <option value="">All</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="form-group">
                <label>Role</label>
                <select wire:model.live="roleFilter" class="form-control form-control-sm">
                    <option value="">All</option>
                    <option value="1">Teacher</option>
                    <option value="2">Student</option>
                    <option value="4">District Management</option>
                </select>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th wire:click="sortBy('first_name')" style="cursor:pointer">
                        First Name
                        @if($sortField === 'first_name')
                            <i class="fa fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fa fa-sort"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('last_name')" style="cursor:pointer">
                        Last Name
                        @if($sortField === 'last_name')
                            <i class="fa fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fa fa-sort"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('email')" style="cursor:pointer">
                        Email
                        @if($sortField === 'email')
                            <i class="fa fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fa fa-sort"></i>
                        @endif
                    </th>
                    <th>Mobile No</th>
                    <th wire:click="sortBy('role_id')" style="cursor:pointer">
                        Role
                        @if($sortField === 'role_id')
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
                @forelse($items as $index => $user)
                <tr>
                    <td>{{ $items->firstItem() + $index }}</td>
                    <td>{{ $user->first_name }}</td>
                    <td>{{ $user->last_name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->mobile_no ?? 'N/A' }}</td>
                    <td>
                        @switch($user->role_id)
                            @case(1) Teacher @break
                            @case(2) Student @break
                            @case(4) District Management @break
                            @default {{ $user->role_id }}
                        @endswitch
                    </td>
                    <td>{{ \Carbon\Carbon::parse($user->created_at)->format('d-m-Y') }}</td>
                    <td>
                        <button wire:click="toggleStatus({{ $user->id }})" class="btn btn-sm {{ $user->status === 'active' ? 'btn-success' : 'btn-danger' }}" title="Toggle Status">
                            <i class="fa {{ $user->status === 'active' ? 'fa-check' : 'fa-times' }}"></i>
                        </button>
                        <button wire:click="$dispatch('edit-password', { userId: {{ $user->id }} })" class="btn btn-sm btn-warning" title="Edit Password">
                            <i class="fa fa-key"></i>
                        </button>
                        <a href="{{ url('admin/user-videos-stats/' . $user->id) }}" class="btn btn-sm btn-info" title="View Stats">
                            <i class="fa fa-bar-chart"></i>
                        </a>
                        @if($user->role_id == 1)
                        <a href="{{ url('admin/teacher-students/' . $user->id) }}" class="btn btn-sm btn-primary" title="View Students">
                            <i class="fa fa-users"></i>
                        </a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center">No records found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="d-flex justify-content-between align-items-center mt-2">
        <div>Showing {{ $items->firstItem() ?? 0 }} to {{ $items->lastItem() ?? 0 }} of {{ $items->total() }} entries</div>
        {{ $items->links() }}
    </div>
</div>
