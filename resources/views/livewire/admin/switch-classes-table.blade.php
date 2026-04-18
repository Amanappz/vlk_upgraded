<div>
    @if(session()->has('message'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            {{ session('message') }}
        </div>
    @endif
    @if(session()->has('error'))
        <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            {{ session('error') }}
        </div>
    @endif

    @include('livewire.admin.partials.table-header')

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Class</th>
                    <th>Assigned Teacher</th>
                    <th>Requesting Teacher</th>
                    <th wire:click="sortBy('class_switched')" style="cursor:pointer">
                        Status
                        @if($sortField === 'class_switched')
                            <i class="fa fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fa fa-sort"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('updated_at')" style="cursor:pointer">
                        Updated At
                        @if($sortField === 'updated_at')
                            <i class="fa fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fa fa-sort"></i>
                        @endif
                    </th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $index => $item)
                <tr>
                    <td>{{ $items->firstItem() + $index }}</td>
                    <td>{{ $classNames[$item->class_id] ?? 'N/A' }}</td>
                    <td>
                        @if(isset($teachers[$item->assigned_teacher_id]))
                            {{ $teachers[$item->assigned_teacher_id]->first_name }} {{ $teachers[$item->assigned_teacher_id]->last_name }}
                        @else
                            N/A
                        @endif
                    </td>
                    <td>
                        @if(isset($teachers[$item->teacher_id]))
                            {{ $teachers[$item->teacher_id]->first_name }} {{ $teachers[$item->teacher_id]->last_name }}
                        @else
                            N/A
                        @endif
                    </td>
                    <td>
                        <span class="badge badge-{{ $item->class_switched === 'switched' ? 'success' : 'warning' }}">
                            {{ ucfirst($item->class_switched) }}
                        </span>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($item->updated_at)->format('d-m-Y') }}</td>
                    <td>
                        @if(($switchable[$item->id] ?? false) && $item->class_switched !== 'switched')
                            <button wire:click="switchTeacher({{ $item->id }})" wire:confirm="Are you sure you want to switch the teacher?" class="btn btn-sm btn-primary" title="Switch Teacher">
                                <i class="fa fa-exchange"></i> Switch
                            </button>
                        @endif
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
