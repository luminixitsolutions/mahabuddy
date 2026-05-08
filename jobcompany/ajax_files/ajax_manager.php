<?php 
session_start();
include_once '../config.php';
$userid = $_SESSION['User']['id'];
if($_POST['action'] == 'Register'){
	$id = $_POST['id'];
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
$Roll = $_POST['Roll'];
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
 $sql = "INSERT INTO tbl_users SET Fname='$Fname',Mname='$Mname',Lname='$Lname',Phone='$Phone',EmailId='$EmailId',Password='$Password',Phone2='$Phone2',CountryId='$CountryId',StateId='$StateId',CityId='$CityId',Address='$Address',Pincode='$Pincode',Status='$Status',Photo='$Photo',Roll='$Roll',CreatedDate='$CreatedDate',CreatedBy='$userid',GstNo='$GstNo',Photo2='$Photo2',Photo3='$Photo3',Details='$Details',CatId='$CatId',PanNo='$PanNo',CompId='$userid',BranchId='$BranchId',Designation='$Designation',AadharNo='$AadharNo',BloodGroup='$BloodGroup',JoinDate='$JoinDate',EmailId2='$EmailId2',PerDaySalary='$PerDaySalary',AccountName='$AccountName',BankName='$BankName',AccountNo='$AccountNo',IfscCode='$IfscCode',Branch='$Branch',UpiNo='$UpiNo',ReportingMgr='$ReportingMgr',ResignStatus='$ResignStatus',ResignDate='$ResignDate',ResignComment='$ResignComment',Shift='$Shift',StartTime='$StartTime',EndTime='$EndTime'";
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
$sql = "UPDATE tbl_users SET Fname='$Fname',Mname='$Mname',Lname='$Lname',Phone='$Phone',EmailId='$EmailId',Password='$Password',Phone2='$Phone2',CountryId='$CountryId',StateId='$StateId',CityId='$CityId',Address='$Address',Pincode='$Pincode',Status='$Status',Photo='$Photo',Roll='$Roll',ModifiedDate='$CreatedDate',ModifiedBy='$userid',GstNo='$GstNo',Photo2='$Photo2',Photo3='$Photo3',Details='$Details',CatId='$CatId',PanNo='$PanNo',CompId='$userid',BranchId='$BranchId',Designation='$Designation',AadharNo='$AadharNo',BloodGroup='$BloodGroup',JoinDate='$JoinDate',EmailId2='$EmailId2',PerDaySalary='$PerDaySalary',AccountName='$AccountName',BankName='$BankName',AccountNo='$AccountNo',IfscCode='$IfscCode',Branch='$Branch',UpiNo='$UpiNo',ReportingMgr='$ReportingMgr',ResignStatus='$ResignStatus',ResignDate='$ResignDate',ResignComment='$ResignComment',Shift='$Shift',StartTime='$StartTime',EndTime='$EndTime' WHERE id='$id'";
$conn->query($sql);

  echo 1;

}
}

}


?>