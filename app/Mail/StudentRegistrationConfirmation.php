<?php

namespace App\Mail;

use App\Models\StudentRegistration;
use App\Services\PlatformSettings;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StudentRegistrationConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public StudentRegistration $registration,
        public string $emailSubject,
        public string $bodyText,
        public ?string $fromName = null,
        public ?string $fromAddress = null,
        public ?string $replyToAddress = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: filled($this->fromAddress)
                ? new Address((string) $this->fromAddress, (string) ($this->fromName ?? ''))
                : null,
            replyTo: filled($this->replyToAddress)
                ? [new Address((string) $this->replyToAddress)]
                : [],
            subject: $this->emailSubject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.student-registration-confirmation',
            with: [
                'registration' => $this->registration,
                'bodyText' => $this->bodyText,
                'platformName' => PlatformSettings::name(),
                'logoUrl' => PlatformSettings::logoUrl(),
                'contactEmail' => PlatformSettings::contactEmail(),
                'contactPhone' => PlatformSettings::contactPhone(),
            ],
        );
    }

    /**
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
