<?php

namespace App\Livewire\Teacher;

use App\Models\schoolclasses;
use App\Models\Schools;
use App\Models\Subjects;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\Volt\Compilers\Mount;
use phpDocumentor\Reflection\Types\This;
use Spatie\Permission\Models\Role;



class TeacherDuty extends Component
{


    public $school;           // holds the selected school model
    public $schoolClasses;    // holds classes of the school
    public $allSubjects;      // holds subjects of the school

    #[Validate('required')]
    public $subjects = [];    // user-checked subject IDs

    #[Validate('nullable')]   // required only if teacher must choose class
    public $schoolClass;      // user-selected class ID


    public $teacher;

    public $selectedSubjects = []; // teacher’s chosen subjects


    public function teacherDate()
    {
        $teacher = Auth::user()->teachers->first(); // assume one teacher record per user
        $this->teacher = $teacher->id;


        if ($teacher) {
            $this->school        = Schools::find($teacher->schools_id);
            $this->schoolClasses = $this->school->schoolclasses;
            $this->allSubjects   = $this->school->subjects;
        }


        $this->selectedSubjects = $this->allSubjects->pluck('schools_id');



    }



    public function mount()
    {


        $this->teacherDate();
        $this->getCachedTeacherData();
// $redisKey = "teacher_data_" . Auth::id();


    }


public function databaseJobs()
{
    $checkData = $this->getCachedTeacherData();

    if (is_null($checkData) || empty($checkData['schoolClasses']) || (method_exists($checkData['schoolClasses'], 'isEmpty') && $checkData['schoolClasses']->isEmpty())) {

      $schoolId = 1;

  $data = [];
  for ($i = 1; $i <= 9; $i++) {
      $data[] = [
          'name'        => "basic $i",
          'schools_id'  => $schoolId,
          'teachers_id' => null,
          'grade_type_id' => ceil($i / 3), // 1,1,1 then 2,2,2 then 3,3,3
      ];
  };

}



}



public function store()
{
    $request = request();
    // dd( $request->all());
    $this->teacherDate();

    $validated = $request->validate([
        'subjects'    => 'required|array',
        'schoolClass' => 'nullable',
    ]);

    $user = Auth::user();
    $teacher = $user->teachers->first();

    // dd($validated['schoolClass']);

    // assigning of roles
    if ($teacher) {

        $user->syncRoles([$request['subject_teacher_type'],'teacher']);

    }
    // Handle schoolClass assignment
    if (!empty($validated['schoolClass'])) {

        schoolclasses::where('schools_id', $this->school->id)
    ->where('teachers_id', $teacher->id)
    ->update(['teachers_id' => null]);
        $class = schoolclasses::find($validated['schoolClass']);


 if ($class) {
      $class->teachers_id = $teacher->id;
     $update=   $class->save();

    }}

// sublect config

Subjects::where('schools_id', $this->school->id)
    ->where('teachers_id', $teacher->id)
    ->update(['teachers_id' => null]);


if (!empty($validated['subjects'])) {
    Subjects::where('schools_id', $this->school->id)
        ->whereIn('id', $validated['subjects'])
        ->update(['teachers_id' => $teacher->id]);
}




    session()->flash('status', 'Your selections were saved successfully.');

    return redirect()->route('dashboard');
}





    public function render()
    {
        $teacherId =  Auth::user()->teachers->pluck('id');

        return view('livewire.teacher.teacher-duty', compact('teacherId'));
    }
    public function getCachedTeacherData()
    {
        $userId = Auth::id();
        return cache()->store('redis')-> remember("teacher_data_{$userId}", 600, function () {
            $teacher = Auth::user()->teachers->first();
            if (!$teacher) {
                return null;
            }
            $school = Schools::find($teacher->schools_id);
            return [
                'teacher'       => $teacher,
                'school'        => $school,
                'schoolClasses' => $school ? $school->schoolclasses : collect(),
                'allSubjects'   => $school ? $school->subjects : collect(),
            ];
        });
    }
}
// Cache teacher data for performance
