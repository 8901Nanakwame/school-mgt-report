<?php

namespace App\Livewire\Schoolclass;

use App\Imports\importstudents;
use App\Livewire\CreateStudent;
use App\Models\schoolclasses;
use App\Models\schools;
use App\Models\students;
use App\Models\Subjects;
use Flux;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

use phpDocumentor\Reflection\Types\This;
use Maatwebsite\Excel\Validators\ValidationException;

class Schoolclass extends Component
{

    public $schoolsubject;
    public $schoolstudent;

    public $schools_id;
    public $students_file;

    public $schoolclasses_id = '';
    public $schoolclasses = '';
    public $students = '';
    public $schoolclassesid = '';


public function indexschoolclass()
{
    $schoolclassesid = request()->schoolclasses;

    $schoolclass = schoolclasses::find($schoolclassesid);

    $schoolsubject = Subjects::where('schoolclasses_id', $schoolclassesid)
        ->where('grade_type_id', $schoolclass->grade_type_id)
        ->get();




    return view('livewire.schoolclass.schoolclass', [
        'schoolclasses' => $schoolclass,
        'schoolsubject' => $schoolsubject,

    ]);
}

    /**
     * Group students by gender safely.
     *
     * @param object $row
     * @return string
     */
    protected function groupByGender($row)
    {
        return strtolower(trim($row->gender ?? 'unknown'));
    }


    public function mount() {}

public function deleteAll()
{
   $request =request();



   $validate = $request->validate(
    [

        'id'=>'required',
    ]

);

 $delete= students::where('schoolclasses_id', $request->id)->delete();
 if ($delete) {
    $redisKey = "students_data_" . $request->id;

     $redisKey =   cache::forget($redisKey);
    // dd($redisKey);
    return back();
 }

}






    public function importStudents()

    {

        $request = request();
        request()->validate(
            [
                'students_file' => 'required|file|mimes:xlsx,csv,txt',
                'schoolclasses_id' => 'required|exists:schoolclasses,id',
                // 'gender' => 'required|in:Male,Female,Other',
                'schools_id' => 'required|exists:schoolclasses,schools_id'
            ]
        );


        $file = $request->file('students_file');

        // Store temporarily (in storage/app/temp)
        $importstudents = $file->store('temp');

        // sending data to studentimportclass



        $schoolclassesid =$request->schoolclasses_id;

        $redisKey = "students_data_" . $schoolclassesid;
        try {
            $excel =   Excel::import(new importstudents(
                $request['schoolclasses_id'],
                $request['schools_id'],

            ), $importstudents);



            Cache::forget( $redisKey);
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();

            $messages = [];

            foreach ($failures as $failure) {
                $messages[] = "Row {$failure->row()}: {$failure->errors()[0]}";
            }

            session()->flash('success', implode("<br>", $messages));
            \Storage::delete($importstudents);
            Cache::forget( $redisKey);
            return  back();
        }


        session()->flash('success', 'Students imported successfully.');

            Cache::forget( $redisKey);
        \Storage::delete($importstudents);


        return  back();
    }



    public function render()
    {
        return view('livewire.schoolclass.schoolclass');
    }
}
