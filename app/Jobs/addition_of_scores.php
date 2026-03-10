<?php

namespace App\Jobs;

use App\Models\scores;
use App\Models\students;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class addition_of_scores implements ShouldQueue
{
    use Queueable;

    public int $studentId;
    public int $subjectId;
    public int $classId;

    public function __construct($studentId,  $classId ,$subjectId)
    {
        $this->studentId = $studentId;
        $this->subjectId = $subjectId;
        $this->classId   = $classId;

    }

    public function handle(): void
    {
        // 1️⃣ Calculate TOTAL SCORE for the student
        $total = DB::table('scores')
            ->where('students_id', $this->studentId)
            ->sum('total_scores');

        students::where('id', $this->studentId)
            ->update(['total_scores' => $total]);


        // 2️⃣ SUBJECT POSITION for all students in this subject
        $scores = DB::table('scores')
            ->select('id', 'students_id', 'total_scores',
                DB::raw('DENSE_RANK() OVER (ORDER BY total_scores DESC) AS position')
            )
            ->where('subjects_id', $this->subjectId)
            ->orderBy('total_scores', 'desc')
            ->get();
        logger()->info(json_encode($scores));
        foreach ($scores as $row) {
            DB::table('scores')
                ->where('id', $row->id)
                ->update(['position' => $row->position]);
        }


        // 3️⃣ CLASS POSITION (overall rank in class)
        $rank = DB::table('students')
            ->select('id', 'total_scores',
                DB::raw('DENSE_RANK() OVER (ORDER BY total_scores DESC) AS position')
            )
            ->where('schoolclasses_id', $this->classId)
            ->orderBy('total_scores', 'desc')
            ->get();

        foreach ($rank as $row) {
            logger()->info($row->position);
            DB::table('students')
                ->where('id', $row->id)
                ->update(['position' => $row->position]);
        }

        logger()->info("Ranking updated for student {$this->studentId}");
    }
}
