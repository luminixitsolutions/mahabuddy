<?php 
session_start();
include_once '../config.php';
$user_id = $_SESSION['User']['id'];
if($_POST['action'] == 'Register'){
$Fname = addslashes(trim($_POST['Fname']));
$Lname = addslashes(trim($_POST['Lname']));
$Phone = addslashes(trim($_POST['Phone']));

    $sql2 = "SELECT * FROM tbl_users WHERE Phone='$Phone' AND Roll=2";
 $rncnt2 = getRow($sql2);
 if($rncnt2 > 0){
     echo json_encode(array('Status'=>0));
 }   
 else{
 $sql = "INSERT INTO tbl_users SET Fname='$Fname',Lname='$Lname',Phone='$Phone',Roll='2',CreatedDate='$CreatedDate',CreatedBy='$user_id',AccName='Employee',Status=1";
$conn->query($sql);
$EmpId = mysqli_insert_id($conn);
$CustomerId = "C".$EmpId;
$sql3 = "UPDATE tbl_users SET CustomerId='$CustomerId' WHERE id='$EmpId'";
$conn->query($sql3);

$otp = rand(1000,9999);
$_SESSION['otp'] = $otp;
$smstxt = "Please enter ".$otp." OTP on our platform to complete the verification process. Thank you for choosing Maha Chai.";
  $dltentityid = "1501701120000037351";
  $dlttempid = "1707169838793992439";

echo json_encode(array('Status'=>1,'Roll'=>2,'Username'=>$Phone,'uid'=>$EmpId));
}
}

if($_POST['action'] == 'JobRole'){
$UserId = $_POST['UserId'];
$CatId = $_POST['CatId'];
$JobType = $_POST['JobType'];
$sql3 = "UPDATE tbl_users SET CatId='$CatId',JobType='$JobType' WHERE id='$UserId'";
$conn->query($sql3);
echo 1;
    }


    if($_POST['action'] == 'JobLocation'){
$UserId = $_POST['UserId'];
$WorkLocation = $_POST['WorkLocation'];
$WillingToRelocate = $_POST['WillingToRelocate'];
$sql3 = "UPDATE tbl_users SET WorkLocation='$WorkLocation',WillingToRelocate='$WillingToRelocate' WHERE id='$UserId'";
$conn->query($sql3);
echo 1;
    }

if($_POST['action'] == 'JobSkills'){
$UserId = $_POST['UserId'];
$SkillId = $_POST['SkillId'];
$sql3 = "UPDATE tbl_users SET SkillId='$SkillId' WHERE id='$UserId'";
$conn->query($sql3);
echo 1;
    }
    
    if($_POST['action'] == 'Education'){
$UserId = $_POST['UserId'];
$Education = $_POST['Education'];
$sql3 = "UPDATE tbl_users SET Education='$Education' WHERE id='$UserId'";
$conn->query($sql3);
echo 1;
    }

     if($_POST['action'] == 'Experience'){
$UserId = $_POST['UserId'];
$FreshExp = $_POST['FreshExp'];
$sql3 = "UPDATE tbl_users SET FreshExp='$FreshExp' WHERE id='$UserId'";
$conn->query($sql3);
echo 1;
    }

     if($_POST['action'] == 'sendPartTimeReq'){
        $uid = $_POST['uid'];
        $CreatedDate = date('Y-m-d');
        $CreatedTime = date('h:i a');
        $sql = "SELECT * FROM tbl_part_time_request WHERE UserId='$uid' AND CompId='$user_id'";
        $rncnt = getRow($sql);
        if($rncnt > 0){
            echo 0;
        }
        else{
            $sql = "INSERT INTO tbl_part_time_request SET UserId='$uid',CompId='$user_id',CreatedDate='$CreatedDate',CreatedTime='$CreatedTime',Status=0";
            $conn->query($sql);
            echo 1;
        }
     }
?>