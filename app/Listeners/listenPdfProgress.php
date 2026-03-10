<?php

namespace App\Listeners;

use App\Events\PDFprogress;
use App\Livewire\Scores\Masterscore;
use App\Mail\notifyAdminMail;
use Illuminate\Support\Facades\Mail;

class listenPdfProgress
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
    public function handle(PDFprogress $event): void
    {
            //   Masterscore:: download($event->progress);

        // logger()->info('jj');
        // logger()->info($event->progress);
        // response()-> download($event->progress);
        // new notifyAdminMail($event->progress);
    }
}
