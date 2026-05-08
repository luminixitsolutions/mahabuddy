<?php
error_reporting(0);
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mahabuddy";

/// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);
// Check connection
// check connection 
if($conn->connect_error) {
    die("connection failed : " . $conn->connect_error);
} else {
    // echo "Successfully Connected";
}
$Proj_Title = "Maha Job";
$SiteUrl = "https://mahabuddy.com/joinwith";
date_default_timezone_set("Asia/Kolkata");

/* Razorpay (live) — keep keys server-side; rotate if exposed in version control */
$RazorpayKeyId = 'rzp_live_j7Ji94WnclhNjq';
$RazorpayKeySecret = 'IhBtvuGMKYKEY0xjVJpL6Rtm';
/*$sms_username = "giradkatotp";
$sms_password = "ind123";
$sms_sender = "SAIAPP";
$site_url = "http://localhost/education";*/

function getList($sql){
  global $conn;  
    $res2 = $conn->query($sql);
    while($row2 = $res2->fetch_assoc()){
        $row3[] = $row2;
    }
    return $row3;
}

function getRecord($sql){
  global $conn;  
    $res2 = $conn->query($sql);
	$row2 = $res2->fetch_assoc();
    return $row2;
}

function getRow($sql){
  global $conn;  
    $res2 = $conn->query($sql);
	$row2 = mysqli_num_rows($res2);
    return $row2;
}
?>