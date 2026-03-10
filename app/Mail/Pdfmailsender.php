<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;

class Pdfmailsender extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public $user, public $filepath)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'download PDF file',

        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.pdfmailsender',
            with:[
                'filename'=>$this->filepath
            ]
        );
    }

    public function attachments(): array
    {
        if (!$this->filepath || !file_exists($this->filepath)) {
            logger()->error("Invalid PDF path in Pdfmailsender", [
                'filepath' => $this->filepath
            ]);
            return [];
        }

        return [
            Attachment::fromPath($this->filepath)
        ];
    }
}
