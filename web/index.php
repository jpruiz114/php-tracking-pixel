<?php
$connection = mysqli_connect( getenv( "DB_HOST" ), getenv( "DB_USER" ), getenv( "DB_PASS" ), getenv( "DB_NAME" ) );

if ( !empty( $_SERVER["HTTP_CLIENT_IP"] ) ) {
    $ip_address = $_SERVER["HTTP_CLIENT_IP"];
} elseif ( !empty( $_SERVER["HTTP_X_FORWARDED_FOR"] ) ) {
    $ip_address = $_SERVER["HTTP_X_FORWARDED_FOR"];
} else {
    $ip_address = $_SERVER["REMOTE_ADDR"];
}

mysqli_query( $connection, "INSERT INTO IpLogs (Ip) VALUES ($ip_address)" );
echo ".";
