<?php

namespace App\Livewire\Students;

use App\Livewire\CreateStudent;
use App\Models\students;
use Livewire\Component;


class Editstudent extends Component
{

    public createstudent $student;

public function editstudentdata(students $students)
{
    dd(request()->all());
    createstudent::class->studentForm($students);

}

    public function render()
    {
        return view('livewire.students.editstudent');
    }
}
