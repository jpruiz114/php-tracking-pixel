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

$expires = 14 * 60 * 60 * 24;

header('Content-Type: image/png');
header('Content-Length: ' . (string) strlen($contents));
header('Cache-Control: public', true);
header('Pragma: public', true);
header('Expires: ' . gmdate('D, d M Y H:i:s', time() + $expires) . ' GMT', true);

echo $contents;
