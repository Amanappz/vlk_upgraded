<?php

namespace App\Livewire\Admin;

use App\Models\MyClass;
use App\Models\StudentClass;
use App\Models\TempMyClass;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class SwitchClassesTable extends Component
{
    use WithPagination, WithAdminTable;

    protected $paginationTheme = 'bootstrap';

    public function switchTeacher($id): void
    {
        $tempClass = TempMyClass::find($id);
        if (!$tempClass) {
            return;
        }

        // Check if the requesting teacher already has an assignment for this class
        $existingAssignment = MyClass::where('class_id', $tempClass->class_id)
            ->where('teacher_id', $tempClass->teacher_id)
            ->first();

        if ($existingAssignment) {
            session()->flash('error', 'Teacher already has an assignment for this class.');
            return;
        }

        // Update the class assignment
        MyClass::where('id', $tempClass->class_id)
            ->where('teacher_id', $tempClass->assigned_teacher_id)
            ->update(['teacher_id' => $tempClass->teacher_id]);

        // Update student classes
        StudentClass::where('class_id', $tempClass->class_id)
            ->where('teacher_id', $tempClass->assigned_teacher_id)
            ->update(['teacher_id' => $tempClass->teacher_id]);

        $tempClass->class_switched = 'switched';
        $tempClass->save();

        session()->flash('message', 'Teacher switched successfully.');
    }

    public function render()
    {
        $query = TempMyClass::query();

        $items = $query->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        // Preload related data
        $classIds = $items->pluck('class_id')->unique()->filter();
        $classNames = MyClass::whereIn('id', $classIds)->pluck('name', 'id');

        $teacherIds = $items->pluck('assigned_teacher_id')
            ->merge($items->pluck('teacher_id'))
            ->unique()
            ->filter();
        $teachers = User::whereIn('id', $teacherIds)->get()->keyBy('id');

        // Check which rows can be switched
        $switchable = [];
        foreach ($items as $item) {
            $exists = MyClass::where('class_id', $item->class_id)
                ->where('teacher_id', $item->teacher_id)
                ->exists();
            $switchable[$item->id] = !$exists;
        }

        return view('livewire.admin.switch-classes-table', compact('items', 'classNames', 'teachers', 'switchable'));
    }
}
