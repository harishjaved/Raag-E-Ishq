<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PaymentScreenshotService
{
    public const MAX_DIMENSION = 1080;

    /**
     * Maximum screenshot size accepted without ext-gd (3.5 MB leaves headroom under Vercel's 4.5 MB limit).
     */
    public const FALLBACK_MAX_BYTES = 3670016;

    /**
     * Maximum decoded binary size for browser-compressed data URI screenshots.
     */
    public const CLIENT_DATA_URI_MAX_BYTES = 1572864;

    private const ALLOWED_MIMES = [
        'image/jpeg' => 'image/jpeg',
        'image/jpg' => 'image/jpeg',
        'image/pjpeg' => 'image/jpeg',
        'image/png' => 'image/png',
        'image/webp' => 'image/webp',
    ];

    /**
     * Convert and compress a user-uploaded UPI payment screenshot into a compact JPEG data URI
     * suitable for stateless SQLite/PostgreSQL storage (survived across Vercel serverless instances).
     *
     * @return array{data: string, name: string}
     *
     * @throws ValidationException
     */
    public function encodeUploadedScreenshot(UploadedFile $file): array
    {
        $raw = @file_get_contents($file->getRealPath());
        if ($raw === false || $raw === '') {
            throw ValidationException::withMessages([
                'payment_screenshot' => 'Unable to read uploaded screenshot file. Please try again.',
            ]);
        }

        return $this->encodeRawBytes(
            raw: $raw,
            safeName: $this->sanitizeFilename($file->getClientOriginalName()),
            mimeHint: strtolower((string) $file->getMimeType()),
            maxFallbackBytes: self::FALLBACK_MAX_BYTES
        );
    }

    /**
     * Validate and normalize a browser-compressed data:image/...;base64 payload submitted when file upload
     * resizing isn't available server-side or on restrictive mobile browsers.
     *
     * @return array{data: string, name: string}
     *
     * @throws ValidationException
     */
    public function encodeClientDataUri(string $dataUri, ?string $filename = null): array
    {
        if (! preg_match('/^data:(image\/(?:jpeg|jpg|png|webp));base64,([A-Za-z0-9+\/=\r\n]+)$/i', trim($dataUri), $matches)) {
            throw ValidationException::withMessages([
                'payment_screenshot' => 'Invalid payment screenshot image format. Please choose a JPG, PNG, or WebP screenshot.',
            ]);
        }

        $raw = base64_decode($matches[2], true);
        if ($raw === false || $raw === '' || strlen($raw) > self::CLIENT_DATA_URI_MAX_BYTES) {
            throw ValidationException::withMessages([
                'payment_screenshot' => 'Uploaded screenshot is too large or unreadable. Please retry or submit your UTR directly.',
            ]);
        }

        $safeName = $this->sanitizeFilename($filename ?: 'payment-screenshot.jpg');

        return $this->encodeRawBytes(
            raw: $raw,
            safeName: $safeName,
            mimeHint: strtolower($matches[1]),
            maxFallbackBytes: self::CLIENT_DATA_URI_MAX_BYTES
        );
    }

    /**
     * @return array{data: string, name: string}
     *
     * @throws ValidationException
     */
    private function encodeRawBytes(string $raw, string $safeName, ?string $mimeHint, int $maxFallbackBytes): array
    {
        if (function_exists('imagecreatefromstring') && function_exists('imagejpeg')) {
            $src = @imagecreatefromstring($raw);
            if ($src === false) {
                throw ValidationException::withMessages([
                    'payment_screenshot' => 'Uploaded file is not a valid JPG, PNG, or WebP screenshot.',
                ]);
            }

            $srcW = imagesx($src);
            $srcH = imagesy($src);
            if ($srcW <= 0 || $srcH <= 0) {
                imagedestroy($src);
                throw ValidationException::withMessages([
                    'payment_screenshot' => 'Uploaded screenshot has invalid image dimensions.',
                ]);
            }

            $scale = min(1.0, self::MAX_DIMENSION / max($srcW, $srcH));
            $dstW = max(1, (int) round($srcW * $scale));
            $dstH = max(1, (int) round($srcH * $scale));

            $canvas = imagecreatetruecolor($dstW, $dstH);
            $white = imagecolorallocate($canvas, 255, 255, 255);
            imagefilledrectangle($canvas, 0, 0, $dstW, $dstH, $white);
            imagecopyresampled($canvas, $src, 0, 0, 0, 0, $dstW, $dstH, $srcW, $srcH);
            imagedestroy($src);

            ob_start();
            imagejpeg($canvas, null, 78);
            $jpeg = ob_get_clean();
            imagedestroy($canvas);

            if (is_string($jpeg) && $jpeg !== '') {
                return [
                    'data' => 'data:image/jpeg;base64,' . base64_encode($jpeg),
                    'name' => $safeName,
                ];
            }
        }

        // Pure-PHP validation when ext-gd is absent (e.g. serverless Linux runtimes)
        $imageInfo = @getimagesizefromstring($raw);
        $detectedMime = is_array($imageInfo) && ! empty($imageInfo['mime'])
            ? strtolower((string) $imageInfo['mime'])
            : strtolower((string) $mimeHint);

        $normalizedMime = self::ALLOWED_MIMES[$detectedMime] ?? null;
        if ($normalizedMime === null || ! is_array($imageInfo) || ($imageInfo[0] ?? 0) <= 0 || ($imageInfo[1] ?? 0) <= 0) {
            throw ValidationException::withMessages([
                'payment_screenshot' => 'Uploaded file is not a valid JPG, PNG, or WebP screenshot.',
            ]);
        }

        if (strlen($raw) > $maxFallbackBytes) {
            throw ValidationException::withMessages([
                'payment_screenshot' => 'Screenshot file exceeds 3.5 MB. Please crop/compress it slightly or submit your UTR directly.',
            ]);
        }

        return [
            'data' => 'data:' . $normalizedMime . ';base64,' . base64_encode($raw),
            'name' => $safeName,
        ];
    }

    private function sanitizeFilename(?string $filename): string
    {
        return Str::limit(
            preg_replace('/[^a-zA-Z0-9._-]/', '_', (string) $filename) ?: 'payment-screenshot.jpg',
            150,
            ''
        );
    }

    /**
     * Build a structured WhatsApp wa.me link for a guest to attach & send their payment screenshot to Joygivers Desk.
     */
    public function buildPaymentScreenshotWhatsAppUrl(
        string $reference,
        string $payerName,
        string $formattedAmount,
        ?string $utr = null,
        ?string $summaryLabel = null,
        ?string $statusUrl = null,
        ?string $deskPhone = null
    ): string {
        $phoneClean = preg_replace('/[^0-9]/', '', (string) ($deskPhone ?: config('services.razorpay.whatsapp_desk', '919895126810')));
        if (strlen($phoneClean) === 10) {
            $phoneClean = '91' . $phoneClean;
        }

        $lines = [
            '*Joygivers • Raag-E-Ishq Payment Screenshot*',
            '',
            '• *Reference:* ' . $reference,
            '• *Name:* ' . $payerName,
            ($summaryLabel ? '• *Details:* ' . $summaryLabel : null),
            '• *Amount Paid:* ' . $formattedAmount,
            '• *UTR / Ref:* ' . (! empty($utr) ? $utr : 'Attached in screenshot below'),
            ($statusUrl ? '• *Verification Link:* ' . $statusUrl : null),
            '',
            'Attaching my UPI payment screenshot here for quick verification.',
        ];

        $message = implode("\n", array_values(array_filter($lines, fn ($l) => $l !== null)));

        return 'https://wa.me/' . $phoneClean . '?text=' . rawurlencode($message);
    }
}
