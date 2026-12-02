<?php

namespace App\Http\Requests\Concerns;

trait SanitizesInputs
{
    protected function sanitizeString(?string $value): string
    {
        if ($value === null) {
            return '';
        }

        $cleaned = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $value);
        return strip_tags(trim((string) $cleaned));
    }

    /** Normalize digits while keeping letters intact so validation rejects alphabetic phone input. */
    protected function sanitizePhone(?string $value): string
    {
        $raw = trim((string) $value);
        if ($raw === '' || preg_match('/\p{L}/u', $raw)) {
            return $raw;
        }

        $digits = preg_replace('/[^0-9]/', '', $raw) ?? '';
        if (strlen($digits) > 10 && str_starts_with($digits, '91')) {
            $digits = substr($digits, -10);
        }

        return $digits;
    }
}
