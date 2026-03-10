<?php
// app/Charts/StudentChart.php
namespace App\Charts;

use ConsoleTVs\Charts\Classes\Chartjs\Chart;

class StudentChart extends Chart
{
    public function __construct()
    {
        parent::__construct();

        $this->labels(['Math', 'English', 'Science', 'ICT'])
             ->dataset('Scores', 'bar', [78, 85, 69, 90]);
    }
}
