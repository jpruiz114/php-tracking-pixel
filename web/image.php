<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/store-ip-in-db.php';

$path = __DIR__ . '/assets/horizontal-bar-v1.png';
$contents = file_get_contents($path);
if ($contents === false) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Missing pixel asset.';
    exit;
}

// Avoid long-lived caching: cached pixels never hit PHP, so loads would not be logged again.
header('Content-Type: image/png');
header('Content-Length: ' . (string) strlen($contents));
header('Cache-Control: no-store, private');
header('Pragma: no-cache');
header('Expires: Thu, 01 Jan 1970 00:00:00 GMT');

echo $contents;
