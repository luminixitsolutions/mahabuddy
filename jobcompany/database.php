<?php
error_reporting(0);
$con=mysqli_connect('localhost','mahabudd_job','VG3vwpmZENg2','mahabudd_job');
if (! $con) {
    echo "Error: Unable to connect to MySQL." . PHP_EOL;
    echo "Debugging errno: " . mysqli_connect_errno() . PHP_EOL;
    echo "Debugging error: " . mysqli_connect_error() . PHP_EOL;
    exit;
}
define( 'API_ACCESS_KEY', 'AAAAWj-7dQE:APA91bG5-lX7xf9czz1Gn5GHKnW64BFbqu0q3iAxTLHttD99dV7Y5XcCgiDXZqa4ult_vi2g91S8uRtGh2C2dVGKZ3Dkd-lDn95N7aphsDSYSAuHcCrudjZsNTnKKC1GkfwXO_-_x3_z');
$SiteUrl = "http://mahabuddy.com/mobapp";
?>
