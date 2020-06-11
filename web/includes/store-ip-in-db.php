<?php
$dbHost = getenv( "DB_HOST" );
$dbUser = getenv( "DB_USER" );
$dbPass = getenv( "DB_PASS" );
$dbName = getenv( "DB_NAME" );

$connection = mysqli_connect( $dbHost, $dbUser, $dbPass, $dbName );

if ( !empty( $_SERVER["HTTP_CLIENT_IP"] ) ) {
    $ip_address = $_SERVER["HTTP_CLIENT_IP"];
} elseif ( !empty( $_SERVER["HTTP_X_FORWARDED_FOR"] ) ) {
    $ip_address = $_SERVER["HTTP_X_FORWARDED_FOR"];
} else {
    $ip_address = $_SERVER["REMOTE_ADDR"];
}

mysqli_query( $connection, "INSERT INTO IpLogs (Ip) VALUES ('" . $ip_address . "')" );
