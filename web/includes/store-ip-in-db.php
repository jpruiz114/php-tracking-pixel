<?php

declare(strict_types=1);

/**
 * Educational demo only — not for production. See repository README.md.
 */

use PhpTrackingPixel\IpLogWriter;

$autoload = dirname(__DIR__, 2) . '/vendor/autoload.php';

try {
    if (!is_file($autoload)) {
        throw new \RuntimeException(
            'Composer autoload not found. From the repository root, run: composer install (see README).',
        );
    }

    require_once $autoload;

    IpLogWriter::logRequestIpFromEnv();
} catch (\Throwable $e) {
    error_log('[php-tracking-pixel] ' . $e->getMessage());
}
