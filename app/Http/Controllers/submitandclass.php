<?php
// app/Http/Controllers/SubjectController.php
namespace App\Http\Controllers;

use App\Models\schoolclasses;
use Illuminate\Http\Request;
use App\Models\Subjects;
use Illuminate\Validation\Rule;

class submitandclass extends Controller
{



    // public function index() {
    // dd('help');
    // }


    public function createsubject(Request $request)
    {
        $user = auth()->user();


        try {
            //code...
            $schoolId = $user->schools->id;
        } catch (\Throwable $th) {
            //throw $th;
            $schoolId = $user->teachers()->first();
            $schoolId = $schoolId?->schoolS->id;
        }


        // Validate
        $validate =    $request->validate([
            'schoolclasses_id' => 'nullable|string',
            'subjects' => 'required|array|min:1',
            'grade_type' =>  'required',
            'subjects.*' => [
                'required',
                'string',
                'max:255',
                'distinct',
                Rule::unique('subjects', 'name')->where(function ($query) use ($schoolId) {
                    return $query->where('schools_id', $schoolId);
                }),
            ],
        ], [
            'subjects.required' => 'You must enter at least one subject.',
            'subjects.array' => 'Subjects must be sent as an array.',
            'subjects.*.required' => 'Each subject name is required.',
            'subjects.*.string' => 'Each subject must be a valid string.',
            'subjects.*.distinct' => 'Duplicate subjects in the form are not allowed.',
            'subjects.*.unique' => 'This subject already exists for this school.',
        ]);

        $schoolclasses_id = null;
        if (request()->has('schoolclasses_id')) {
            $schoolclasses_id = request('schoolclasses_id');
        }
        foreach ($request->subjects as $name) {
            Subjects::updateOrCreate([
                'name' => $name,
                'schoolclasses_id' => $schoolclasses_id ?? null,
                'schools_id' => $schoolId,
                'grade_type_id' => $validate['grade_type'],
            ]);
        }

        return redirect()->back()->with('success', 'Subjects saved successfully.');
    }



    public function createclass(Request $request)
    {

        $validqte =     $request->validate([
            'grade_type' => 'required|string|bail',
            'createclass' => 'required|array|min:1',
            'createclass.*' => [
                'required',
                'string',
                'max:255',
                'distinct',
                Rule::unique('schoolclasses', 'name')->where(function ($query) {
                    return $query->where('schools_id', auth()->user()->schools->id);
                }),
            ],
        ], [
            'createclass.required' => 'You must enter at least one class.',
            'createclass.array' => 'Classes must be sent as an array.',
            'createclass.*.required' => 'Each class name is required.',
            'createclass.*.string' => 'Each class must be a valid string.',
            'createclass.*.distinct' => 'Duplicate classes in the form are not allowed.',
            'createclass.*.unique' => 'This class already exists for this school.',
        ]);


        // dd($validqte['grade_type']);

        $subjects = $request->input('createclass', []);

        foreach ($subjects as $name) {
            if (!empty($name)) {



                schoolclasses::create([
                    'name' => $name,
                    'schools_id' => auth()->user()->schools->id,
                    'grade_type_id' => $validqte['grade_type'],
                ]);
            }
        }

        return redirect()->to(route('subject'))->with('success', 'Class saved successfully.');
    }


    public function deleteclass($schoolclasses_id)
    {
        $delete = schoolClasses::find($schoolclasses_id);

        if ($delete) {
            // Authorize user can delete...
            // auth()->user()->can('update', $delete);

            $delete->delete();
            return redirect()->to(route('subject'))->with('success', 'Class deleted successfully');
        }

        // Handle the case where the student is not found
        return redirect(request()->header('referer'))->with('error', 'Class not found');
    }

    public function deletesubject(request $request)
    {
        $subjectsid =        subjects::find($request->subjects);

        $subjectsid->delete();
        return redirect()->to(route('subject'))->with('success', 'Subjects deleted successfully.');
    }
}
