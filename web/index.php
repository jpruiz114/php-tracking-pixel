<?php
$dbHost = getenv( "DB_HOST" );
echo $dbHost . PHP_EOL;

$dbUser = getenv( "DB_USER" );
echo $dbUser . PHP_EOL;

$dbPass = getenv( "DB_PASS" );
echo $dbPass . PHP_EOL;

$dbName = getenv( "DB_NAME" );
echo $dbName . PHP_EOL;

$connection = mysqli_connect( $dbHost, $dbUser, $dbPass, $dbName );
print_r( $connection );

if ( !empty( $_SERVER["HTTP_CLIENT_IP"] ) ) {
    $ip_address = $_SERVER["HTTP_CLIENT_IP"];
} elseif ( !empty( $_SERVER["HTTP_X_FORWARDED_FOR"] ) ) {
    $ip_address = $_SERVER["HTTP_X_FORWARDED_FOR"];
} else {
    $ip_address = $_SERVER["REMOTE_ADDR"];
}

echo $ip_address . PHP_EOL;

mysqli_query( $connection, "INSERT INTO IpLogs (Ip) VALUES ('" . $ip_address . "')" );
