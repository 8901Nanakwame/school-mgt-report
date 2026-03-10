<?php

namespace App\Livewire\pdf;

use App\Models\grade_marks;
use App\Models\schoolclasses;
use App\Models\scores;
use App\Models\Subjects;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

use function Symfony\Component\Translation\t;

class PdfDownloader extends Component
{

    use WithPagination;


    protected $listeners = ['pdfReady'];
    public $name;

    public function pdfReady($data)
    {
       return response()->download  ($this->name = $data['path']  );

    }
    public function render()
    {
        
        return view('livewire.pdf.PdfDownloader');
    }
}
