<?php

namespace App\Livewire\Scores;

use App\Exports\exportStudent;
use App\Jobs\generatePDF;
use App\Models\grade_marks;
use App\Models\schoolclasses;
use App\Models\scores;
use App\Models\students;
use App\Models\Subjects;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Excel;
use phpDocumentor\Reflection\Types\This;
use Spatie\LaravelPdf\Enums\Format;
use Spatie\LaravelPdf\Facades\Pdf;

use function Pest\Laravel\get;

class Masterscore extends Component
{
    use WithPagination;

    public $schoolsubject;

    public $schoolstudent;

    public $schools_id;

    public $schoolclasses_id = '';

    public $schoolclasses = '';

    public $students;

    public $groupedStudents; //

    public $gradeMarks; //

    public $paginated;

    public function user()
    {
        $user = Auth::user();

        if ($user->hasRole('teacher')) {
            // code...
            $user = $user->teachers->first();
        }

        return $user;
    }

    public function hello(){
        dd('hello');
    }
    public function indexschoolclass($schoolClassId = null)
    {
        $this->schoolclasses_id = $schoolClassId;

        try {
            // code...
            $schoolClassId = ($schoolClassId);
        } catch (\Throwable $th) {
            // throw $th;
            $schoolClassId = request()->schooolclasses;
            //    $this->schoolclasses = schoolclasses::find($schoolClassId);

        }

        // gradeMarks records

        $this->schoolclasses = schoolclasses::find($schoolClassId);
//        dd($this->schoolclasses ->schools->name);

        $grade_type_id = $this->schoolclasses['grade_type_id'];

        $this->gradeMarks = grade_marks::where('schools_id', $this->schoolclasses['schools_id'])
            ->where('grade_type_id', $grade_type_id)
            ->select(
                'schools_id',
                'max',
                'remarks',
                'scores_marks'
            )
            ->get()->first();

        // Fetch class

        // Fetch subjects for this class
        $this->schoolsubject = Subjects::where('schoolclasses_id', $schoolClassId)->get();

        // Get students with scores ed to subjects
        $students = scores::join('students', 'scores.students_id', '=', 'students.id')
            ->join('subjects', 'scores.subjects_id', '=', 'subjects.id')
            ->where('students.schoolclasses_id', $schoolClassId)

            ->select(
                'students.id as students_id',
                'students.first_name',
                'students.last_name',
                'students.attitude',
                'students.interest',
                'students.position',
                'students.conduct',
                'students.attendance',
                'students.teacher_remarks',
                'students.total_scores',
                'subjects.id as subjects_id',
                'subjects.name',
                'scores.exams_score',
                'scores.class_score'
            )
            ->get();

        // Group scores per student
        $this->groupedStudents = collect($students)
            ->groupBy('students_id')
            ->map(function ($items) {
                $first = $items->first();

                return [
                    'students_id' => $first->students_id,
                    'first_name' => $first->first_name,
                    'last_name' => $first->last_name,
                    'position' => $first->position,
                    'attendance' => $first->attendance,
                    'attitude' => $first->attitude,
                    'conduct' => $first->conduct,
                    'teacher_remarks' => $first->teacher_remarks,
                    'interest' => $first->interest,
                    'total_scores' => $first->total_scores,
                    'subjects' => $items->map(function ($row) {
                        return [
                            'subjects_id' => $row->subjects_id,
                            'name' => $row->name,
                            'exams_score' => $row->exams_score,
                            'class_score' => $row->class_score,
                        ];
                    })->values(),
                ];
            })->values();

        // dd($this->groupedStudents); // Debugging line, can be removed later

        $grouped = $this->groupedStudents->values();
        $page = request('page', 1);
        $perPage = 50;

        $pagedItems = $grouped->forPage($page, $perPage)->values();
        $paginated = new LengthAwarePaginator(
            $pagedItems,
            $grouped->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );




        return view('livewire.scores.masterscore', [
            'gradeMarks' => $this->gradeMarks,
            'students' => $paginated, // now you can use ->links()
            'schoolclasses' => $this->schoolclasses,
            'schoolsubject' => $this->schoolsubject,

        ]);

        // return $this->render();

    }

    public function generatePdf()
    {
        // Fetch subjects for this class

        $schoolClassId = request()->schooolclasses;

        generatePDF::dispatch(
           $schoolClassId,
           auth()->user()
        );



        return redirect()->to(route('downloadpdf'));

    }

    public function generateExcel(){

        PDF::VIEW('livewire.scores.masterscore', [
            'gradeMarks' => $this->gradeMarks,
            'students' => $this->paginated, // now you can use ->links()
            'schoolclasses' => $this->schoolclasses,
            'schoolsubject' => $this->schoolsubject,

        ])

            ->format(Format::A4)
            ->save(storage_path('/app/public/reports/exp1.pdf'));


         return response()->download(storage_path('/app/public/reports/exp1.pdf'));
    }


static function download($path){
dd($path);
    // return response()->download($path);
}



    public function render()
    {

        // dd($this->schoolclasses); // Debugging line, can be removed later
        return view(
            'livewire.scores.masterscore',
            [
                'schoolclasses' => $this->schoolclasses,
                'schoolsubject' => $this->schoolsubject,

            ]
        );
    }
}
