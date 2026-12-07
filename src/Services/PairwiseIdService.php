<?php

namespace TarsierSso\Services;

use TarsierSso\Support\Base64Url;

class PairwiseIdService
{
    /**
     * Generate a deterministic, app-isolated Pairwise Pseudonymous Identifier (PPID).
     * Apps with different sector_identifiers cannot correlate the same user.
     */
    public function generate(int $userId, string $sectorIdentifier): string
    {
        $raw = hash_hmac(
            'sha256',
            "{$sectorIdentifier}|{$userId}",
            (string) config('app.key'),
            true
        );

        return Base64Url::encode($raw);
    }
}
