<?php 
session_start();
include_once '../config.php';
$userid = $_SESSION['User']['id'];
if($_POST['action'] == 'Register'){
	$id = $_POST['id'];
  $CompId = $_POST['CompId'];
$Fname = addslashes(trim($_POST['Fname']));
$Phone = $_POST['Phone'];
$EmailId = $_POST['EmailId'];
$Address = addslashes(trim($_POST['Address']));
$Designation = addslashes(trim($_POST['Designation']));
$Dob = addslashes(trim($_POST['Dob']));
$AadharNo = addslashes(trim($_POST['AadharNo']));
$JoinDate = addslashes(trim($_POST['JoinDate']));
$PerDaySalary = addslashes(trim($_POST['PerDaySalary']));
$Status = $_POST['Status'];
$Roll = 6;
$CreatedDate = date('Y-m-d');
$Shift = addslashes(trim($_POST['Shift']));
$StartTime = addslashes(trim($_POST['StartTime']));
$EndTime = addslashes(trim($_POST['EndTime']));

if($id == ''){
    $sql2 = "SELECT * FROM tbl_users WHERE Phone='$Phone'";
 $rncnt2 = getRow($sql2);
 if($rncnt2 > 0){
     echo 0;
 }   
 else{
 $sql = "INSERT INTO tbl_users SET Fname='$Fname',Mname='$Mname',Lname='$Lname',Phone='$Phone',EmailId='$EmailId',Password='$Password',Phone2='$Phone2',CountryId='$CountryId',StateId='$StateId',CityId='$CityId',Address='$Address',Pincode='$Pincode',Status='$Status',Photo='$Photo',Roll='$Roll',CreatedDate='$CreatedDate',CreatedBy='$userid',GstNo='$GstNo',Photo2='$Photo2',Photo3='$Photo3',Details='$Details',CatId='$CatId',PanNo='$PanNo',CompId='$CompId',BranchId='$BranchId',Designation='$Designation',AadharNo='$AadharNo',BloodGroup='$BloodGroup',JoinDate='$JoinDate',EmailId2='$EmailId2',PerDaySalary='$PerDaySalary',AccountName='$AccountName',BankName='$BankName',AccountNo='$AccountNo',IfscCode='$IfscCode',Branch='$Branch',UpiNo='$UpiNo',ReportingMgr='$ReportingMgr',ResignStatus='$ResignStatus',ResignDate='$ResignDate',ResignComment='$ResignComment',Shift='$Shift',StartTime='$StartTime',EndTime='$EndTime'";
$conn->query($sql);
$EmpId = mysqli_insert_id($conn);
$CustomerId = "E".$EmpId;
$sql3 = "UPDATE tbl_users SET CustomerId='$CustomerId' WHERE id='$EmpId'";
$conn->query($sql3);
echo 1;

}
}

else{
	$sql2 = "SELECT * FROM tbl_users WHERE Phone='$Phone' AND id!='$id'";
 $rncnt2 = getRow($sql2);
 if($rncnt2 > 0){
   echo 0;
 }  
 else{
$sql = "UPDATE tbl_users SET Fname='$Fname',Mname='$Mname',Lname='$Lname',Phone='$Phone',EmailId='$EmailId',Password='$Password',Phone2='$Phone2',CountryId='$CountryId',StateId='$StateId',CityId='$CityId',Address='$Address',Pincode='$Pincode',Status='$Status',Photo='$Photo',Roll='$Roll',ModifiedDate='$CreatedDate',ModifiedBy='$userid',GstNo='$GstNo',Photo2='$Photo2',Photo3='$Photo3',Details='$Details',CatId='$CatId',PanNo='$PanNo',CompId='$CompId',BranchId='$BranchId',Designation='$Designation',AadharNo='$AadharNo',BloodGroup='$BloodGroup',JoinDate='$JoinDate',EmailId2='$EmailId2',PerDaySalary='$PerDaySalary',AccountName='$AccountName',BankName='$BankName',AccountNo='$AccountNo',IfscCode='$IfscCode',Branch='$Branch',UpiNo='$UpiNo',ReportingMgr='$ReportingMgr',ResignStatus='$ResignStatus',ResignDate='$ResignDate',ResignComment='$ResignComment',Shift='$Shift',StartTime='$StartTime',EndTime='$EndTime' WHERE id='$id'";
$conn->query($sql);

  echo 1;

}
}

}

if($_POST['action'] == 'ChangeShift'){
  $id = $_POST['id'];
  $CreatedDate = date('Y-m-d');
  $Shift = addslashes(trim($_POST['Shift']));
$StartTime = addslashes(trim($_POST['StartTime']));
$EndTime = addslashes(trim($_POST['EndTime']));
  // $sql = "UPDATE tbl_users SET Shift='$Shift',StartTime='$StartTime',EndTime='$EndTime' WHERE id='$id'";
  // $conn->query($sql);
$sql = "SELECT * FROM tbl_shift_change_record WHERE UserId='$id' AND Status=0";
$rncnt = getRow($sql);
if($rncnt > 0){
 echo 0;
}
else{
  $sql = "INSERT INTO tbl_shift_change_record SET UserId='$id',Shift='$Shift',StartTime='$StartTime',EndTime='$EndTime',ShiftDate='$CreatedDate',Status=0";
  $conn->query($sql);
  echo 1;
}
}

if($_POST['action'] == 'LeaveReq'){
  $id = $_POST['id'];
  $UserId = $_POST['UserId'];
  $sql = "SELECT CompId FROM tbl_users WHERE id='$UserId'";
  $row = getRecord($sql);
  $CompId = $row['CompId'];
  $Subjects = addslashes(trim($_POST['Subjects']));
  $Reason = addslashes(trim($_POST['Reason']));
  $StartDate = addslashes(trim($_POST['StartDate']));
  $EndDate = addslashes(trim($_POST['EndDate']));
  $Status = addslashes(trim($_POST['Status']));
   $CreatedDate = date('Y-m-d');
   $CreatedTime = date('h:i a');
  $start = strtotime($StartDate);
  $end = strtotime($EndDate);
  $days_between = ceil(abs($end - $start) / 86400);
  $sql = "INSERT INTO tbl_leaves SET UserId='$UserId',CompId='$CompId',Reason='$Reason',StartDate='$StartDate',EndDate='$EndDate',TotalDays='$days_between',CreatedDate='$CreatedDate',CreatedTime='$CreatedTime',Subjects='$Subjects',Status='$Status'";
  $conn->query($sql);
  echo 1;

}


if($_POST['action'] == 'EmpDocuments'){
  $id = $_POST['id'];

$randno = rand(1,100);
$src = $_FILES['File1']['tmp_name'];
$fnm = substr($_FILES["File1"]["name"], 0,strrpos($_FILES["File1"]["name"],'.')); 
$fnm = str_replace(" ","_",$fnm);
$ext = substr($_FILES["File1"]["name"],strpos($_FILES["File1"]["name"],"."));
$dest = '../../uploads/'. $randno . "_".$fnm . $ext;
$imagepath =  $randno . "_".$fnm . $ext;
if(move_uploaded_file($src, $dest))
{ 
$File1 = $imagepath ;
} 
else{
  $File1 = $_POST['OldFile1'];
}

$randno2 = rand(1,100);
$src2 = $_FILES['File2']['tmp_name'];
$fnm2 = substr($_FILES["File2"]["name"], 0,strrpos($_FILES["File2"]["name"],'.')); 
$fnm2 = str_replace(" ","_",$fnm2);
$ext2 = substr($_FILES["File2"]["name"],strpos($_FILES["File2"]["name"],"."));
$dest2 = '../../uploads/'. $randno2 . "_".$fnm2 . $ext2;
$imagepath2 =  $randno2 . "_".$fnm2 . $ext2;
if(move_uploaded_file($src2, $dest2))
{
$File2 = $imagepath2 ;
} 
else{
  $File2 = $_POST['OldFile2'];
}

$randno3 = rand(1,100);
$src3 = $_FILES['File3']['tmp_name'];
$fnm3 = substr($_FILES["File3"]["name"], 0,strrpos($_FILES["File3"]["name"],'.')); 
$fnm3 = str_replace(" ","_",$fnm3);
$ext3 = substr($_FILES["File3"]["name"],strpos($_FILES["File3"]["name"],"."));
$dest3 = '../../uploads/'. $randno3 . "_".$fnm3 . $ext3;
$imagepath3 =  $randno3 . "_".$fnm3 . $ext3;
if(move_uploaded_file($src3, $dest3))
{
$File3 = $imagepath3 ;
} 
else{
  $File3 = $_POST['OldFile3'];
}


$randno4 = rand(1,100);
$src4 = $_FILES['File4']['tmp_name'];
$fnm4 = substr($_FILES["File4"]["name"], 0,strrpos($_FILES["File4"]["name"],'.')); 
$fnm4 = str_replace(" ","_",$fnm4);
$ext4 = substr($_FILES["File4"]["name"],strpos($_FILES["File4"]["name"],"."));
$dest4 = '../../uploads/'. $randno4 . "_".$fnm4 . $ext4;
$imagepath4 =  $randno4 . "_".$fnm4 . $ext4;
if(move_uploaded_file($src4, $dest4))
{
$File4 = $imagepath4 ;
} 
else{
  $File4 = $_POST['OldFile4'];
}


$randno5 = rand(1,100);
$src5 = $_FILES['File5']['tmp_name'];
$fnm5 = substr($_FILES["File5"]["name"], 0,strrpos($_FILES["File5"]["name"],'.')); 
$fnm5 = str_replace(" ","_",$fnm5);
$ext5 = substr($_FILES["File5"]["name"],strpos($_FILES["File5"]["name"],"."));
$dest5 = '../../uploads/'. $randno5 . "_".$fnm5 . $ext5;
$imagepath5 =  $randno5 . "_".$fnm5 . $ext5;
if(move_uploaded_file($src5, $dest5))
{
$File5 = $imagepath5 ;
} 
else{
  $File5 = $_POST['OldFile5'];
}

$randno6 = rand(1,100);
$src6 = $_FILES['File6']['tmp_name'];
$fnm6 = substr($_FILES["File6"]["name"], 0,strrpos($_FILES["File6"]["name"],'.')); 
$fnm6 = str_replace(" ","_",$fnm6);
$ext6 = substr($_FILES["File6"]["name"],strpos($_FILES["File6"]["name"],"."));
$dest6 = '../../uploads/'. $randno6 . "_".$fnm6 . $ext6;
$imagepath6 =  $randno6 . "_".$fnm6 . $ext6;
if(move_uploaded_file($src6, $dest6))
{
$File6 = $imagepath6 ;
} 
else{
  $File6 = $_POST['OldFile6'];
}

$randno7 = rand(1,100);
$src7 = $_FILES['File7']['tmp_name'];
$fnm7 = substr($_FILES["File7"]["name"], 0,strrpos($_FILES["File7"]["name"],'.')); 
$fnm7 = str_replace(" ","_",$fnm7);
$ext7 = substr($_FILES["File7"]["name"],strpos($_FILES["File7"]["name"],"."));
$dest7 = '../../uploads/'. $randno7 . "_".$fnm7 . $ext7;
$imagepath7 =  $randno7 . "_".$fnm7 . $ext7;
if(move_uploaded_file($src7, $dest7))
{
$File7 = $imagepath7 ;
} 
else{
  $File7 = $_POST['OldFile7'];
}

$randno8 = rand(1,100);
$src8 = $_FILES['File8']['tmp_name'];
$fnm8 = substr($_FILES["File8"]["name"], 0,strrpos($_FILES["File8"]["name"],'.')); 
$fnm8 = str_replace(" ","_",$fnm8);
$ext8 = substr($_FILES["File8"]["name"],strpos($_FILES["File8"]["name"],"."));
$dest8 = '../../uploads/'. $randno8 . "_".$fnm8 . $ext8;
$imagepath8 =  $randno8 . "_".$fnm8 . $ext8;
if(move_uploaded_file($src8, $dest8))
{
$File8 = $imagepath8 ;
} 
else{
  $File8 = $_POST['OldFile8'];
}

$randno9 = rand(1,100);
$src9 = $_FILES['File9']['tmp_name'];
$fnm9 = substr($_FILES["File9"]["name"], 0,strrpos($_FILES["File9"]["name"],'.')); 
$fnm9 = str_replace(" ","_",$fnm9);
$ext9 = substr($_FILES["File9"]["name"],strpos($_FILES["File9"]["name"],"."));
$dest9 = '../../uploads/'. $randno9 . "_".$fnm9 . $ext9;
$imagepath9 =  $randno9 . "_".$fnm9 . $ext9;
if(move_uploaded_file($src9, $dest9))
{
$File9 = $imagepath9 ;
} 
else{
  $File9 = $_POST['OldFile9'];
}

$sql = "UPDATE tbl_users SET File1='$File1',File2='$File2',File3='$File3',File4='$File4',File5='$File5',File6='$File6',File7='$File7',File8='$File8',File9='$File9' WHERE id='$id'";
$conn->query($sql);
echo 1;
}

if($_POST['action'] == 'deletePhoto'){
  $id = $_POST['id'];
  $file = $_POST['file'];
  $q = "UPDATE tbl_users SET $file='' WHERE id=$id";
  $conn->query($q);
  echo 1;
}

if($_POST['action'] == 'NewRegister'){
$CompId = addslashes(trim($_POST['CompId']));  
$Fname = addslashes(trim($_POST['Fname']));
$Lname = addslashes(trim($_POST['Lname']));
$Phone = addslashes(trim($_POST['Phone']));

    $sql2 = "SELECT * FROM tbl_users WHERE Phone='$Phone' AND Roll=6";
 $rncnt2 = getRow($sql2);
 if($rncnt2 > 0){
     echo json_encode(array('Status'=>0));
 }   
 else{
 $sql = "INSERT INTO tbl_users SET CompId='$CompId',Fname='$Fname',Lname='$Lname',Phone='$Phone',Roll='6',CreatedDate='$CreatedDate',CreatedBy='$user_id',AccName='Employee',Status=1";
$conn->query($sql);
$EmpId = mysqli_insert_id($conn);
$CustomerId = "E".$EmpId;
$sql3 = "UPDATE tbl_users SET CustomerId='$CustomerId' WHERE id='$EmpId'";
$conn->query($sql3);

$otp = rand(1000,9999);
$_SESSION['otp'] = $otp;
$smstxt = "Please enter ".$otp." OTP on our platform to complete the verification process. Thank you for choosing Maha Chai.";
  $dltentityid = "1501701120000037351";
  $dlttempid = "1707169838793992439";

echo json_encode(array('Status'=>1,'Roll'=>6,'Username'=>$Phone,'uid'=>$EmpId));
}
}

if($_POST['action'] == 'CompanyNewRegister'){
$CreatedDate = date('Y-m-d');
$CompName = addslashes(trim(isset($_POST['CompName']) ? $_POST['CompName'] : ''));
$Fname = addslashes(trim(isset($_POST['Fname']) ? $_POST['Fname'] : ''));
$Lname = addslashes(trim(isset($_POST['Lname']) ? $_POST['Lname'] : ''));
$Phone = addslashes(trim(isset($_POST['Phone']) ? $_POST['Phone'] : ''));
$EmailId = addslashes(trim(isset($_POST['EmailId']) ? $_POST['EmailId'] : ''));
if($CompName === '' || $Fname === '' || $Lname === '' || $Phone === ''){
    echo json_encode(array('Status'=>0));
} else {
if($EmailId !== ''){
    $sql2 = "SELECT * FROM tbl_users WHERE Phone='$Phone' OR EmailId='$EmailId'";
} else {
    $sql2 = "SELECT * FROM tbl_users WHERE Phone='$Phone'";
}
$rncnt2 = getRow($sql2);
if($rncnt2 > 0){
    echo json_encode(array('Status'=>0));
} else {
$url = preg_replace('/[^a-z0-9-]+/', '-', trim(strtolower($CompName)));
$url = trim($url, '-');
if($url === ''){
    $url = 'company-'.time();
}
$sql = "INSERT INTO tbl_users SET CompName='$CompName',Fname='$Fname',Lname='$Lname',Phone='$Phone',EmailId='$EmailId',Roll='3',AccName='Company',CreatedDate='$CreatedDate',CreatedBy='0',Status=1,url='$url'";
$conn->query($sql);
$CustId = mysqli_insert_id($conn);
$CustomerId = "C".$CustId;
$sql3 = "UPDATE tbl_users SET CustomerId='$CustomerId' WHERE id='$CustId'";
$conn->query($sql3);
$otp = rand(1000,9999);
$_SESSION['otp'] = $otp;
$smstxt = "Please enter ".$otp." OTP on our platform to complete the verification process. Thank you for choosing Maha Chai.";
$dltentityid = "1501701120000037351";
$dlttempid = "1707169838793992439";
echo json_encode(array('Status'=>1,'Roll'=>3,'Username'=>$Phone,'uid'=>$CustId));
}
}
}

if($_POST['action'] == 'SaveTraining'){
  $CompId = $_POST['CompId'];
  $VideoLink = $_POST['VideoLink'];
  $CreatedDate = date('Y-m-d');
  $id = $_POST['id'];
  if($id == ''){
    $sql = "INSERT INTO tbl_training SET VideoLink='$VideoLink',CompId='$CompId',CreatedDate='$CreatedDate'";
    $conn->query($sql);
  }
  else{
    $sql = "UPDATE tbl_training SET VideoLink='$VideoLink' WHERE id='$id'";
    $conn->query($sql);
  }
 
  echo 1;
}
?>