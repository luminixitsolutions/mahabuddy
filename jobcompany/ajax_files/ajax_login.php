<?php 
session_start();
include_once '../config.php';
if($_POST['action'] == 'Login'){
$username = trim($_POST['Username']);
$password = $_POST['Password'];
$Roll = $_POST['Roll'];
$PageValue = $_POST['PageValue'];
$query = "SELECT * FROM tbl_users WHERE Phone = '$username' AND Roll IN($Roll)";
    $result = $conn->query($query);
     $rncnt = mysqli_num_rows($result);
    $row = $result->fetch_assoc();
    if($rncnt > 0){
        $Phone = $row['Phone'];
        $uid = $row['id'];
         $otp = rand(1000,9999);
        $_SESSION['otp'] = $otp;
         $smstxt = "Please enter ".$otp." OTP on our platform to complete the verification process. Thank you for choosing Maha Chai.";
  $dltentityid = "1501701120000037351";
  $dlttempid = "1707169838793992439";
  //include '../../incsmsapi.php';  
 
        // $_SESSION['Admin'] = $row;
        // $_SESSION['Roll'] = $row['Roll'];
        echo json_encode(array('Status'=>1,'Roll'=>$row['Roll'],'Username'=>$Phone,'uid'=>$uid));
    }
    else{
        unset($_SESSION['User']);
        unset($_SESSION['Roll']);
        echo json_encode(array('Status'=>0));
    } 
}

if($_POST['action']=='OtpVerify'){
 $Phone = addslashes(trim($_POST['Phone']));
 $YourOtp = addslashes(trim($_POST['YourOtp']));
$GetOtp = addslashes(trim($_POST['GetOtp']));
$LoginDate = date('Y-m-d');
$LoginTime = date('H:i:s');
if($YourOtp == $GetOtp){
$query = "SELECT * FROM tbl_users WHERE Phone = '$Phone' AND Status=1 AND Roll IN (3,4,6,5,7)";
$rncnt = getRow($query);
if($rncnt > 0){
$row = getRecord($query);
$_SESSION['User'] = $row;
$Phone = $row['Phone'];
$uid = $row['id'];
unset($_SESSION['otp']);
echo json_encode(array('Status'=>1,'Username'=>$Phone,'uid'=>$uid,'roll'=>$row['Roll']));
}
}
else{
echo json_encode(array('Status'=>0));   
}
}  

if($_POST['action'] == 'resendotp'){
    $Phone = $_POST['Phone'];
    $otp = rand(1000,9999);
        $_SESSION['otp'] = $otp;
         $smstxt = "Please enter ".$otp." OTP on our platform to complete the verification process. Thank you for choosing Maha Chai.";
  $dltentityid = "1501701120000037351";
  $dlttempid = "1707169838793992439";
  //include '../../incsmsapi.php';  
    echo $otp;
}
?>