<?php

namespace App\Livewire\Students;


use Livewire\Component;
use Illuminate\Validation\Rules;


class Form extends Component
{

    public string $first_name = '';
    public string $last_name = '';
    public string $other_name = '';
    

public function students()
{
$validated = $this->validate(
    [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'other_name' => [ 'string', 'max:255']
    ]
    );


}
    public function render()
    {
        return view('livewire.students.form');
    }
}
