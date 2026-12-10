<?php

namespace App\Services;

use App\Models\PlatformSetting;
use Illuminate\Contracts\Encryption\DecryptException;
use InvalidArgumentException;

class StudentRegistrationMailTransport
{
    public function isConfigured(?PlatformSetting $settings = null): bool
    {
        $settings ??= PlatformSetting::query()->first();

        if (! $settings instanceof PlatformSetting) {
            return false;
        }

        $fromAddress = $settings->registration_email_from_address ?? $settings->contact_email;

        return filter_var($fromAddress, FILTER_VALIDATE_EMAIL) !== false
            && $this->decryptedPassword($settings) !== null
            && filled($settings->registration_mail_host)
            && filled($settings->registration_mail_username)
            && (int) $settings->registration_mail_port >= 1
            && (int) $settings->registration_mail_port <= 65535
            && in_array($settings->registration_mail_encryption, ['tls', 'ssl', 'none'], true);
    }

    public function configure(?PlatformSetting $settings = null): string
    {
        $settings ??= PlatformSetting::query()->first();

        if (! $settings instanceof PlatformSetting || ! $this->isConfigured($settings)) {
            throw new InvalidArgumentException('The student registration SMTP configuration is incomplete.');
        }

        $encryption = (string) $settings->registration_mail_encryption;
        $password = (string) $this->decryptedPassword($settings);
        $fromAddress = (string) ($settings->registration_email_from_address ?? $settings->contact_email);

        $fingerprint = substr(hash('sha256', implode('|', [
            $fromAddress,
            (string) $settings->registration_mail_username,
            $password,
            (string) $settings->registration_mail_host,
            (string) $settings->registration_mail_port,
            $encryption,
        ])), 0, 12);

        $mailer = "student-registration-{$fingerprint}";

        config()->set("mail.mailers.{$mailer}", [
            'transport' => 'smtp',
            'scheme' => match ($encryption) {
                'ssl' => 'smtps',
                default => 'smtp',
            },
            'host' => (string) $settings->registration_mail_host,
            'port' => (int) $settings->registration_mail_port,
            'username' => (string) $settings->registration_mail_username,
            'password' => $password,
            'timeout' => 30,
            'local_domain' => parse_url((string) config('app.url'), PHP_URL_HOST) ?: 'localhost',
            'auto_tls' => $encryption === 'tls',
            'require_tls' => $encryption === 'tls',
        ]);

        return $mailer;
    }

    public function decryptedPassword(PlatformSetting $settings): ?string
    {
        try {
            $password = $settings->registration_mail_password;
        } catch (DecryptException) {
            return null;
        }

        if (! is_string($password) || trim($password) === '') {
            return null;
        }

        return $password;
    }
}
