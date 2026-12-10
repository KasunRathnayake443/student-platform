<?php

namespace App\Services;

use App\Mail\StudentRegistrationConfirmation;
use App\Models\PlatformSetting;
use App\Models\StudentRegistration;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class StudentRegistrationMailer
{
    public const DEFAULT_SUBJECT = 'We received your registration request';

    public const DEFAULT_BODY = "Hi {first_name},\n\n"
        ."Thank you for registering with {platform_name}! We have received your registration request and payment details for {name}.\n\n"
        ."Our team is reviewing your submission and will contact you soon at {email} or {phone}. No further action is needed right now.\n\n"
        .'Your reference: {reference}';

    public function __construct(
        private readonly StudentRegistrationMailTransport $transport
    ) {}

    public function isEnabled(): bool
    {
        $settings = PlatformSetting::query()->first();

        if ($settings === null) {
            return true;
        }

        return (bool) ($settings->registration_email_enabled ?? true);
    }

    public function isConfigured(): bool
    {
        return $this->transport->isConfigured();
    }

    public function sendConfirmation(StudentRegistration $registration): bool
    {
        if (! $this->isEnabled()) {
            return false;
        }

        return $this->send($registration, (string) $registration->email);
    }

    /**
     * Send a sample confirmation so super admins can verify their settings.
     */
    public function sendTest(string $recipient): bool
    {
        $sample = new StudentRegistration([
            'full_name' => 'Test Student',
            'institution' => 'Sample School',
            'grade' => 'Grade 6',
            'language' => 'English',
            'email' => $recipient,
            'phone' => '077 000 0000',
            'payment_method' => StudentRegistration::PAYMENT_BANK_TRANSFER,
            'payment_date' => now(),
            'transaction_reference' => 'TEST-001',
            'status' => StudentRegistration::STATUS_PENDING,
        ]);

        return $this->send($sample, $recipient);
    }

    public function send(StudentRegistration $registration, string $recipient): bool
    {
        $recipient = trim($recipient);

        if ($recipient === '' || filter_var($recipient, FILTER_VALIDATE_EMAIL) === false) {
            return false;
        }

        if (! $this->transport->isConfigured()) {
            Log::warning('Student registration email was not sent because the dedicated SMTP settings are incomplete.', [
                'registration_id' => $registration->getKey(),
            ]);

            return false;
        }

        $settings = PlatformSetting::query()->first();

        $subject = $this->applyPlaceholders(
            filled($settings?->registration_email_subject)
                ? (string) $settings->registration_email_subject
                : self::DEFAULT_SUBJECT,
            $registration,
        );

        $body = $this->applyPlaceholders(
            filled($settings?->registration_email_body)
                ? (string) $settings->registration_email_body
                : self::DEFAULT_BODY,
            $registration,
        );

        $fromName = filled($settings?->registration_email_from_name)
            ? (string) $settings->registration_email_from_name
            : PlatformSettings::name();

        $fromAddress = filled($settings?->registration_email_from_address)
            ? (string) $settings->registration_email_from_address
            : (string) ($settings?->contact_email ?? '');

        $replyTo = filled($settings?->registration_email_reply_to)
            ? (string) $settings->registration_email_reply_to
            : null;

        try {
            $mailer = $this->transport->configure($settings);

            Mail::mailer($mailer)
                ->to($recipient)
                ->send(new StudentRegistrationConfirmation(
                    registration: $registration,
                    emailSubject: $subject,
                    bodyText: $body,
                    fromName: $fromName,
                    fromAddress: $fromAddress !== '' ? $fromAddress : null,
                    replyToAddress: $replyTo,
                ));

            return true;
        } catch (Throwable $exception) {
            report($exception);

            Log::warning('Student registration confirmation email could not be sent.', [
                'registration_id' => $registration->getKey(),
                'email' => $recipient,
                'error' => $exception->getMessage(),
            ]);

            return false;
        }
    }

    public function applyPlaceholders(string $text, StudentRegistration $registration): string
    {
        $firstName = Str::of((string) $registration->full_name)->trim()->explode(' ')->first();

        return strtr($text, [
            '{name}' => (string) $registration->full_name,
            '{first_name}' => (string) $firstName,
            '{email}' => (string) $registration->email,
            '{phone}' => (string) $registration->phone,
            '{institution}' => (string) $registration->institution,
            '{grade}' => (string) $registration->grade,
            '{language}' => (string) $registration->language,
            '{reference}' => (string) $registration->transaction_reference,
            '{platform_name}' => PlatformSettings::name(),
        ]);
    }
}
