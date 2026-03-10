<?php

namespace App\Livewire\Subjects;

use App\Events\gradeMasksEvent;
use App\Jobs\CreateGradeMarkJob;
use App\Models\grade_type;
use App\Models\schoolClasses;
use App\Models\Subjects;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Indexsubject extends Component
{
    public $subjects = [''];

    public $schoolClasses = [''];

    public function addSubject()
    {
        $this->subjects[] = '';
    }

    public function removeSubject($index)
    {
        array_splice($this->subjects, $index, 1);
    }

    #[validate('required|string')]
    public $name = [''];

    /**
     * @var mixed|null
     */
    public mixed $schools_id;

    public function subjectForm()
    {

        return
            [
                'name' => $this->name,
                'schools_id' => $this->schools_id,
            ];
    }

    public function mount()
    {

        // try {
        //     //code...
        // } catch (\Throwable $th) {
        //     //throw $th;
        // }

        if (!$this->databaseJobs()) {

            $redisKey = "subject_data_".$this->schools_id;

            $redis = Cache::remember($redisKey, 120, function () {
                return $this->displayData();
            });
        }


    }


    public function displayData()
    {

        $grade_type = \DB::table('grade_types')->get();

        $this->schools_id = auth()->user()->schools->id;

        try {

            $this->subjects = subjects::where('schools_id', $this->schools_id)->get();
        } catch (\Throwable $th) {
        }

        try {

            $this->schoolClasses = schoolClasses::where('schools_id', $this->schools_id)->get();
        } catch (\Throwable $th) {
        }

        return [
            'subjects' => $this->subjects,
            'schoolClasses' => $this->schoolClasses,
            'schools_id' => $this->schools_id,
        ];
    }

    public function databaseJobs()
    {
        $checkData = $this->displayData();
        // dd($checkData);

        if ($checkData === null || empty($checkData['schoolClasses']) || (method_exists($checkData['schoolClasses'],
                    'isEmpty') && $checkData['schoolClasses']->isEmpty())) {
            $schoolId = $this->schools_id;

            $data = [];
            for ($i = 1; $i <= 9; $i++) {
                $data[] = [
                    'name' => "basic ".(10 - $i),
                    'schools_id' => $schoolId,
                    'teachers_id' => null,
                    'grade_type_id' => (int) ceil($i / 3),
                ];
            };

            gradeMasksEvent::dispatch($data);

            return $data;
        }
    }


    public function render()
    {

        return view(
            'livewire.subjects.indexsubject',
            [
                'grade_types' => $grade_type = \DB::table('grade_types')->get(),
            ]
        );
    }
}
