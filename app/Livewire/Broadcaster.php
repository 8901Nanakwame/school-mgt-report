<?php

namespace App\Livewire;

use App\Events\Testchannels;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Broadcaster extends Component
{

    public function broadcastMe()
    {
         broadcast(new Testchannels( Auth::user()->first_name , '', Auth::user()->id));


    }

    public function render()
    {
        return view('livewire.broadcaster');
    }
}
