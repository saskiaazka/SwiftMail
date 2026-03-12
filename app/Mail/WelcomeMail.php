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

    public string $emailSubject;
    public string $body;
    public string $senderName;
    public ?string $attachmentPath;
    public ?string $attachmentName;

    public function __construct(
        string $subject,
        string $body,
        string $senderName      = '',
        ?string $attachmentPath = null,
        ?string $attachmentName = null,
    ) {
        $this->emailSubject   = $subject;
        $this->body           = $body;
        $this->senderName     = $senderName;
        $this->attachmentPath = $attachmentPath;
        $this->attachmentName = $attachmentName;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->emailSubject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.WelcomeMail',
            with: [
                'body'       => $this->body,
                'subject'    => $this->emailSubject,
                'senderName' => $this->senderName,
            ],
        );
    }

    public function attachments(): array
    {
        if ($this->attachmentPath && file_exists($this->attachmentPath)) {
            return [
                Attachment::fromPath($this->attachmentPath)
                    ->as($this->attachmentName ?? 'attachment')
                    ->withMime(mime_content_type($this->attachmentPath)),
            ];
        }

        return [];
    }
}