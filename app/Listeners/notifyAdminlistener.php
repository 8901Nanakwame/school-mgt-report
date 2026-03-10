<?php

namespace App\Listeners;

use App\Events\notifyAdmin;
use App\Mail\notifyAdminMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Log\Logger;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class notifyAdminlistener implements ShouldQueue
{
    /**
     * Create the event listener.
     */


     public $delay = 3;

    public function __construct()
    {
        //
    }



    
    public function handle(notifyAdmin $event): void
    {
        //
       $user = $event->data ;

         
        Mail::to('admin@mail.com')-> queue( new notifyAdminMail($user));

        
    }
}
