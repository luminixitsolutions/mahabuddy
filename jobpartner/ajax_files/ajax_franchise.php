<?php 
session_start();
include_once '../config.php';
$userid = $_SESSION['User']['id'];
if($_POST['action'] == 'Register'){
	$id = $_POST['id'];
  $CompId = addslashes(trim($_POST['CompId']));
$CompName = addslashes(trim($_POST['CompName']));
$Phone = $_POST['Phone'];
$EmailId = $_POST['EmailId'];
$CountryId = addslashes($_POST['CountryId']);
$StateId = addslashes($_POST['StateId']);
$CityId = addslashes($_POST['CityId']);
$Address = addslashes(trim($_POST['Address']));
$Pincode = trim($_POST['Pincode']);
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
$Website = addslashes(trim($_POST['Website']));
$ShortDetails = addslashes(trim($_POST['ShortDetails']));

if($id == ''){
    $sql2 = "SELECT * FROM tbl_users WHERE Phone='$Phone'";
 $rncnt2 = getRow($sql2);
 if($rncnt2 > 0){
     echo 0;
 }   
 else{
$sql = "INSERT INTO tbl_users SET CompId='$CompId',CompName='$CompName',CompSize='$CompSize',FoundedIn='$FoundedIn',Phone='$Phone',EmailId='$EmailId',Password='$Password',Phone2='$Phone2',CountryId='$CountryId',StateId='$StateId',CityId='$CityId',Address='$Address',Pincode='$Pincode',Photo='$Photo',Photo2='$Photo2',VideoLink1='$VideoLink1',VideoLink2='$VideoLink2',VideoLink3='$VideoLink3',VideoLink4='$VideoLink4',Website='$Website',ShortDetails='$ShortDetails',Details='$Details',Best='$Best',Industry='$Industry',Status='$Status',CreatedBy='$userid',Roll='4',AccName='Franchise',CreatedDate='$CreatedDate',url='$url'";
$conn->query($sql);
$EmpId = mysqli_insert_id($conn);
$CustomerId = "F".$EmpId;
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
$sql = "UPDATE tbl_users SET CompId='$CompId',CompName='$CompName',Phone='$Phone',EmailId='$EmailId',Password='$Password',Phone2='$Phone2',CountryId='$CountryId',StateId='$StateId',CityId='$CityId',Address='$Address',Pincode='$Pincode',Website='$Website',ShortDetails='$ShortDetails',Status='$Status',ModifiedBy='$userid',ModifiedDate='$CreatedDate' WHERE id='$id'";
$conn->query($sql);

  echo 1;

}
}

}
?>