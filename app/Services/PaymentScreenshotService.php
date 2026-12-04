<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PaymentScreenshotService
{
    public const MAX_DIMENSION = 1080;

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

        $safeName = Str::limit(
            preg_replace('/[^a-zA-Z0-9._-]/', '_', (string) $file->getClientOriginalName()) ?: 'payment-screenshot.jpg',
            150,
            ''
        );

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

        $mime = strtolower((string) $file->getMimeType());
        $allowedMimes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        if (! in_array($mime, $allowedMimes, true) || strlen($raw) > 512000) {
            throw ValidationException::withMessages([
                'payment_screenshot' => 'Please upload a compressed JPG or PNG payment screenshot (under 500 KB) or submit your UTR directly.',
            ]);
        }

        return [
            'data' => 'data:' . $mime . ';base64,' . base64_encode($raw),
            'name' => $safeName,
        ];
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
        $phoneClean = preg_replace('/[^0-9]/', '', (string) ($deskPhone ?: config('services.razorpay.whatsapp_desk', '917736606506')));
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
