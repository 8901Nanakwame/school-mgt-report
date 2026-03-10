<?php

namespace App\Livewire\Students;


use App\Models\schoolclasses;
use App\Models\students;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

use Illuminate\Validation\Rules;


class details extends Component
{

    public $list = ['create' => 'list'];
    public string $first_name = '';
    public string $last_name = '';
    public string $other_name = '';

    public $students = '';
    public $schoolclasses = '';
    public $page = '';


    public $lists;
    public $schools_id;


    public function students()
    {
        $validated = $this->validate(
            [
                'first_name' => ['required', 'string', 'max:255'],
                'last_name' => ['required', 'string', 'max:255'],
                'other_name' => ['string', 'max:255']
            ]
        );
    }
    public function mount()
    {
        try {

            // callimg the current user school id)
            $this->schools_id = Auth::user()->schools->id;


            // Assuming User has a 'school' relationship (hasOne)
            $school = Auth::user()->schools;

            $this->students = students::where('schools_id', $this->schools_id)
            ->orderby('created_at', 'desc')
            ->orderBy('last_name', 'asc')
            ->get()
            ->groupBy('gender')
            ->toArray()
            ;



            $this->schoolclasses = schoolclasses::where('schools_id', $this->schools_id)->get();

            $this->lists = $school ? $school->students : collect();
        } catch (\Throwable $th) {
            //how to store session and retrive session

        }
    }

    public function render()
    {
        // Pass 'lists' as a variable to the view
        return view('livewire.students.details', ['lists' => $this->lists]);
    }
}
