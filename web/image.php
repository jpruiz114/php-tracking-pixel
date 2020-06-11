<?php
include __DIR__ . "/includes/store-ip-in-db.php";

$contents = file_get_contents( __DIR__ . "/assets/horizontal-bar-v1.png" );

$expires = 14 * 60 * 60 * 24;

header( "Content-Type: image/jpeg" );
header( "Content-Length: " . strlen( $contents ) );
header( "Cache-Control: public", true );
header( "Pragma: public", true );
header( 'Expires: ' . gmdate( 'D, d M Y H:i:s', time() + $expires ) . ' GMT', true );

echo $contents;
exit;
