<?php

namespace App\Listeners;

use App\Events\gradeMasksEvent;
use App\Models\schoolclasses;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class gradeMasksListener
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(gradeMasksEvent $event): void
    {
        foreach ($event->data as $key => $value) {
            # code...
    
            schoolclasses::create([
                'teachers_id' => $value['teachers_id'],
                'grade_type_id' => $value['grade_type_id'],
                'schools_id' => $value['schools_id'],
                'name' => $value['name'],
            ]);
        }
        //
        logger("Grade Masks Event Triggered for Grade Type ID: ");
    }
}
