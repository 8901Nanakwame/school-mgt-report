<?php

namespace App\Livewire\Dashboard;

use App\Models\students;
use App\Models\teachers;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Exceptions\PublicPropertyNotFoundException;

class Headmaster extends Component
{

    // total number of teachers
    public function teachers()
    {
        $schoolid =  Auth::user()->schools->id;
        $teachers = teachers::where('schools_id', $schoolid)->get();
        return $teachers;
    }

    public function totalStudent()
    {
        $student =  Auth::user()->schools->students->count();    
        // $student = $schoolid->students->count();    
        // students::where('schools_id', $schoolid)->count();
        return $student;
    }

    public function Schoolclass()
    {

        $schoolid =  Auth::user()->schools->id;

        students::join('schoolclasses', 'schoolclasses.id', '=', 'students.schoolclasses_id')
            ->where('students.schoolclasses_id', $schoolid);
    }

    public function classInfo()
    {
        $schoolid = Auth::user()->schools->id;

        $studentGroup = students::join('schoolclasses', 'schoolclasses.id', '=', 'students.schoolclasses_id')
            ->where('students.schools_id', $schoolid)
            ->select('schoolclasses.name', 'schoolclasses.teachers_id', 'schoolclasses.id', 'students.schoolclasses_id')
            ->get()
            ->groupBy('schoolclasses_id')
            ->map(function ($items) {
                $first = $items->first();
                return [
                    'schoolclasses_name' => $first->name,
                    'teacher' => ($user = Teachers::find($first->teachers_id)?->user)
                                ? $user->first_name . ' ' . $user->last_name
                                : 'No Teacher Assigned',
                    'studentTotal' => $items->count(),
                ];
            });

        return ($studentGroup);
    }

    public function render()
    {
        return view('livewire.dashboard.headmaster', [
            'totalteachers' => $this->teachers(),
            'totalStudent' => $this->totalStudent(),
            'classInfo' => $this->classInfo()
        ]);
    }
}
