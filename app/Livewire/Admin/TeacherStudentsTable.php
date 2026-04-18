<?php

namespace App\Livewire\Admin;

use App\Models\MyClass;
use App\Models\StudentClass;
use App\Models\User;
use App\Models\VideoStatistic;
use Livewire\Component;
use Livewire\WithPagination;

class TeacherStudentsTable extends Component
{
    use WithPagination, WithAdminTable;

    protected $paginationTheme = 'bootstrap';

    public int $teacherId;

    public function toggleStatus(int $userId): void
    {
        $user = User::find($userId);
        if ($user) {
            $user->status = $user->status === 'active' ? 'inactive' : 'active';
            $user->save();
        }
    }

    public function render()
    {
        $classIds = MyClass::where('teacher_id', $this->teacherId)
            ->where('status', 'active')
            ->whereNull('deleted_at')
            ->pluck('id');

        $studentIds = StudentClass::whereIn('class_id', $classIds)->pluck('student_id')->unique();

        $query = User::whereIn('id', $studentIds)
            ->where('role_id', 2)
            ->whereNull('deleted_at');

        if ($this->search) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $items = $query->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        // Load classes for each student
        $studentClassMap = [];
        if ($items->count() > 0) {
            $studentClasses = StudentClass::whereIn('student_id', $items->pluck('id'))
                ->whereIn('class_id', $classIds)
                ->with('class')
                ->get()
                ->groupBy('student_id');

            foreach ($studentClasses as $studentId => $classes) {
                $studentClassMap[$studentId] = $classes->map(function ($sc) {
                    return $sc->class->class_code ?? $sc->class->name ?? 'N/A';
                })->implode(', ');
            }
        }

        // Check which students have video stats
        $studentsWithStats = VideoStatistic::whereIn('user_id', $items->pluck('id'))
            ->distinct('user_id')
            ->pluck('user_id')
            ->toArray();

        return view('livewire.admin.teacher-students-table', compact('items', 'studentClassMap', 'studentsWithStats'));
    }
}
