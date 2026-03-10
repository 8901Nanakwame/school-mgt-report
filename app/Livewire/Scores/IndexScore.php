<?php

namespace App\Livewire\Scores;

use App\Models\schoolclasses;
use App\Models\scores;
use App\Models\students;
use App\Models\Subjects;
use Dom\HTMLElement;
use http\Env\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\HtmlString;
use League\CommonMark\Util\HtmlElement as UtilHtmlElement;
use Livewire\Component;

use Livewire\WithPagination;

class IndexScore extends Component
{
    public $score;

    public $students;

    public $subjectsname;

    public $schoolsubject;
    public $schoolclasses;
    public $subject;

    /**
     * @var schoolclasses|\Illuminate\Database\Eloquent\Collection|mixed|null
     */

    public function mount()
    {
        $request = request()->all();
        try {
            //code...
            $schools_id = auth()->user()->schools->id;
        } catch (\Throwable $th) {
            $schools_id = auth()->user()->teachers->first();
            $schools_id = $schools_id->schools->id;
        }

        $this->subjects = $request["subject"];
        $schoolclasses_id = $request["schoolclass"];

        $this->schoolclasses = schoolclasses::find($schoolclasses_id);
        $this->subjectsname = subjects::find($this->subjects);
        $this->schoolsubject = subjects::where("schools_id", $schools_id)
            ->where("grade_type_id", $this->schoolclasses->grade_type_id)
            ->get();

        //    dump($this ->schoolclasses);

        $students = students::where("schools_id", $schools_id)
            ->where("schoolclasses_id", $schoolclasses_id)
            ->get();

        foreach ($students as $student) {
            //     dump($student->id);
            //     dump($this->subjects);
            //     dump($student->id);
            $createsubject = scores::updateOrCreate([
                "students_id" => $student->id,
                "subjects_id" => $this->subjects,
            ]);
        }

        /* $student;
        $this->score =scores::where( 'subjects_id', $subjects)->get();


foreach($students as $student){


    $students = DB::table('scores')
        ->join('students', 'students.id', '=', 'scores.students_id')
        ->where('scores.subjects_id', $subjects)
        ->where('students.schoolclasses_id', $schoolclasses_id)
        ->select('scores.*', 'students.first_name', 'students.last_name', 'students.other_name')
        ->get()
//        ->paginate(12)
    ;
    }*

        //    return view('livewire.scores.index-score',['students'=>$students]);
        //dd($students);

        //dd($students);
    }

    //
    public function updateScore($id, $field, $value)
    {
        $student = scores::where("students_id", $id)->first();

        if (
            $student &&
            in_array($field, ["class_score", "exams_score"], true)
        ) {
            $student->{$field} = $value;

            $student->save();

            // Tell the browser which row was updated
            $this->dispatch("score-updated", id: $id);
        }
    }

    public function render()
    {
        /*
        $schoolclasses_id =$this ->schoolclasses->id;


        $students  =students::where('schools_id', $this ->schoolclasses->schools_id)
                    ->where('schoolclasses_id',$schoolclasses_id)->get();
                $this->score =scores::where( 'subjects_id', $this->subjects)->get();


        foreach($students as $student){


            $students = DB::table('scores')
                ->join('students', 'students.id', '=', 'scores.students_id')
                ->where('scores.subjects_id', $this->subjects)
                ->where('students.schoolclasses_id', $schoolclasses_id)
                ->select('scores.*', 'students.first_name', 'students.last_name', 'students.other_name')
                ->get()
        //        ->paginate(12)
            ;
            }*/

        //        dd($students);
        return view("livewire.scores.index-score");
    }
}
