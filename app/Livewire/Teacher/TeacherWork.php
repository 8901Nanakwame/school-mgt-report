<?php

namespace App\Livewire\Teacher;

use App\Models\schoolclasses;
use App\Models\Subjects;
use Livewire\Component;

class TeacherWork extends Component
{
    public $level;
    public $subjects = [];
    public $savedData = [];

    public $jhsSubjects =[];


    public function school()
    {
      $user=  auth()->user()->teachers->first();
        $user= $user->schools;
      return $user;
    }
    public function subjectClass()
    {

        $this->jhsSubjects  = $this->school()->id ;
        $this->jhsSubjects =       subjects::where('schools_id', $this->jhsSubjects)->where('grade_type_id',1,)
                ->get()->select('id','name')->pluck('name')-> toArray();
return   $this->jhsSubjects ;
    }

    // Clear subjects and related validation errors when level changes
    public function updatedLevel($value)
    {
        if ($value !== 'JHS') {
            $this->subjects = [];
            // clear validation errors for subjects when not JHS
            $this->resetErrorBag('subjects');
        } else {
            // clear any previous errors on level when switching to JHS
            $this->resetErrorBag('level');
        }
    }

    public function saveDuty()
    {
        // Validation rules (conditional)
        $rules = [
            'level' => 'required|string',
            // subjects must be an array with at least 1 item when level is JHS
            'subjects' => 'required_if:level,JHS|array',
            'subjects.*' => 'string', // each subject must be a string
        ];

        $messages = [
            'level.required' => 'Please select a level.',
            'subjects.required_if' => 'Please select at least one subject for JHS.',
            'subjects.array' => 'Invalid subjects selection.',
            'subjects.*.string' => 'Invalid subject selected.',
        ];

        // Validate. This will throw ValidationException and populate errors if invalid.
        $this->validate($rules, $messages);

        // Extra check: ensure at least one subject when JHS
        if ($this->level === 'JHS' && count($this->subjects) === 0) {
            $this->addError('subjects', 'Please select at least one subject for JHS.');
            return;
        }
$teacher =auth()->user()->teachers->first()->id;
//dd(  array_values( $this->subjects));
        $this->savedData =  schoolclasses:: update([
            'teacher' => $teacher,
        ]);
//dd($teacher);
    if (!$this->subjects->isEmpty()) {

        foreach ($this->subjects as $subject) {

  subjects::where('schools_id', $this->school()->id )->where('name',$subject,)->update(['teachers_id' => $teacher]);
//       $sub->save();
        }
    }


        session()->flash('message', 'Teacher duty saved successfully!');
    }

    public function render()
    {
        $this->jhsSubjects=  $this->subjectClass();
        return view('livewire.teacher.teacher-work');
    }
}
