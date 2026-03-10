<?php

namespace App\Livewire\Grade;

use App\Jobs\CreateGradeMarkJob;
use App\Models\grade_marks;
use App\Models\grade_type;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;
use Livewire\Component;

class IndexGradeMarks extends Component
{
    /** @var array<string, array<string, int>>  [scaleId => [letter => minMark]] */
    public array $grades = [];

    /** @var \Illuminate\Database\Eloquent\Collection */
    public $gradeMarks;

    public function mount()
    {
        $this->loadGradeScale();
    }

    /** Load the scale (or create it) */
    protected function loadGradeScale(): void
    {
        $school = $this->getSchool();

        $grade_type_id = [1,2,3];


        // Fetch from DB
        $this->gradeMarks = grade_marks::where('schools_id', $school->id)
                    ->whereIn('grade_type_id', $grade_type_id)
                    ->get();

        // Store in Redis
        $redisKey = "school:{$school->id}:grade_marks";
        $serialized = $this->gradeMarks->toJson();
        cache::set($redisKey, $serialized);

        if ($this->gradeMarks->isEmpty()) {
            // Create default scale via queued job

            $jhs = [
                'grade_type_id' => 1,
                'max'           => 100,
                'schools_id'    => $school->id,
                'remarks'       => [
                    'A' => 'Excellent',
                    'B' => 'Very Good',
                    'C' => 'Good',
                    'D' => 'Credit',
                    'E' => 'Pass',
                    'F' => 'Fail',
                ],
                'scores_marks'  => [
                    'A' => 70,
                    'B' => 60,
                    'C' => 50,
                    'D' => 45,
                    'E' => 40,
                    'F' => 0,
                ],
            ];


            $upper_primary = [
                'grade_type_id' => 2,
                'max'           => 100,
                'schools_id'    => $school->id,
                'remarks'       => [
                    'A' => 'Excellent',
                    'B' => 'Very Good',
                    'C' => 'Good',
                    'D' => 'Credit',
                    'E' => 'Pass',
                    'F' => 'Fail',
                ],
                'scores_marks'  => [
                    'A' => 70,
                    'B' => 60,
                    'C' => 50,
                    'D' => 45,
                    'E' => 40,
                    'F' => 0,
                ],
            ];
            $lower_primary = [
                'grade_type_id' => 3,
                'max'           => 100,
                'schools_id'    => $school->id,
                'remarks'       => [
                    'A' => 'Excellent',
                    'B' => 'Very Good',
                    'C' => 'Good',
                    'D' => 'Credit',
                    'E' => 'Pass',
                    'F' => 'Fail',
                ],
                'scores_marks'  => [
                    'A' => 70,
                    'B' => 60,
                    'C' => 50,
                    'D' => 45,
                    'E' => 40,
                    'F' => 0,
                ],
            ];




            CreateGradeMarkJob::dispatchSync($jhs,$upper_primary,$lower_primary); // sync for demo, use async in prod

            // Reload after job
            $this->gradeMarks = grade_marks::where('schools_id', $school->id)
                ->where('grade_type_id', 1)
                ->get();
        }

// Get from Redis
$redisData = Cache::get($redisKey);

if ($redisData) {
    $this->gradeMarks = collect(json_decode($redisData, true))
        ->map(fn($item) => (object) $item);

       
}

// Convert models to array for view
foreach ($this->gradeMarks as $scale) {
    $this->grades[$scale->id] = (array) $scale->scores_marks;
}


    }

    /** Get the school the user belongs to */
    protected function getSchool()
    {
        $user = Auth::user();

        if ($user->hasRole('teacher')) {
            return $user->teachers->first()->schools;
        }

        // Admin / other roles → direct school relation
        return $user->schools;
    }

    /** Validation rules */
    protected function rules()
    {
        $rules = [];
        foreach ($this->grades as $scaleId => $marks) {
            foreach ($marks as $letter => $value) {
                $rules["grades.{$scaleId}.{$letter}"] = [
                    'required',
                    'integer',
                    'min:0',
                    "max:{$this->gradeMarks->find($scaleId)->max}",
                ];
            }
        }
        return $rules;
    }

    /** Livewire hook – runs after any bound property changes */
    public function updatedGrades($value, $key)
    {
        // $key = "scaleId.letter"
        [$scaleId, $letter] = explode('.', $key);
        $this->grades[$scaleId][$letter] = (int) $value;
    }

    /** Submit handler */
    public function indexForm()
    {
        $this->validate();

        // ---- SERVER-SIDE CONFLICT CHECK ----
        foreach ($this->gradeMarks as $scale) {
            $marks = collect($this->grades[$scale->id])->sortDesc()->values();

            for ($i = 1; $i < $marks->count(); $i++) {
                if ($marks[$i] >= $marks[$i - 1]) {
                    $this->addError('grades', "Conflict: Grade {$marks[$i]} overlaps with higher grade in scale {$scale->id}");
                    return;
                }
            }
        }

        // ---- SAVE TO DB ----
        foreach ($this->grades as $scaleId => $marks) {
            $scale = $this->gradeMarks->find($scaleId);
            $scale->update([
                'scores_marks' => $marks,
            ]);
        }

        session()->flash('message', 'Grade scales saved successfully!');
    }

    public function render()
    {
        return view('livewire.grade.index-grade-marks', [
            'gradeMarks' => $this->gradeMarks,
        ]);
    }
}