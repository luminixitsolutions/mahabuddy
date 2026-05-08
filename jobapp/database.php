<?php
error_reporting(0);
$con=mysqli_connect('localhost','mahabudd_job','VG3vwpmZENg2','mahabudd_job');
if (! $con) {
    echo "Error: Unable to connect to MySQL." . PHP_EOL;
    echo "Debugging errno: " . mysqli_connect_errno() . PHP_EOL;
    echo "Debugging error: " . mysqli_connect_error() . PHP_EOL;
    exit;
}
define( 'API_ACCESS_KEY', 'AAAAx-ZOVBo:APA91bGtn2kwE_sdZWta6sU2lHCXHO1_htd8KvmjyTd-J_-SRXHBcwqxw64IHqUZNAyf1wIQOeHhzCVYq4Wr3P326if7Tsgz7s3Uz7n1t3kVnzGvpHI21jQu4wZpZw7y0Q_8J3KKSWu0');
$SiteUrl = "http://mahabuddy.com/mobapp";
?>
