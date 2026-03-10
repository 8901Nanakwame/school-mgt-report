<?php

namespace App\Http\Controllers;

use App\Models\schools;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Illuminate\Http\Request;
use App\Livewire\Students\details;
use App\Models\students;

class StudentController extends Controller
{


    public function index($students_id)
    {


        $this->students_id = $students_id;
        $students_id = students::find($students_id);

        $students = [];

        if ($students_id) {
            $students = students::whereid($students_id->id)->get();


        }
        return view('livewire.students.editstudent', ['students' => $students]);


    }

    public function update(students $students)
    {

        $validatedData = request()->validate([
            'first_name' => 'required|string|max:255|bail',
            'last_name' => 'required|string|max:255|bail',
            'other_name' => 'required|string|max:255|bail',
       
        ]);


        $student = students::find($students->id);

        $student->update([

            'first_name' => request()->first_name,
            'last_name' => request()->last_name,
            'other_name' => request()->other_name,
        ]);


        $students->save();
        session()->flash("success", "Student updated successfully.");

        return redirect()->TO('students.details');

    }


}
