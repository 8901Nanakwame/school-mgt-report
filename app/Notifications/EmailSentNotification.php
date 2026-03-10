<?php

namespace App\Notifications;


use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EmailSentNotification extends Notification implements ShouldBroadcast
{
  use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new notification instance.
     */
    public $userId;
    public $message;

    public function __construct($userId, $message)
    {
        $this->userId = $userId;
      $this->message = $message;
    }


    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */

    
    public function toDatabase($notifiable)
    {
        return [
            'message' => 'Your PDF email has been sent!',
        ];
    }
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
        ->line('The introduction to the notification.')
        ->action('Notification Action', url('/'))
        ->line('Thank you for using our application!');
    }
    
    /**
     * Get the array representation of the notification.
    *
    * @return array<string, mixed>
    */
    
    
  public function broadcastOn()
  {
      return ['my-channel'];
  }

  public function broadcastAs()
  {
      return 'my-event';
  }

    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
