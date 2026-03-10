<?php

namespace App\Jobs;

use App\Events\gradeMasksEvent;
use App\Events\PdfProgress;
use App\Events\Testchannels;
use App\Livewire\Scores\Masterscore;
use App\Mail\notifyAdminMail;
use App\Mail\Pdfmailsender;
use App\Models\grade_marks;
use App\Models\schoolclasses;
use App\Models\scores;
use App\Models\students;
use App\Models\Subjects;
use App\Models\User;
use App\Notifications\EmailSentNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Spatie\LaravelPdf\Facades\Pdf;
use Spatie\LaravelPdf\Enums\Format;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Illuminate\Support\Facades\Mail;

class generatePDF implements ShouldQueue
{
    use Queueable;

    public $schoolclassesId;
    public $user;

    public function __construct($schoolclassesId, User  $user)
    {
                $this->user = $user;

        $this->schoolclassesId = $schoolclassesId;

    }

    public function handle(): void
    {
            logger()->info($this->user->id.'  hello' );


    $schoolClassId = $this->schoolclassesId;

    $schoolclasses = schoolclasses::find($schoolClassId);

    if (!$schoolclasses) {
        logger()->error("Class not found: " . $schoolClassId);
        return;
    }

    // Get Scores
    $studentsRaw = scores::join('students', 'scores.students_id', '=', 'students.id')
        ->join('subjects', 'scores.subjects_id', '=', 'subjects.id')
        ->where('students.schoolclasses_id', $schoolClassId)
        ->select(
            'students.id as students_id',
            'students.first_name',
            'students.last_name',
            'students.position',
            'subjects.id as subjects_id',
            'subjects.name as subject_name',
            'scores.exams_score',
            'scores.class_score'
        )
        ->orderBy('students.last_name')
        ->get();

    // Group by student
    $grouped = $studentsRaw
        ->groupBy('students_id')
        ->map(function (Collection $rows) {
            $s = $rows->first();
            return [
                'students_id' => $s->students_id,
                'first_name'  => $s->first_name,
                'last_name'   => $s->last_name,
                'position'    => $s->position,
                'total_scores'    => $s->total_scores,

                'subjects'    => $rows->map(fn($r) => [
                    'subjects_id' => $r->subjects_id,
                    'name'        => $r->subject_name,
                    'exams_score' => $r->exams_score,
                    'class_score' => $r->class_score,
                ])->values(),
            ];
        })
        ->values();

    // Get Grade Marks
    $grade_type_id = $schoolclasses->grade_type_id;

    $gradeMarks = grade_marks::where('schools_id', operator: $schoolclasses->schools_id)
        ->where('grade_type_id', $grade_type_id)
        ->first();


    // Get subjects
    $schoolsubject = Subjects::where('schoolclasses_id', $schoolClassId)->get();

    // Generate PDF
    // $path = storage_path('app/public/reports/'.urlencode($schoolclasses ->schools->name.'.pdf'));
    $path = storage_path('app/public/reports/'.$schoolclasses ->schools->name.' ' .$schoolclasses->name. '.pdf');
//dd($path);
    $pdfLoad=  Pdf::view('livewire.scores.masterscore', [
        'gradeMarks'    => $gradeMarks,
        'students'      => $grouped,
        'schoolclasses' => $schoolclasses,
        'schoolsubject' => $schoolsubject,
    ])
        ->format(Format::A4)
        ->withBrowsershot(function ($shot) {
            $shot->timeout(120) // 120s PHP timeout
            ->setOption('protocolTimeout', 120000) // 120s Puppeteer protocol timeout
            ->noSandbox()
                ->setChromePath('C:\Program Files\Google\Chrome\Application\chrome.exe') // adjust if needed
                ->addChromiumArguments([
                    '--disable-gpu',
                    '--no-sandbox',
                    '--disable-dev-shm-usage',
                    '--disable-setuid-sandbox',
                    '--disable-web-security',
                ]);
        })
        ->save($path);

// dump( 'hello'. $path);

// $relativePath = str_replace(storage_path('app/public'), '', $path);

// $path = asset('storage' . $relativePath);


//
logger()->info('llllllllllllllllll'.$this->user->id);
// dd($path);
// new Pdfmailsender( $this->email , $path);
// Mail::to($this->user->email)->queue(new Pdfmailsender($this->user->email, ($path)));


//  $this->user->notify(new EmailSentNotification( $this->user->id, 'PDf have been sent to your email'));

    broadcast(new Testchannels( $schoolclasses->name. '.pdf' ,
        $path,
        $this->user->id));
//   event(new PdfProgress($path));

     logger()->info("PDF generated and saved to: " . $path);

//            download($path);


}
}
