<?php

namespace App\Support;

/**
 * Redacts secrets before they reach a log or an audit sink (TI-09, INV-19).
 *
 * Redaction is by key name, case-insensitive, and recursive.
 */
final class Redactor
{
    public const PLACEHOLDER = '[redacted]';

    /**
     * A key is redacted when it contains any of these fragments.
     */
    private const NEEDLES = [
        'password',
        'passwd',
        'secret',
        'token',
        'authorization',
        'api_key',
        'apikey',
        'credential',
        'private_key',
        'signature',
    ];

    /**
     * @param  array<array-key, mixed>  $data
     * @return array<array-key, mixed>
     */
    public static function redact(array $data): array
    {
        $clean = [];

        foreach ($data as $key => $value) {
            if (is_string($key) && self::isSensitiveKey($key)) {
                $clean[$key] = self::PLACEHOLDER;

                continue;
            }

            $clean[$key] = is_array($value) ? self::redact($value) : $value;
        }

        return $clean;
    }

    public static function isSensitiveKey(string $key): bool
    {
        $normalised = strtolower($key);

        foreach (self::NEEDLES as $needle) {
            if (str_contains($normalised, $needle)) {
                return true;
            }
        }

        return false;
    }
}
