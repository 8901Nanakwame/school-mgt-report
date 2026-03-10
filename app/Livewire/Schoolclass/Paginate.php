<?php

namespace App\Livewire\Schoolclass;

use App\Models\schoolclasses;
use App\Models\students;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Livewire\Attributes\Validate;
use Symfony\Contracts\Service\Attribute\Required;

use function Clue\StreamFilter\fun;

class Paginate extends Component
{



    public $showModal = false;

    // #[Validate('required') ]
    public $attendance ;
    public $interest ;
    public $conduct ;

    public $attitude;
    public $promoted;
    public $teacher_remarks;

    protected $rules = [
        'attendance' => 'required|string',
        'interest' => 'nullable|string',
        'conduct' => 'nullable|string',
        'attitude' => ' nullable|string',
        'promoted' => 'nullable|string',
        'teacher_remarks' => 'nullable|string',
    ];
    public $schoolclasses_id;

    




    public function detailsStudent($student_id)
    {
        
        // dd( request()->all());
        $this->validate();
        
        // dd('uj');

        // Save to database later (optional)
        students::find($student_id)->update([
            'attendance' => $this->attendance,
            'interest' => $this->interest,
            'conduct' => $this->conduct,
            'attitude' => $this->attitude,
            'promoted' => $this->promoted,
            'teacher_remarks' => $this->teacher_remarks,
        ]);
        // dd($student_id);

        $this->reset(['attendance', 'interest', 'conduct', 'attitude', 'promoted', 'teacher_remarks']);

        $cacheKey = 'students_data_' . $this->schoolclasses_id;
        cache::forget($cacheKey);
        // session()->flash('sucess','Details records saved');
  
        return redirect(request()->header('referer'))->with('success', 'details record saved successfully');
    }


    public function deleteStudent($student_id)
    {
        //        dd($student_id);
        $delete = Students::find($student_id);

        if ($delete) {
            // Authorize user can delete...
            // auth()->user()->can('update', $delete);
            $cacheKey = 'student_' . $this->schoolclasses_id;

            $delete->delete();
            Cache::forget($cacheKey);
            return redirect(request()->header('referer'))->with('success', 'Student deleted successfully');
        }

        // Handle the case where the student is not found
        // return back();
    }
    public function deleteAllStudent($student_id)
    {

        $delete = Students::where('schoolclasses_id', $student_id);

        //        dd($delete);

        if ($delete) {
            // Authorize user can delete...
            // auth()->user()->can('update', $delete);
            $cacheKey = 'students_data_' . $this->schoolclasses_id;

            $delete->delete();
            Cache::forget($cacheKey);
            return redirect(request()->header('referer'))->with('success', 'Student deleted successfully');
        }

        // Handle the case where the student is not found
        // return back();
    }

    public function render()
    {
        $cacheKey = 'students_data_' . $this->schoolclasses_id;

        // Cache plain collection
        $studentsCollection = Cache::remember($cacheKey, now()->addHours(2), function () {
            return students::where('schoolclasses_id', $this->schoolclasses_id)
                ->select('first_name', 'last_name', 'other_name', 'gender', 'id', 'attendance', 'conduct', 'interest', 'attitude', 'teacher_remarks')
                ->orderBy('gender')
                ->orderBy('last_name')
                ->get();
        });

        // dd($studentsCollection);
        // Paginate manually from cached data
        $page = request()->get('page',1);
        $perPage = 50;

        $students = new LengthAwarePaginator(
            $studentsCollection->forPage($page, $perPage),
            $studentsCollection->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );  

      
        return view('livewire.schoolclass.paginate', compact('students'));
    }
}
