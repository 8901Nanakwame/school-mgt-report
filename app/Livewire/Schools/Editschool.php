<?php

namespace App\Livewire\Schools;

use App\Models\Schools;
use Dotenv\Store\File\Paths;
use Illuminate\Foundation\Console\StorageUnlinkCommand;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\Volt\Compilers\PublicMethods;
use Livewire\WithFileUploads;
use WithFileUpload;

use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use PhpParser\Node\Expr\Exit_;

class Editschool extends Component
{
    use WithFileUploads;

    #[Validate('required|string')]
    public string $name;


    #[Validate('required|string')]
    public string $location;

    #[Validate('required|string')]
    public string $type;


    #[Validate('nullable|image|mimes:jpeg,png,jpg,gif|max:2048')]
    public ?TemporaryUploadedFile $logo = null;

    public $oldlogo;



    public function mount()
    {


        $school = Auth::user()->schools;


        if ($school) {
            $this->name = $school->name;
            $this->oldlogo = $school->logo;
            $this->type = $school->type;
            $this->location = $school->location;
        } else {
            session()->flash('error', 'No school found.');
        }
    }

    public function editschool()
    {



        $this->validate();



        $logoPath = null;


        if ($this->logo) {
            $fileName = Str::slug($this->name) . '-' . uniqid() . '.' . $this->logo->getClientOriginalExtension();
            $logoPath = $this->logo->storeAs('logos', $fileName, 'public');

            // Update the logo path to the stored path
            //delete old logo if exists
        }
        if ($this->oldlogo) {
            $oldLogoPath1 = str::remove('logos/', $this->oldlogo);

            $oldLogoPath = storage_path('app\public\logos\\') . $oldLogoPath1;



            if (file_exists($oldLogoPath)) {

                unlink($oldLogoPath);
            }
        }




        $school = Auth::user()->schools;



        $ipdated =    $school->update([
            'user_id' => Auth::id(),
            'name' => $this->name,
            'location' => $this->location,
            'logo' => $logoPath,
            'type' => $this->type
        ]);


        session()->flash('success', 'Updated successfully!');

        return redirect()->route('editSchool'); // Or your intended route
    }

    public function render()
    {
        return view('livewire.schools.editschool');
    }
}
