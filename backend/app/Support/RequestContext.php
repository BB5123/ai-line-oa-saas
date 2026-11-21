<?php

namespace App\Support;

/**
 * Holds the correlation id for the current request (TI-09 observability).
 *
 * Bound as a scoped singleton, so a queue worker never reuses the previous job's id.
 */
final class RequestContext
{
    private ?string $requestId = null;

    public function setId(string $requestId): void
    {
        $this->requestId = $requestId;
    }

    public function id(): ?string
    {
        return $this->requestId;
    }

    public function has(): bool
    {
        return $this->requestId !== null;
    }

    /**
     * Accept an inbound correlation id only when it is well formed, so a caller cannot
     * inject log-forging content.
     */
    public static function isValidId(?string $candidate): bool
    {
        if ($candidate === null) {
            return false;
        }

        return preg_match('/^[A-Za-z0-9._-]{8,64}$/', $candidate) === 1;
    }
}
