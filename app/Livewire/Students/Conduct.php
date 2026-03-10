<?php

namespace App\Livewire\Students;

use Livewire\Component;

class Conduct extends Component
{
    public $showModal = false;

    public $attendance;
    public $interest;
    public $conduct;
    public $attitude;
    public $promoted;
    public $teacher_remarks;

    protected $rules = [
        'attendance' => 'nullable|string',
        'interest' => 'nullable|string',
        'conduct' => 'nullable|string',
        'attitude' => 'nullable|string',
        'promoted' => 'nullable|string',
        'teacher_remarks' => 'nullable|string',
    ];

    /**
     * Open Modal
     */
    public function openModal()
    {
        $this->showModal = true;
    }

    /**
     * Close Modal
     */
    public function closeModal()
    {
        $this->showModal = false;
    }

    /**
     * Submit form
     */
    public function save()
    {
        $this->validate();

        // Save to database later (optional)
        // StudentConduct::create([
        //     'attendance' => $this->attendance,
        //     'interest' => $this->interest,
        //     'conduct' => $this->conduct,
        //     'attitude' => $this->attitude,
        //     'promoted' => $this->promoted,
        //     'teacher_remarks' => $this->teacher_remarks,
        // ]);

        $this->reset(['attendance','interest','conduct','attitude','promoted','teacher_remarks']);

        $this->showModal = false;

        session()->flash('success', 'Conduct record saved successfully!');
    }

    public function render()
    {
        return view('livewire.students.conduct');
    }
}
