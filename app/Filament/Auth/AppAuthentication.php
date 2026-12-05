<?php

namespace App\Filament\Auth;

use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Writer;
use Filament\Auth\MultiFactor\App\AppAuthentication as BaseAppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Filament\Facades\Filament;
use SensitiveParameter;

class AppAuthentication extends BaseAppAuthentication
{
    /**
     * Generate the authenticator QR code.
     *
     * Filament's fallback assumes the QR service returns raw SVG when ImageMagick
     * is unavailable, but google2fa-qrcode already returns a base64 data URI.
     * Returning it unchanged prevents the image from being encoded twice.
     */
    public function generateQrCodeDataUri(#[SensitiveParameter] string $secret): string
    {
        /** @var HasAppAuthentication $user */
        $user = Filament::auth()->user();

        $inlineQrCode = $this->google2FA->getQRCodeInline(
            $this->getBrandName(),
            $this->getHolderName($user),
            $secret,
        );

        if (str_starts_with($inlineQrCode, 'data:image/')) {
            return $inlineQrCode;
        }

        // Fallback for QR services that return a raw SVG string.
        if (
            class_exists(Writer::class)
            && class_exists(ImageRenderer::class)
            && (! extension_loaded('imagick'))
        ) {
            return 'data:image/svg+xml;base64,'.base64_encode($inlineQrCode);
        }

        return $inlineQrCode;
    }
}
