<?php 
include_once 'config.php';
$uid = $_REQUEST['uid'];
//$Phone = "9595454907";
$sql = "SELECT latitude,longitude FROM tbl_users WHERE id='$uid'";
$res = $conn->query($sql);
$row = $res->fetch_assoc();
//echo $row['latitudeLattitude
echo json_encode(array('lat'=>$row['latitude'],'lang'=>$row['longitude']));
?>