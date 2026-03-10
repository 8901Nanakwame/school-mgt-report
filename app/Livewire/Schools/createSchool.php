<?php

namespace App\Livewire\Schools;

use App\Models\Schools;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class CreateSchool extends Component
{
    use WithFileUploads;

    #[Validate('required|string|min:3|max:255')]
    public string $name = '';
    #[Validate('required|string|min:3|max:255')]
    public string $type = '';

    #[Validate('required|image|mimes:jpeg,png,jpg,gif|max:2048')]
    public ?TemporaryUploadedFile $logo = null;

    #[Validate('required|string|min:3|max:255')]
    public string $location = '';

    /**
     * Handle form submission and create a new school record.
     */
    public function createSchool(): void
    {
        $this->validate();

        

        $userId = Auth::id();

        $logoPath = null;

        if ($this->logo) {
            $fileName = Str::slug($this->name) . '-' . uniqid() . '.' . $this->logo->getClientOriginalExtension();
            $logoPath = $this->logo->storeAs('logos', $fileName, 'public');
        }

        Schools::create([
            'user_id' => $userId,
            'name' => $this->name,
            'location' => $this->location,
            'logo' => $logoPath,
            'type' => $this->type,
        ]);

        $this->reset(['name', 'location', 'logo', 'type']);

        session()->flash('message', 'School created successfully!');

        // Redirect to a more relevant route, like the list of schools
        $this->redirect(route('schools.info'), navigate: true);
    }

    public function render()
    {
        return view('livewire.schools.create-school');
    }
}
