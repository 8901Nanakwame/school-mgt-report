<?php

namespace App\Livewire\Scores;

use App\Jobs\addition_of_scores;
use App\Models\schoolclasses;
use App\Models\scores;
use App\Models\students;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class PaginateScores extends Component
{


    public $schools_id;
    public $schoolclasses;
    public int $subject;


    public function updateScore($id, $field, $value)
    {


        $student = Scores::find($id);


        if ($student && in_array($field, ['class_score', 'exams_score'], true)) {
            $student->{$field} = $value;
            $cal = $field == 'class_score' ? $student->exams_score : $student->class_score;
            $cal = intval($cal) + $value;

            $student->update(['total_scores' => $cal]);
            $student->save();
            addition_of_scores::dispatch($student->students_id, $this->schoolclasses, $student->subjects_id);
            $this->dispatch('score-updated', id: $id);

        }


    }


    public function render()
    {


        $schoolclasses_id = schoolclasses::find($this->schoolclasses);;


        $students = DB::table('scores')
            ->join('students', 'students.id', '=', 'scores.students_id')
            ->where('scores.subjects_id', $this->subject)
            ->where('students.schoolclasses_id', $schoolclasses_id->id)
            ->orderBy('students.last_name', 'asc')
            ->select('scores.*', 'students.first_name', 'students.last_name', 'students.other_name', 'students.gender')
            ->paginate(100);


        return view('livewire.scores.paginate-scores', compact('students'));
    }
}
