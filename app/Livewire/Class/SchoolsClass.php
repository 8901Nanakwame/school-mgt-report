<?php

namespace App\Livewire\Class;

use Livewire\Component;

use app\Livewire\subjects\Indexsubject;
class SchoolsClass extends Component
{

    public function createClass()
    {
       $form = Indexsubject::class->subjectForm();
}
    public function render()
    {
        return view('livewire.class.schools-class');
    }
}
