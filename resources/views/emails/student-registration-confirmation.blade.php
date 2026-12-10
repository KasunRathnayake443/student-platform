<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $emailSubject ?? ($subject ?? 'Registration received') }}</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#1e293b;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f9;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 12px 32px rgba(15,23,42,.08);">
                    <tr>
                        <td style="background:linear-gradient(135deg,#312e81 0%,#6d28d9 100%);padding:28px 32px;">
                            @if(! empty($logoUrl))
                                <img src="{{ $logoUrl }}" alt="{{ $platformName }}" height="40" style="height:40px;width:auto;display:block;margin-bottom:16px;">
                            @endif
                            <p style="margin:0;font-size:20px;font-weight:700;color:#ffffff;letter-spacing:.2px;">{{ $platformName }}</p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 8px;font-size:13px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:#0d9488;">Registration received</p>
                            <h1 style="margin:0 0 20px;font-size:24px;line-height:1.25;color:#1e1b4b;">Thank you, {{ $registration->full_name }}!</h1>

                            <div style="font-size:16px;line-height:1.65;color:#334155;">
                                {!! nl2br(e($bodyText)) !!}
                            </div>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:26px 0 0;background:#ecfdf5;border:1px solid #a7f3d0;border-radius:12px;">
                                <tr>
                                    <td style="padding:18px 22px;">
                                        <p style="margin:0 0 10px;font-size:13px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#047857;">What happens next</p>
                                        <p style="margin:0 0 6px;font-size:15px;line-height:1.55;color:#065f46;">1. Our team reviews your registration and payment details.</p>
                                        <p style="margin:0 0 6px;font-size:15px;line-height:1.55;color:#065f46;">2. We contact you at {{ $registration->email }} or {{ $registration->phone }}.</p>
                                        <p style="margin:0;font-size:15px;line-height:1.55;color:#065f46;">3. Keep your reference ({{ $registration->transaction_reference }}) handy if you need to ask us anything.</p>
                                    </td>
                                </tr>
                            </table>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:26px 0;background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;">
                                <tr>
                                    <td style="padding:20px 24px;">
                                        <p style="margin:0 0 12px;font-size:13px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#64748b;">Your request details</p>

                                        @php
                                            $details = array_filter([
                                                'Student' => $registration->full_name,
                                                'Institution' => $registration->institution,
                                                'Grade' => $registration->grade,
                                                'Language' => $registration->language,
                                                'Email' => $registration->email,
                                                'Phone' => $registration->phone,
                                                'Payment reference' => $registration->transaction_reference,
                                            ], fn ($value) => filled($value));
                                        @endphp

                                        @foreach($details as $label => $value)
                                            <p style="margin:0 0 8px;font-size:15px;line-height:1.5;color:#334155;">
                                                <strong style="color:#64748b;font-weight:600;">{{ $label }}:</strong>
                                                {{ $value }}
                                            </p>
                                        @endforeach
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0;font-size:15px;line-height:1.65;color:#475569;">
                                No action is needed right now. If any details are incorrect, simply reply to this email and our team will help.
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:24px 32px;border-top:1px solid #e2e8f0;background:#f8fafc;">
                            <p style="margin:0 0 6px;font-size:13px;line-height:1.6;color:#64748b;">
                                This message was sent automatically by {{ $platformName }}.
                            </p>
                            <p style="margin:0;font-size:13px;line-height:1.6;color:#64748b;">
                                @if(! empty($contactEmail))
                                    Email: <a href="mailto:{{ $contactEmail }}" style="color:#6d28d9;text-decoration:none;">{{ $contactEmail }}</a>
                                @endif
                                @if(! empty($contactPhone))
                                    &nbsp;·&nbsp; Phone: {{ $contactPhone }}
                                @endif
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
