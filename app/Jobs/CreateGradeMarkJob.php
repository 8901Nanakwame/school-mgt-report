<?php

namespace App\Jobs;

use App\Models\grade_marks;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CreateGradeMarkJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $jhs;
    public $upper_primary;
    public $lower_primary;

    public function __construct( $jhs,$upper_primary,$lower_primary)
    {
        $this->jhs = $jhs;
        $this->upper_primary = $upper_primary;
        $this->lower_primary = $lower_primary;
        
        
//  dd($this->data);
      
    }

    public function handle(): void
    {
    //  logger('this is a try teat',$this->data);
       $create = grade_marks::updateOrCreate($this->jhs);
       $create = grade_marks::updateOrCreate($this->upper_primary);
       $create = grade_marks::updateOrCreate($this->lower_primary);
        $create->save();
    }
}
