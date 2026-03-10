<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use phpDocumentor\Reflection\Types\This;

class Testchannels implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */


    public function __construct(
        public string $message = 'i am good',
        public string $path ='' ,
        public $user
    ) {
logger($this->user);
    }

    public function broadcastOn(): array
    {
        return [new PrivateChannel('pdfReturn.' . $this->user)];
    }

    public function broadcastWith(): array
    {
        return [
            'message' => $this->message,
            'path' => $this->path,

        ];
    }

    public function broadcastAs(): string
    {
        return 'Testchannels';
    }
}

