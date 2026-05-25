<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendMagicLinkMail extends Mailable
{
    use Queueable, SerializesModels;

        public $loginLink;
    public function __construct($loginLink)
     {
        $this->loginLink = $loginLink;
    }



    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Send Magic Link Mail',
        );
    }


    public function content(): Content
    {
        return new Content(
            view: 'emails.passwordless-Login',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
