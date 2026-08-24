<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CareerApplicationMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $application;
    public string $cvPath;
    public string $cvName;

    public function __construct(
        array $application,
        string $cvPath,
        string $cvName
    ) {
        $this->application = $application;
        $this->cvPath = $cvPath;
        $this->cvName = $cvName;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(
                config('mail.from.address'),
                config('mail.from.name')
            ),
            replyTo: [
                new Address(
                    $this->application['email'],
                    $this->application['name']
                ),
            ],
            subject: 'New Career Application - ' . $this->application['position'],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.career-application',
        );
    }

    public function attachments(): array
    {
        return [
            \Illuminate\Mail\Mailables\Attachment::fromPath(
                $this->cvPath
            )
                ->as($this->cvName)
                ->withMime('application/pdf'),
        ];
    }
}