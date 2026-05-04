<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string  $emailSubject,
        public string  $emailBody,
        public ?string $senderName      = null,
        public ?string $attachmentPath  = null,
        public ?string $attachmentName  = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->emailSubject);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.WelcomeMail');
    }

    public function attachments(): array
    {
        if ($this->attachmentPath && file_exists($this->attachmentPath)) {
            $att = Attachment::fromPath($this->attachmentPath);
            if ($this->attachmentName) {
                $att = $att->as($this->attachmentName);
            }
            return [$att];
        }
        return [];
    }
}