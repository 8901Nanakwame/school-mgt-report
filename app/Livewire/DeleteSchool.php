<?php

namespace App\Livewire;

use App\Models\schools;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Component;


class DeleteSchool extends Component
{

    public $delete = '';
    public $oldlogo = '';



    public function mount()
    {

try {
    //code...
    Auth::user()->schools->id ;
        # code...
        $school_id = Auth::user()->schools->id;

        $this->delete = $school_id;
} catch (\Throwable $th) {
    //throw $th;
}



    }
    public function deleteSchool()
    {


        $school = Auth::user()->schools;
        $this->oldlogo = $school->logo;


        // deleting of files


        if ($this->oldlogo) {
            $oldLogoPath1 =  str::remove('logos/', $this->oldlogo);

            $oldLogoPath = storage_path('app\public\logos\\') . $oldLogoPath1;



            if (file_exists($oldLogoPath)) {

                unlink($oldLogoPath);
            }
        }
        if ($school->delete()){

        session()->flash('success', 'school >successfully deleted  ');
        }





        return redirect()->route('schools.info');
    }

    public function render()
    {
        return view('livewire.schools.delete-school');
    }
}
