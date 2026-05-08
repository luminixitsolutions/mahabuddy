<?php 
include_once 'config.php';
$uid = $_REQUEST['uid'];
$latitude = $_REQUEST['lat'];
$longitude = $_REQUEST['lang'];
$sql = "UPDATE tbl_users SET latitude='$latitude',longitude='$longitude' WHERE id='$uid'";
$conn->query($sql);
echo 1;
?>