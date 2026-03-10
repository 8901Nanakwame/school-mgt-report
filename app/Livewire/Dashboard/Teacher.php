<?php

namespace App\Livewire\Dashboard;

use App\Models\schoolclasses;
use App\Models\Subjects;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Teacher extends Component
{

    public $teacher;
  Public function subjectTaught()
    {
        // code to get subjects taught by the teacher
       $teacher=   Auth::user()->teachers->pluck('id');
    // subject taught
   return  Subjects::where('teachers_id',$teacher)->get();
    
    }

    public function classTaught()  {
           $teacher=   Auth::user()->teachers->pluck('id')  ;
       return   schoolclasses::where('teachers_id',$teacher)->get();
        //    dd($teacher);
    }

    public function render()
    {
        return view('livewire.dashboard.teacher',
    [
        'subjects'=>$this->subjectTaught(),
        'classes'=>$this->classTaught()
        
    ]
    );
    }
}
