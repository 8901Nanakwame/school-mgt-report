<?php

namespace App\Livewire;

use App\Models\schoolclasses;
use App\Models\schools;
use App\Models\students;
use Blade;
use Dflydev\DotAccessData\Data;
use Illuminate\Database\Console\Migrations\RefreshCommand;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Livewire\WithPagination;

class CreateStudent extends Component

{
    use WithPagination;
    #[validate('required|string')]
    public $first_name;
    #[validate('required|string')]
    public $last_name;
    #[validate('nullable|string')]
    public $other_name;
    #

    #[validate('required')]
    public $schools_id;

    #[validate('required')]
    public $schoolclasses_id = '';
    #[validate('required|string')]
    public $gender;

    public $allstudent;
    public $schoolclasses;



    public $type = '';

    public function user()
    {
        $user = Auth::user();

        // dd($user);
        if ($user->hasRole('teacher')) {
            if ($user->teachers) {
                return $user->teachers->first(); // Return the teacher model
            } else {
                $user = Auth::user();
            }
        }

        return $user;
    }


    public function studentForm($schools_id)
    {


        $this->schools_id = $this->user()->schools->id;
        return [

            'gender' => $this->gender,
            'schoolclasses_id' => $this->schoolclasses_id,
            'schools_id' => $this->schools_id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'other_name' => $this->other_name,

        ];
    }


    public function mount()
    {

        try {
            //code...

            $schools_id = auth::user()->schools->id;

            $student = $this->studentform($schools_id);
        } catch (\Throwable $th) {
            session()->flash('error', 'create a student');
        }
    }

    public function createStudent()
    {


        // assessing the school id

        // dd($this->user());
        $schools_id = $this->user()->schools->id;

        $student = $this->studentform($schools_id);



        $this->validate();





        $create = students::create($student);

        if ($create) {

            return redirect(request()->header('referer'))->with('success', 'student have been added successfully');
        }
        session()->flash('fail', 'unable to add new student .. Try again');
    }



    public function detailsStudent($student_id)
    {
dd('dd');

    }

    public function deleteStudent($student_id)
    {
        $delete = Students::find($student_id);

        if ($delete) {
            // Authorize user can delete...
            // auth()->user()->can('update', $delete);

            $delete->delete();
            return redirect(request()->header('referer'))->with('success', 'Student deleted successfully');
        }

        // Handle the case where the student is not found
        return redirect(route('students.details'))->with('error', 'Student not found');
    }

    public function render()
    {
        $students =  $this->allstudent;
        return view('livewire.students.create-student', compact('students'));
    }
}
