<?php

namespace App\Livewire\ReportCard;

use App\Charts\StudentChart;
use Illuminate\Pagination\PaginationState;
use Livewire\WithPagination;

use Livewire\Component;

class Indexreportcard extends Component
{

    public $studentsAll;
    


public $labels = ['Math', 'English', 'Science', 'ICT'];
    public $scores = [78, 85, 69, 90];



    public function render()
    {

   $students = $this->studentsAll->collect();
          $chart = new StudentChart();

        $chart->labels($this->labels);
        $chart->dataset('Scores', 'bar', $this->scores)
              ->options([
                  'borderWidth' => 2,
                  'backgroundColor' => ['#3490dc', '#38c172', '#ffed4a', '#e3342f'],
              ]);

        return view('livewire.report-card.indexreportcard',  
        ['chart' => $chart,
        'students' => $students
        
        ] );
    

    }
}
