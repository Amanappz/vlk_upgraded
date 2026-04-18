<div>
    @include('livewire.admin.partials.table-header')

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th wire:click="sortBy('first_name')" style="cursor: pointer;">
                        First Name
                        @if($sortField === 'first_name')
                            <i class="fa fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fa fa-sort"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('last_name')" style="cursor: pointer;">
                        Last Name
                        @if($sortField === 'last_name')
                            <i class="fa fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fa fa-sort"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('email')" style="cursor: pointer;">
                        Email
                        @if($sortField === 'email')
                            <i class="fa fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fa fa-sort"></i>
                        @endif
                    </th>
                    <th>Mobile No</th>
                    <th>Role</th>
                    <th>Classes</th>
                    <th wire:click="sortBy('created_at')" style="cursor: pointer;">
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
                @forelse($items as $index => $student)
                    <tr>
                        <td>{{ $items->firstItem() + $index }}</td>
                        <td>{{ $student->first_name }}</td>
                        <td>{{ $student->last_name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->mobile_no ?? 'N/A' }}</td>
                        <td>Student</td>
                        <td>{{ $studentClassMap[$student->id] ?? 'N/A' }}</td>
                        <td>{{ \Carbon\Carbon::parse($student->created_at)->format('d-m-Y') }}</td>
                        <td>
                            <button wire:click="toggleStatus({{ $student->id }})"
                                class="btn btn-sm {{ $student->status === 'active' ? 'btn-success' : 'btn-danger' }}"
                                title="Toggle Status">
                                <i class="fa {{ $student->status === 'active' ? 'fa-check' : 'fa-times' }}"></i>
                                {{ ucfirst($student->status) }}
                            </button>
                            @if(in_array($student->id, $studentsWithStats))
                                <a href="{{ route('admin.user.video.stats', $student->id) }}"
                                   class="btn btn-sm btn-info" title="View Stats">
                                    <i class="fa fa-bar-chart"></i>
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">No students found.</td>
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
