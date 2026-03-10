<?php

namespace App\Livewire\Students;

use Livewire\Component;

class ListOfStudebt extends Component
{


    
    public function studentForm($schools_id)
    {
        $this->schools_id = auth::user()->schools->id;
        return [

            'gender' => $this->gender,
            'schoolclasses_id' => $this->schoolclasses_id,
            'schools_id' => $this->schools_id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'other_name' => $this->other_name,
            'academic_year' => $this->academic_year
        ];

    }

    

    public function render()
    {
        return view('livewire.students.list-of-studebt');
    }
}
