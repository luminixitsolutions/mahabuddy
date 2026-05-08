<?php
error_reporting(0);
$con=mysqli_connect('localhost','mahabudd_job','VG3vwpmZENg2','mahabudd_job');
if (! $con) {
    echo "Error: Unable to connect to MySQL." . PHP_EOL;
    echo "Debugging errno: " . mysqli_connect_errno() . PHP_EOL;
    echo "Debugging error: " . mysqli_connect_error() . PHP_EOL;
    exit;
}
define( 'API_ACCESS_KEY', 'AAAAQkzC7A0:APA91bEpX-YSZotErtH4XKV7Wz67go5nzZLzH5tTIBOFDgIHIdTXWGAyy1JyPV39PPU_6ActIirb7ca3Ebz8dD7NHPXocAOOsYxRwkJ_xQVwk4hbyepHSR2arSJBz1gEw2VxHfFplLY_');
$SiteUrl = "http://mahabuddy.com/mobapp";
?>
