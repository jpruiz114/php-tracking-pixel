<?php

declare(strict_types=1);

namespace PhpTrackingPixel;

/**
 * Resolves a single client IP from request superglobals for the educational demo.
 *
 * Important: trusting X-Forwarded-For or Client-IP from the wire is unsafe unless
 * your reverse proxy strips/forges those headers — see repository README.
 */
final class ClientIpResolver
{
    /**
     * @param array<string, mixed> $server Typically $_SERVER
     */
    public function resolveFromServerArray(array $server): ?string
    {
        $candidates = [];

        if (!empty($server['HTTP_CLIENT_IP']) && is_string($server['HTTP_CLIENT_IP'])) {
            $candidates[] = $server['HTTP_CLIENT_IP'];
        }

        if (!empty($server['HTTP_X_FORWARDED_FOR']) && is_string($server['HTTP_X_FORWARDED_FOR'])) {
            $parts = array_map(trim(...), explode(',', $server['HTTP_X_FORWARDED_FOR']));
            $nonEmpty = array_values(array_filter($parts, static fn (string $p): bool => $p !== ''));
            $first = array_first($nonEmpty);
            if ($first !== null) {
                $candidates[] = $first;
            }
        }

        if (!empty($server['REMOTE_ADDR']) && is_string($server['REMOTE_ADDR'])) {
            $candidates[] = $server['REMOTE_ADDR'];
        }

        foreach ($candidates as $candidate) {
            $ip = $this->validatedIp(trim($candidate));
            if ($ip !== null) {
                return $ip;
            }
        }

        return null;
    }

    private function validatedIp(string $value): ?string
    {
        if ($value === '') {
            return null;
        }

        if (filter_var($value, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 | FILTER_FLAG_IPV6) !== false) {
            return $value;
        }

        return null;
    }
}
