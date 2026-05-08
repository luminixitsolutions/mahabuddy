<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage="Recruiter";
$Page = "Add-Recruiter";

?>
<!DOCTYPE html>
<html lang="en" class="default-style layout-fixed layout-navbar-fixed">
<head>
<title><?php echo $Proj_Title; ?> - Recruiter</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
<meta name="description" content="">
<meta name="author" content="" />

<?php include_once 'header_script.php'; ?>
<script src="../ckeditor/ckeditor.js"></script>
</head>
<body>
<style type="text/css">
  .password-tog-info {
  display: inline-block;
cursor: pointer;
font-size: 12px;
font-weight: 600;
position: absolute;
right: 50px;
top: 30px;
text-transform: uppercase;
z-index: 2;
}


</style>
<div class="layout-wrapper layout-2">
<div class="layout-inner">

<?php include_once 'sidebar.php'; ?>


<div class="layout-container">

<?php include_once 'top_header.php'; ?>
<?php 
$id = $_GET['id'];
$sql7 = "SELECT * FROM tbl_users WHERE id='$id'";
$row7 = getRecord($sql7);
$row7['OtherSkills'] = explode(",",$row7['OtherSkills']);
if($_GET['action'] == 'deleteexp'){
  $id = $_GET['id'];
  $uid = $_GET['uid'];
  $sql = "DELETE FROM tbl_work_experience WHERE id='$id'";
  $conn->query($sql);
  echo "<script>alert('record deleted!');window.location.href='add-recruiter.php?id=$uid';</script>";
}

if($_GET['action'] == 'deleteedu'){
  $id = $_GET['id'];
  $uid = $_GET['uid'];
  $sql = "DELETE FROM tbl_education_trainings WHERE id='$id'";
  $conn->query($sql);
  echo "<script>alert('record deleted!');window.location.href='add-recruiter.php?id=$uid';</script>";
}

if($_GET['action'] == 'deletecert'){
  $id = $_GET['id'];
  $uid = $_GET['uid'];
  $sql = "DELETE FROM tbl_certifications WHERE id='$id'";
  $conn->query($sql);
  echo "<script>alert('record deleted!');window.location.href='add-recruiter.php?id=$uid';</script>";
}
?>
<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">Recruiter</h4>


<div class="nav-tabs-top mb-4">
                                    <!-- <ul class="nav nav-tabs">
                                        <li class="nav-item">
                                            <a class="nav-link active" data-toggle="tab" href="#navs-top-home">Edit Profile</a>
                                        </li>
                                       
                                        <li class="nav-item">
                                            <a class="nav-link" data-toggle="tab" href="#navs-top-messages">Change Password</a>
                                        </li>
                                    </ul> -->
                                    <div class="tab-content">
                                        <div class="tab-pane fade show active" id="navs-top-home">
<div class="card mb-4">
<div class="card-body">
<div id="alert_message"></div>
<form id="smartwizard-6" novalidate="novalidate" method="POST" enctype="multipart/form-data" action="ajax_files/ajax_recruiter.php" autocomplete="off">
<ul class="card px-4 pt-3 mb-3">
<li>
<a href="#smartwizard-6-step-1" class="mb-3">
<span class="sw-done-icon ion ion-md-checkmark"></span>
<span class="sw-number">1</span>
<div class="text-muted small">FIRST STEP</div>
Personal Details
</a>
</li>
<li>
<a href="#smartwizard-6-step-2" class="mb-3">
<span class="sw-done-icon ion ion-md-checkmark"></span>
<span class="sw-number">2</span>
<div class="text-muted small">SECOND STEP</div>
Work Experience
</a>
</li>
<li>
<a href="#smartwizard-6-step-3" class="mb-3">
<span class="sw-done-icon ion ion-md-checkmark"></span>
<span class="sw-number">3</span>
<div class="text-muted small">THIRD STEP</div>
Other Details
</a>
</li>
<li>
<a href="#smartwizard-6-step-4" class="mb-3">
<span class="sw-done-icon ion ion-md-checkmark"></span>
<span class="sw-number">4</span>
<div class="text-muted small">FOURTH STEP</div>
Photo Gallery
</a>
</li>
<li>
<a href="#smartwizard-6-step-5" class="mb-3">
<span class="sw-done-icon ion ion-md-checkmark"></span>
<span class="sw-number">5</span>
<div class="text-muted small">FIFTH STEP</div>
Video Gallery
</a>
</li>
</ul>
<div class="mb-3">
<div id="smartwizard-6-step-1" class="card animated fadeIn">
<div class="card-body">    
<div class="form-row">
<input type="hidden" name="id" value="<?php echo $_GET['id']; ?>" id="userid">
<input type="hidden" name="action" value="Save" id="action">
<div class="form-group col-lg-12">
    <label class="form-label">Company Name <span class="text-danger">*</span></label>
    <select class="select2-demo form-control" name="CompId" id="CompId" required="">
      <option selected="" disabled="">Select Company</option>

 <?php 
      $q = "select id,CompName from tbl_users WHERE Status=1 AND Roll='3'";
      $r = getList($q);
      foreach($r as $rw)
      {
    ?>
      <option <?php if($row7['CompId']==$rw['id']) { ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['CompName']; ?></option>
    <?php } ?>
</select>
</div>
<div class="form-group col-md-4">
<label class="form-label">First Name <span class="text-danger">*</span></label>
<input type="text" name="Fname" id="Fname" class="form-control" placeholder="First Name" value="<?php echo $row7["Fname"]; ?>" autocomplete="off">
</div>
<div class="form-group col-md-4">
  <label class="form-label">Middle Name </label>
<input type="text" name="Mname" id="Mname" class="form-control" placeholder="Middle Name" value="<?php echo $row7["Mname"]; ?>" autocomplete="off">
</div>
<div class="form-group col-md-4">
  <label class="form-label">Last Name <span class="text-danger">*</span></label>
<input type="text" name="Lname" id="Lname" class="form-control" placeholder="Last Name" value="<?php echo $row7["Lname"]; ?>" autocomplete="off">
</div>

<div class="form-group col-md-12">
<label class="form-label">Headline <span class="text-danger">*</span></label>
<input type="text" name="Headline" id="Headline" class="form-control" placeholder="Headline" value="<?php echo $row7["Headline"]; ?>">
<div class="clearfix"></div>
</div>

<div class="form-group col-md-6">
<label class="form-label">Email Id </label>
<input type="email" name="EmailId" id="EmailId" class="form-control" placeholder="Email Id" value="<?php echo $row7["EmailId"]; ?>" autocomplete="off" required>
<div class="clearfix"></div>
</div>
<div class="form-group col-md-6">
<label class="form-label">Mobile No <span class="text-danger">*</span></label>
<input type="text" name="Phone" id="Phone" class="form-control" placeholder="Mobile No" value="<?php echo $row7["Phone"]; ?>">
<div class="clearfix"></div>
</div>
<div class="form-group col-md-6">
<label class="form-label">Another Mobile No</label>
<input type="text" name="Phone2" class="form-control" placeholder="Another Mobile No" value="<?php echo $row7["Phone2"]; ?>">
<div class="clearfix"></div>
</div>
<!-- <input type="hidden" name="Password" class="form-control" placeholder="Password" value="<?php echo $row7["Password"]; ?>"> -->
<div class="form-group col-md-6">
<label class="form-label">Password</label>
<input type="password" name="Password" id="Password" class="form-control" placeholder="Password" value="<?php echo $row7["Password"]; ?>">
<span class="password-tog-info show2" onclick="myFunction2()"><i class="fa fa-eye" aria-hidden="true"></i></span>
<div class="clearfix"></div>
</div>


<!-- <div class="form-group col-md-6">
<label class="form-label">College </label>
<input type="text" name="College" list="DataList2" id="College" class="form-control" placeholder="" value="<?php echo $row7["College"]; ?>" >
<datalist id="DataList2">
  <?php
    $sql = "SELECT DISTINCT(College) As College FROM tbl_users";
    $row = getList($sql);
    foreach($row as $result){?>    
    <option value="<?php echo $result['College']; ?>">
  <?php } ?>
</datalist>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-6">
<label class="form-label">Occupation </label>
<input type="text" name="Occupation" list="DataList3" id="Occupation" class="form-control" placeholder="" value="<?php echo $row7["Occupation"]; ?>">
<datalist id="DataList3">
  <?php
    $sql = "SELECT DISTINCT(Occupation) As Occupation FROM tbl_users";
    $row = getList($sql);
    foreach($row as $result){?>    
    <option value="<?php echo $result['Occupation']; ?>">
  <?php } ?>
</datalist>
<div class="clearfix"></div>
</div> -->



<!-- <div class="form-group col-md-4">
<label class="form-label">Marital Status <span class="text-danger">*</span></label>
<select class="form-control" id="MaritalStatus" name="MaritalStatus" required="">
<option selected="" disabled="" value="">Select Status</option>
<option value="Married" <?php if($row7["MaritalStatus"]=='Married') {?> selected <?php } ?>>Married</option>
<option value="Unmarried" <?php if($row7["MaritalStatus"]=='Unmarried') {?> selected <?php } ?>>Unmarried</option>
</select>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-6">
    <label class="form-label">Gender <span class="text-danger">*</span></label>
<div class="custom-controls-stacked">

  <div class="row">
    <div class="col-md-4">
<label class="custom-control custom-radio">
<input name="Gender" type="radio" class="custom-control-input" <?php if($row7['Gender']=='Male') {?> checked="" <?php } ?> value="Male" required>
<span class="custom-control-label">Male</span>
</label>
</div>
<div class="col-md-4">
<label class="custom-control custom-radio">
<input name="Gender" type="radio" class="custom-control-input" <?php if($row7['Gender']=='Female') {?> checked="" <?php } ?> value="Female">
<span class="custom-control-label">Female</span>
</label>
</div>
</div>
</div>
</div> 


-->


<div class="form-group col-lg-12">
<label class="form-label">Full Details <span class="text-danger">*</span></label>
<textarea name="Details" class="form-control" id="editor1" placeholder="" required style="height: 108px;"><?php echo $row7["Details"]; ?></textarea>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-3">
    <label class="form-label">Country <span class="text-danger">*</span></label>
    <select class="form-control" name="CountryId" id="CountryId" required="">
<option selected="" disabled="">Select Country</option>
    <?php 
      $q = "select * from tbl_country";
      $r = $conn->query($q);
      while($rw = $r->fetch_assoc())
      {
    ?>
      <option <?php if(1==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
    <?php } ?>
</select>
  </div>
  <div class="form-group col-md-3">
    <label class="form-label">State <span class="text-danger">*</span></label>
<select class="form-control" id="StateId" name="StateId" required="">
<option selected="" disabled="">Select State</option>
 <?php 
        $CountryId = $row7['CountryId'];
        $q = "select * from tbl_state WHERE CountryId='1' ORDER BY Name ASC";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option <?php if($row7['StateId']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
              <?php } ?>
</select>
  </div>
  <div class="form-group col-md-3">
      <label class="form-label">City/District </label>
<select class="form-control" id="CityId" name="CityId">
<option selected="" disabled="">Select City/District</option>
  <?php 
 $StateId = $row7['StateId'];
        $q = "select * from tbl_city WHERE StateId='$StateId' ORDER BY Name ASC";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option <?php if($row7['CityId']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
              <?php } ?>
</select>
  </div>

  <div class="form-group col-md-3">
<label class="form-label">Pincode No <span class="text-danger">*</span></label>
<input type="text" name="Pincode" class="form-control" placeholder="Pincode No" value="<?php echo $row7["Pincode"]; ?>" autocomplete="off" required>
<div class="clearfix"></div>
</div>

<div class="form-group col-lg-12">
<label class="form-label">Address <span class="text-danger">*</span></label>
<textarea name="Address" class="form-control" placeholder="" required><?php echo $row7["Address"]; ?></textarea>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-12">
<label class="form-label">Status <span class="text-danger">*</span></label>
  <select class="form-control" id="Status" name="Status" required="">
<option selected="" disabled="" value="">Select Status</option>
<option value="1" <?php if($row7["Status"]=='1') {?> selected <?php } ?>>Active</option>
<option value="0" <?php if($row7["Status"]=='0') {?> selected <?php } ?>>Inctive</option>
</select>
<div class="clearfix"></div>
</div>
</div>
</div> 
</div> 

<div id="smartwizard-6-step-2" class="card animated fadeIn">
<div class="card-body">
 <div class="form-row">
<!-- <div class="form-group col-lg-12">
    <label class="form-label">Category <span class="text-danger">*</span></label>
    <select class="form-control" name="CatId" id="CatId" required="">
    <option selected="" disabled="">Select Category</option>
    <?php 
      $q = "select * from tbl_category WHERE Status=1";
      $r = getList($q);
      foreach($r as $rw)
      {
    ?>
      <option <?php if($row7['CatId']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
    <?php } ?>
</select>
</div>

<div class="form-group col-lg-12">
    <label class="form-label">Skill Name <span class="text-danger">*</span></label>
    <select class="select2-demo form-control" name="SkillId[]" id="SkillId" multiple required="">

 <?php 
      $q = "select * from tbl_skills WHERE Status=1 AND CatId='".$row7['CatId']."'";
      $r = getList($q);
      foreach($r as $rw)
      {
    ?>
      <option <?php if(in_array($rw["id"],$row7['SkillId'])) { ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
    <?php } ?>
</select>
</div> -->

<div class="form-group col-md-4">
<label class="form-label">Fresher/Experience <span class="text-danger">*</span></label>
  <select class="form-control" id="FreshExp" name="FreshExp" required="">
<option selected="" disabled="" value="">Select </option>
<option value="1" <?php if($row7["FreshExp"]=='1') {?> selected <?php } ?>>Fresher</option>
<option value="2" <?php if($row7["FreshExp"]=='2') {?> selected <?php } ?>>Experience</option>
</select>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-4">
<label class="form-label">Experience <span class="text-danger">*</span></label>
  <select class="form-control" id="Experience" name="Experience" required="">
<option selected="" disabled="" value="">Select Experience</option>
<?php for($i=0;$i<=20;$i++){?>
<option value="<?php echo $i;?>" <?php if($row7["Experience"]==$i) {?> selected <?php } ?>><?php echo $i;?> Years</option>
<?php } ?>
<option value="21" <?php if($row7["Experience"]=='21') {?> selected <?php } ?>>20+ Years</option>
</select>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-4">
<label class="form-label">Career Level <span class="text-danger">*</span></label>
<select class="form-control" id="CareerLevel" name="CareerLevel" >
<option selected="" disabled="" value="">Select Career Level</option>
<option value="No Experience" <?php if($row7["CareerLevel"]=='No Experience') {?> selected <?php } ?>>No Experience</option>
<option value="Entry-Level" <?php if($row7["CareerLevel"]=='Entry-Level') {?> selected <?php } ?>>Entry-Level</option>
<option value="Mid-Level" <?php if($row7["CareerLevel"]=='Mid-Level') {?> selected <?php } ?>>Mid-Level</option>
<option value="Senior-Level" <?php if($row7["CareerLevel"]=='Senior-Level') {?> selected <?php } ?>>Senior-Level</option>
<option value="Manager / Executive" <?php if($row7["CareerLevel"]=='Manager / Executive') {?> selected <?php } ?>>Manager / Executive</option>
</select>
<div class="clearfix"></div>
</div>
</div>


<div class="form-group col-lg-12">
    <label class="form-label">Work Experience </label>
</div>

<?php 
$sql_1 = "SELECT * FROM tbl_work_experience WHERE UserId='$id'";
$row_1 = getList($sql_1);
foreach($row_1 as $result){
 ?>
  <div class="form-row">  
<div class="form-group col-md-4">
<label class="form-label">Title </label>
<input type="text" name="WeTitle[]" class="form-control" placeholder="e.g. Senior UI/UX Designer" value="<?php echo $result['WeTitle'];?>" autocomplete="off">
<div class="clearfix"></div><br>
<label class="form-label">Company </label>
<input type="text" name="WeCompany[]" class="form-control" placeholder="e.g. TCS" value="<?php echo $result['WeCompany'];?>" autocomplete="off" >
<div class="clearfix"></div>
</div>


<div class="form-group col-md-1">
<label class="form-label">Year From</label>
<select class="form-control" name="WeYear[]">
<?php for($i=2022;$i>=1990;$i--){?>    
<option value="<?php echo $i;?>" <?php if($result['WeYear']==$i){?> selected <?php } ?>><?php echo $i;?></option>
<?php } ?>
</select>    
<div class="clearfix"></div>
</div>

<div class="form-group col-md-1">
<label class="form-label">&nbsp;To </label>
<select class="form-control" name="WeYear2[]">
<option value="Till Date" <?php if($result['WeYear2']=='Till Date'){?> selected <?php } ?>>Till Date</option>  
<?php for($i=2022;$i>=1990;$i--){?>    
<option value="<?php echo $i;?>" <?php if($result['WeYear2']==$i){?> selected <?php } ?>><?php echo $i;?></option>
<?php } ?>

</select>    
<div class="clearfix"></div>
</div>

<div class="form-group col-md-6">
<label class="form-label">Details </label>
<div class="input-group">
<textarea name="WeDetails[]" class="form-control" placeholder="e.g. In publishing and graphic design," autocomplete="off" style="height: 108px;"><?php echo $result['WeDetails'];?></textarea>
<span class="input-group-append">
    <a onClick="return confirm('Are you sure you want delete this Record');" href="<?php echo $_SERVER['PHP_SELF']; ?>?id=<?php echo $result['id']; ?>&action=deleteexp&uid=<?php echo $_GET['id']; ?>" class="btn btn-danger"><i class="fa fa-times"></i></a>
  </span>
</div>
<div class="clearfix"></div>
</div>
</div>
<?php } ?>

<div id="dynamic_field">
  <div class="form-row">  
<div class="form-group col-md-4">
<label class="form-label">Title </label>
<input type="text" name="WeTitle[]" class="form-control" placeholder="e.g. Senior UI/UX Designer" value="" autocomplete="off">
<div class="clearfix"></div><br>
<label class="form-label">Company </label>
<input type="text" name="WeCompany[]" class="form-control" placeholder="e.g. TCS" value="" autocomplete="off" >
<div class="clearfix"></div>
</div>


<div class="form-group col-md-1">
<label class="form-label">Year From</label>
<select class="form-control" name="WeYear[]">
<?php for($i=2022;$i>=1990;$i--){?>    
<option value="<?php echo $i;?>" ><?php echo $i;?></option>
<?php } ?>
</select>    
<div class="clearfix"></div>
</div>

<div class="form-group col-md-1">
<label class="form-label">&nbsp; To</label>
<select class="form-control" name="WeYear2[]">
  <option value="Till Date" >Till Date</option>
<?php for($i=2022;$i>=1990;$i--){?>    
<option value="<?php echo $i;?>" ><?php echo $i;?></option>
<?php } ?>

</select>    
<div class="clearfix"></div>
</div>

<div class="form-group col-md-6">
<label class="form-label">Details </label>
<div class="input-group">
<textarea name="WeDetails[]" class="form-control" placeholder="e.g. In publishing and graphic design," autocomplete="off" style="height: 108px;"></textarea>
<span class="input-group-append">
    <button class="btn btn-secondary" type="button" id="add_more"><i class="fa fa-plus"></i></button>
  </span>
</div>
<div class="clearfix"></div>
</div>
</div>
</div>




<div class="form-group col-lg-12">
    <label class="form-label">Education & Training </label>
</div>
<?php 
$sql_1 = "SELECT * FROM tbl_education_trainings WHERE UserId='$id'";
$row_1 = getList($sql_1);
foreach($row_1 as $result){
 ?>
<div class="form-row"> 
<div class="form-group col-md-4">
<label class="form-label">Title </label>
<input type="text" name="EtTitle[]" class="form-control" placeholder="e.g. Architecure" value="<?php echo $result['EtTitle'];?>" autocomplete="off" >
<div class="clearfix"></div>
<label class="form-label" style="padding-top: 7px;">Degree </label>
<input type="text" name="EtDegree[]" class="form-control" placeholder="e.g. B.Tech" value="<?php echo $result['EtDegree'];?>" autocomplete="off" >
<div class="clearfix"></div>
<label class="form-label" style="padding-top: 7px;">School/College Name </label>
<input type="text" name="EtCollege[]" class="form-control" placeholder="e.g. YCCE" value="<?php echo $result['EtCollege'];?>" autocomplete="off" >
<div class="clearfix"></div>
</div>

<div class="form-group col-md-1">
<label class="form-label">Year From</label>
<select class="form-control" name="EtYear[]">
<?php for($i=2022;$i>=1990;$i--){?>    
<option value="<?php echo $i;?>" <?php if($result['EtYear']==$i){?> selected <?php } ?>><?php echo $i;?></option>
<?php } ?>
</select>    
<div class="clearfix"></div>
</div>

<div class="form-group col-md-1">
<label class="form-label">&nbsp;To </label>
<select class="form-control" name="EtYear2[]">
  <option value="Till Date" <?php if($result['EtYear2']=='Till Date'){?> selected <?php } ?>>Till Date</option>
<?php for($i=2022;$i>=1990;$i--){?>    
<option value="<?php echo $i;?>" <?php if($result['EtYear2']==$i){?> selected <?php } ?>><?php echo $i;?></option>
<?php } ?>

</select>    
<div class="clearfix"></div>
</div>

<div class="form-group col-md-6">
<label class="form-label">Details </label>
<div class="input-group">
<textarea name="EtDetails[]" class="form-control" placeholder="e.g. In publishing and graphic design," autocomplete="off"  style="height: 108px;"><?php echo $result['EtDetails'];?></textarea>
<span class="input-group-append">
    <a onClick="return confirm('Are you sure you want delete this Record');" href="<?php echo $_SERVER['PHP_SELF']; ?>?id=<?php echo $result['id']; ?>&action=deleteedu&uid=<?php echo $_GET['id']; ?>" class="btn btn-danger"><i class="fa fa-times"></i></a>
  </span>
</div>
<div class="clearfix"></div>
</div>
</div>
<?php } ?>

<div id="dynamic_field2">
<div class="form-row"> 
<div class="form-group col-md-4">
<label class="form-label">Title </label>
<input type="text" name="EtTitle[]" class="form-control" placeholder="e.g. Architecure" value="" autocomplete="off" >
<div class="clearfix"></div>
<label class="form-label" style="padding-top: 7px;">Degree </label>
<input type="text" name="EtDegree[]" class="form-control" placeholder="e.g. B.Tech" value="" autocomplete="off" >
<div class="clearfix"></div>
<label class="form-label" style="padding-top: 7px;">School/College Name </label>
<input type="text" name="EtCollege[]" class="form-control" placeholder="e.g. YCCE" value="" autocomplete="off" >
<div class="clearfix"></div>
</div>

<div class="form-group col-md-1">
<label class="form-label">Year From</label>
<select class="form-control" name="EtYear[]">
<?php for($i=2022;$i>=1990;$i--){?>    
<option value="<?php echo $i;?>" ><?php echo $i;?></option>
<?php } ?>
</select>    
<div class="clearfix"></div>
</div>

<div class="form-group col-md-1">
<label class="form-label">&nbsp;To </label>
<select class="form-control" name="EtYear2[]">
  <option value="Till Date" >Till Date</option>
<?php for($i=2022;$i>=1990;$i--){?>    
<option value="<?php echo $i;?>" ><?php echo $i;?></option>
<?php } ?>

</select>    
<div class="clearfix"></div>
</div>

<div class="form-group col-md-6">
<label class="form-label">Details </label>
<div class="input-group">
<textarea name="EtDetails[]" class="form-control" placeholder="e.g. In publishing and graphic design," autocomplete="off"  style="height: 108px;"></textarea>
<span class="input-group-append">
    <button class="btn btn-secondary" type="button" id="add_more2"><i class="fa fa-plus"></i></button>
  </span>
</div>
<div class="clearfix"></div>
</div>
</div>
</div>
 </div> 
</div>

<div id="smartwizard-6-step-3" class="card animated fadeIn">
 <div class="card-body"> 
<div class="form-group col-lg-12">
    <label class="form-label">Certifications </label>
</div>

<?php 
$sql_1 = "SELECT * FROM tbl_certifications WHERE UserId='$id'";
$row_1 = getList($sql_1);
foreach($row_1 as $result){
 ?>
  <div class="form-row">  
<div class="form-group col-md-4">
<label class="form-label">Title </label>
<input type="text" name="CtTitle[]" class="form-control" placeholder="e.g. Senior UI/UX Designer" value="<?php echo $result['CtTitle'];?>" autocomplete="off">
<div class="clearfix"></div>
</div>


<div class="form-group col-md-1">
<label class="form-label">Year </label>
<select class="form-control" name="CtYear[]">
<?php for($i=2022;$i>=1990;$i--){?>    
<option value="<?php echo $i;?>" <?php if($result['CtYear']==$i){?> selected <?php } ?>><?php echo $i;?></option>
<?php } ?>
</select>    
<div class="clearfix"></div>
</div>

<div class="form-group col-md-1">
<label class="form-label">&nbsp; </label>
<select class="form-control" name="CtYear2[]">
  <option value="Till Date" <?php if($result['CtYear2']=='Till Date'){?> selected <?php } ?>>Till Date</option>
<?php for($i=2022;$i>=1990;$i--){?>    
<option value="<?php echo $i;?>" <?php if($result['CtYear2']==$i){?> selected <?php } ?>><?php echo $i;?></option>
<?php } ?>

</select>    
<div class="clearfix"></div>
</div>

<div class="form-group col-md-6">
<label class="form-label">Details </label>
<div class="input-group">
<textarea name="CtDetails[]" class="form-control" placeholder="e.g. In publishing and graphic design," autocomplete="off" style="height: 108px;"><?php echo $result['CtDetails'];?></textarea>
<span class="input-group-append">
    <a onClick="return confirm('Are you sure you want delete this Record');" href="<?php echo $_SERVER['PHP_SELF']; ?>?id=<?php echo $result['id']; ?>&action=deletecert&uid=<?php echo $_GET['id']; ?>" class="btn btn-danger"><i class="fa fa-times"></i></a>
  </span>
</div>
<div class="clearfix"></div>
</div>
</div>
<?php } ?>

<div id="dynamic_field3">
  <div class="form-row">  
<div class="form-group col-md-4">
<label class="form-label">Title </label>
<input type="text" name="CtTitle[]" class="form-control" placeholder="e.g. Senior UI/UX Designer" value="" autocomplete="off">
<div class="clearfix"></div>
</div>


<div class="form-group col-md-1">
<label class="form-label">Year </label>
<select class="form-control" name="CtYear[]">
<?php for($i=2022;$i>=1990;$i--){?>    
<option value="<?php echo $i;?>" ><?php echo $i;?></option>
<?php } ?>
</select>    
<div class="clearfix"></div>
</div>

<div class="form-group col-md-1">
<label class="form-label">&nbsp; </label>
<select class="form-control" name="CtYear2[]">
  <option value="Till Date" >Till Date</option>
<?php for($i=2022;$i>=1990;$i--){?>    
<option value="<?php echo $i;?>" ><?php echo $i;?></option>
<?php } ?>

</select>    
<div class="clearfix"></div>
</div>

<div class="form-group col-md-6">
<label class="form-label">Details </label>
<div class="input-group">
<textarea name="CtDetails[]" class="form-control" placeholder="e.g. In publishing and graphic design," autocomplete="off" style="height: 108px;"></textarea>
<span class="input-group-append">
    <button class="btn btn-secondary" type="button" id="add_more3"><i class="fa fa-plus"></i></button>
  </span>
</div>
<div class="clearfix"></div>
</div>
</div>
</div>

<div class="form-row"> 
<!-- <div class="form-group col-lg-12">
<label class="form-label">Certifications </label>
<textarea name="Certifications" class="form-control" id="editor2" placeholder=""><?php echo $row7["Certifications"]; ?></textarea>
<div class="clearfix"></div>
</div> -->

<div class="form-group col-lg-12">
<label class="form-label">Accomplishment </label>
<textarea name="Accomplishment" class="form-control" id="editor3" placeholder="" style="height: 108px;"><?php echo $row7["Accomplishment"]; ?></textarea>
<div class="clearfix"></div>
</div>

<!-- <div class="form-group col-lg-12">
<label class="form-label">Other Skills </label>
<textarea name="OtherSkills" class="form-control" id="editor4" placeholder=""><?php echo $row7["OtherSkills"]; ?></textarea>
<div class="clearfix"></div>
</div> -->

<div class="form-group col-lg-12">
    <label class="form-label">Other Skills <span class="text-danger">*</span></label>
    <select class="select2-demo form-control" name="OtherSkills[]" id="OtherSkills" multiple required="">

 <?php 
      $q = "select * from tbl_other_skills WHERE Status=1";
      $r = getList($q);
      foreach($r as $rw)
      {
    ?>
      <option <?php if(in_array($rw["id"],$row7['OtherSkills'])) { ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
    <?php } ?>
</select>
</div>

<div class="form-group col-lg-12">
<label class="form-label">Interests </label>
<textarea name="Interests" class="form-control" id="editor5" placeholder="" style="height: 108px;"><?php echo $row7["Interests"]; ?></textarea>
<div class="clearfix"></div>
</div>
 </div>
</div>
</div>


<div id="smartwizard-6-step-4" class="card animated fadeIn">
<div class="card-body">
<div class="form-row"> 
  <div class="form-group col-md-12">
  <label class="form-label"> Profile Photo </label>
<label class="custom-file">
<input type="file" class="custom-file-input" name="Photo" style="opacity: 1;">
<input type="hidden" name="OldPhoto" value="<?php echo $row7['Photo'];?>" id="OldPhoto">
<span class="custom-file-label"></span>
</label>
<?php if($row7['Photo']=='') {} else{?>
  <span id="show_photo">
<div class="ui-feed-icon-container float-left pt-2 mr-3 mb-3"><a href="javascript:void(0)" class="ui-icon ui-feed-icon ion ion-md-close bg-secondary text-white" id="delete_photo"></a><img src="../uploads/<?php echo $row7['Photo'];?>" alt="" class="img-fluid ticket-file-img" style="width: 64px;height: 64px;"></div>
</span>
<?php } ?>
</div>

  <div class="form-group col-md-12">
  <label class="form-label"> Profile Cover Photo </label>
<label class="custom-file">
<input type="file" class="custom-file-input" name="Photo3" style="opacity: 1;">
<input type="hidden" name="OldPhoto3" value="<?php echo $row7['Photo3'];?>" id="OldPhoto3">
<span class="custom-file-label"></span>
</label>
<?php if($row7['Photo3']=='') {} else{?>
  <span id="show_photo4">
<div class="ui-feed-icon-container float-left pt-2 mr-3 mb-3"><a href="javascript:void(0)" class="ui-icon ui-feed-icon ion ion-md-close bg-secondary text-white" id="delete_photo4"></a><img src="../uploads/<?php echo $row7['Photo3'];?>" alt="" class="img-fluid ticket-file-img" style="width: 64px;height: 64px;"></div>
</span>
<?php } ?>
</div>

<div class="form-group col-md-12">
  <label class="form-label"> Upload Resume </label>
<label class="custom-file">
<input type="file" class="custom-file-input" name="File" style="opacity: 1;">
<input type="hidden" name="OldFile" value="<?php echo $row7['File'];?>" id="OldFile">
<span class="custom-file-label"></span>
</label>
<?php if($row7['File']=='') {} else{?>
  <span id="show_photo2">
<div class="ui-feed-icon-container float-left pt-2 mr-3 mb-3"><a href="javascript:void(0)" class="ui-icon ui-feed-icon ion ion-md-close bg-secondary text-white" id="delete_photo2"></a><a href="../uploads/<?php echo $row7['File'];?>" alt="" target="_new"><?php echo $row7['File'];?></a></div>
</span>
<?php } ?>
</div>

<div class="form-group col-md-12">
  <label class="form-label">Image (Multiple) <span class="text-danger">(File size must be less than 2 MB)</span></label>
<label class="custom-file">
<input type="file" class="custom-file-input" id="Photo3" name="Files[]" style="opacity: 1;" multiple="">
<span class="custom-file-label"></span>
</label>
 <span id="show_photo3">
<?php 
  $id = $_SESSION['User']['id'];
  $sql2 = "SELECT * FROM tbl_multiple_images WHERE UserId='$id'";
  $res2 = $conn->query($sql2);
  $rncnt = mysqli_num_rows($res2);
  if($rncnt > 0){
    while($row2 = $res2->fetch_assoc()){?>
    <input type="hidden" name="OldMulImage" id="OldMulImage<?php echo $row2["id"]; ?>" value="<?php echo $row2["Files"]; ?>">
<div class="ui-feed-icon-container float-left pt-2 mr-3 mb-3"><a href="javascript:void(0)" class="ui-icon ui-feed-icon ion ion-md-close bg-secondary text-white" onclick="delete_photo2(<?php echo $row2["id"]; ?>,<?php echo $_GET["id"]; ?>)"></a><img src="../uploads/<?php echo $row2['Files'];?>" alt="" class="img-fluid ticket-file-img" style="width: 64px;height: 64px;"></div>
<?php }} ?>
</span>
</div>

  </div>
</div>
</div>

<div id="smartwizard-6-step-5" class="card animated fadeIn">
<div class="card-body">
<div class="form-row">  
<div class="form-group col-md-6">
<label class="form-label">Youtube Video Link 1 </label>
<input type="text" name="VideoLink1" class="form-control" placeholder="e.g.,0cD4XO9Pj1s" value="<?php echo $row7["VideoLink1"]; ?>" autocomplete="off" >
<div class="clearfix"></div>
</div>

 <div class="form-group col-md-6">
<label class="form-label">Youtube Video Link 2 </label>
<input type="text" name="VideoLink2" class="form-control" placeholder="e.g.,0cD4XO9Pj1s" value="<?php echo $row7["VideoLink2"]; ?>" autocomplete="off" >
<div class="clearfix"></div>
</div>

 <div class="form-group col-md-6">
<label class="form-label">Youtube Video Link 3 </label>
<input type="text" name="VideoLink3" class="form-control" placeholder="e.g.,0cD4XO9Pj1s" value="<?php echo $row7["VideoLink3"]; ?>" autocomplete="off" >
<div class="clearfix"></div>
</div>

 <div class="form-group col-md-6">
<label class="form-label">Youtube Video Link 4 </label>
<input type="text" name="VideoLink4" class="form-control" placeholder="e.g.,0cD4XO9Pj1s" value="<?php echo $row7["VideoLink4"]; ?>" autocomplete="off" >
<div class="clearfix"></div>
</div>
</div>
</div>
</div>  
<!--End Wizard-->
</div>
</form>
</div>
</div>
</div>

                                       
                                        
                                    </div>
                                </div>
</div>

<?php include_once 'footer.php'; ?>
</div>
</div>
</div>
<div class="layout-overlay layout-sidenav-toggle"></div>
</div>


<?php include_once 'footer_script.php'; ?>
 <script>
        CKEDITOR.replace( 'editor1');
</script>
<script type="text/javascript">
  function myFunction() {

  var x = document.getElementById("OldPassword");
  if (x.type === "password") {
    x.type = "text";
      $('.show4').html('<i class="fa fa-eye-slash" aria-hidden="true"></i>');
  } else {
    x.type = "password";
      $('.show4').html('<i class="fa fa-eye" aria-hidden="true"></i>');
  }
}
function myFunction2() {

  var x = document.getElementById("Password");
  if (x.type === "password") {
    x.type = "text";
      $('.show2').html('<i class="fa fa-eye-slash" aria-hidden="true"></i>');
  } else {
    x.type = "password";
      $('.show2').html('<i class="fa fa-eye" aria-hidden="true"></i>');
  }
}

function myFunction3() {

  var x = document.getElementById("ConfirmPassword");
  if (x.type === "password") {
    x.type = "text";
      $('.show3').html('<i class="fa fa-eye-slash" aria-hidden="true"></i>');
  } else {
    x.type = "password";
      $('.show3').html('<i class="fa fa-eye" aria-hidden="true"></i>');
  }
}
  function isNumberKey(evt){ 
    var charCode = (evt.which) ? evt.which : evt.keyCode
        if (charCode != 46 && charCode > 31 && (charCode < 48 || charCode > 57))
        return false;
    return true;
}

  function error_toast(){
    var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
   $.growl.error({
      title:    'Error',
      message:  'Email Id / Phone No Already Exists',
      location: isRtl ? 'tl' : 'tr'
    });
  }
    function success_toast(){
    var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
   $.growl.success({
      title:    'Success',
      message:  'Saved Successfully...',
      location: isRtl ? 'tl' : 'tr'
    });
  }

  function getBatch(val){
    var action = "getBatch";
    $.ajax({
    url:"ajax_files/ajax_dropdown.php",
    method:"POST",
    data : {action:action,id:val},
    success:function(data)
    {
      $('#BatchId').html(data);
    }
    });
  }
  
   function showProdImages(pid){
  var action = "showProdImages";
    $.ajax({
    url:"ajax_files/ajax_recruiter.php",
    method:"POST",
    data : {action:action,id:pid},
    success:function(data)
    {
      $('#show_photo3').html(data);
    }
    });
}

function delete_photo2(id,pid){
  if(confirm("Are you sure you want to delete Photo?"))  
           {  
             var action = "deletePhoto3";
            
             var Photo = $('#OldMulImage'+id).val();
             $.ajax({
    url:"ajax_files/ajax_recruiter.php",
    method:"POST",
    data : {action:action,id:id,pid:pid,Photo:Photo},
    success:function(data)
    {
      
      $('#OldMulImage'+id).val('');
      showProdImages(pid);
      var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
   $.growl.success({
      title:    'Success',
      message:  data,
      location: isRtl ? 'tl' : 'tr'
    });

    }
    });
           }
}
   $(document).ready(function(){
   

$(document).on("click", "#delete_photo", function(event){
event.preventDefault();  
if(confirm("Are you sure you want to delete Profile Photo?"))  
           {  
             var action = "deletePhoto";
             var id = $('#userid').val();
             var Photo = $('#OldPhoto').val();
             $.ajax({
    url:"ajax_files/ajax_recruiter.php",
    method:"POST",
    data : {action:action,id:id,Photo:Photo},
    success:function(data)
    {

      $('#show_photo').hide();
      var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
   $.growl.success({
      title:    'Success',
      message:  data,
      location: isRtl ? 'tl' : 'tr'
    });

    }
    });
           }

   });

$(document).on("click", "#delete_photo2", function(event){
event.preventDefault();  
if(confirm("Are you sure you want to delete Document?"))  
           {  
             var action = "deleteDoc";
             var id = $('#userid').val();
             var Photo = $('#OldFile').val();
             $.ajax({
    url:"ajax_files/ajax_recruiter.php",
    method:"POST",
    data : {action:action,id:id,Photo:Photo},
    success:function(data)
    {

      $('#show_photo2').hide();
      var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
   $.growl.success({
      title:    'Success',
      message:  data,
      location: isRtl ? 'tl' : 'tr'
    });

    }
    });
           }

   });

$(document).on("click", "#delete_photo4", function(event){
event.preventDefault();  
if(confirm("Are you sure you want to delete Profile Cover Photo?"))  
           {  
             var action = "deletePhoto4";
             var id = $('#userid').val();
             var Photo = $('#OldPhoto3').val();
             $.ajax({
    url:"ajax_files/ajax_recruiter.php",
    method:"POST",
    data : {action:action,id:id,Photo:Photo},
    success:function(data)
    {

      $('#show_photo4').hide();
      var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
   $.growl.success({
      title:    'Success',
      message:  data,
      location: isRtl ? 'tl' : 'tr'
    });

    }
    });
           }

   });
   $(document).on("change", "#CountryId", function(event){
  var val = this.value;
   var action = "getState";
    $.ajax({
    url:"ajax_files/ajax_dropdown.php",
    method:"POST",
    data : {action:action,id:val},
    success:function(data)
    {
      $('#StateId').html(data);
    }
    });

 });

         $(document).on("change", "#StateId", function(event){
  var val = this.value;
   var action = "getCity";
    $.ajax({
    url:"ajax_files/ajax_dropdown.php",
    method:"POST",
    data : {action:action,id:val},
    success:function(data)
    {
      $('#CityId').html(data);
    }
    });
 });

      

         $(document).on("change", "#CatId", function(event){
  var val = this.value;
   var action = "getSkills";
    $.ajax({
    url:"ajax_files/ajax_dropdown.php",
    method:"POST",
    data : {action:action,id:val}, 
    success:function(data)
    {
      $('#SkillId').html(data);
    }
    });

 });

          var i=1;  
          $('#add_more').click(function(){  
           i++;  
           var html = '';
           html+='<div class="form-row" id="row'+i+'">'; 
           html+='<div class="form-group col-md-4">'; 
           html+='<label class="form-label">Title </label>'; 
           html+='<input type="text" name="WeTitle[]" class="form-control" placeholder="e.g. Senior UI/UX Designer" value="" autocomplete="off">'; 
          html+='<div class="clearfix"></div><br>';
html+='<label class="form-label">Company </label>'; 
html+='<input type="text" name="WeCompany[]" class="form-control" placeholder="e.g. TCS" value="" autocomplete="off" >'; 
html+='<div class="clearfix"></div>'; 
          html+='</div>'; 
           html+='<div class="form-group col-md-1">'; 
          html+='<label class="form-label">Year From</label>'; 
          html+='<select class="form-control" name="WeYear[]">'; 
          html+='<option value="2022">2022</option><option value="2021">2021</option><option value="2020">2020</option><option value="2019">2019</option> <option value="2018">2018</option><option value="2017">2017</option><option value="2016">2016</option> <option value="2015">2015</option> <option value="2014">2014</option> <option value="2013">2013</option><option value="2012">2012</option><option value="2011">2011</option><option value="2010">2010</option><option value="2009">2009</option><option value="2008">2008</option><option value="2007">2007</option><option value="2006">2006</option><option value="2005">2005</option><option value="2004">2004</option><option value="2003">2003</option><option value="2002">2002</option> <option value="2001">2001</option> <option value="2000">2000</option><option value="1999">1999</option>  <option value="1998">1998</option>   <option value="1997">1997</option>   <option value="1996">1996</option>  <option value="1995">1995</option>  <option value="1994">1994</option> <option value="1993">1993</option>  <option value="1992">1992</option>  <option value="1991">1991</option> <option value="1990">1990</option>'; 
            html+='</select>'; 
          html+='<div class="clearfix"></div>'; 
          html+='</div>'; 
          html+='<div class="form-group col-md-1">'; 
          html+='<label class="form-label">&nbsp;To </label>'; 
          html+='<select class="form-control" name="WeYear2[]">'; 
          html+='<option value="Till Date" >Till Date</option><option value="2022">2022</option><option value="2021">2021</option><option value="2020">2020</option><option value="2019">2019</option> <option value="2018">2018</option><option value="2017">2017</option><option value="2016">2016</option> <option value="2015">2015</option> <option value="2014">2014</option> <option value="2013">2013</option><option value="2012">2012</option><option value="2011">2011</option><option value="2010">2010</option><option value="2009">2009</option><option value="2008">2008</option><option value="2007">2007</option><option value="2006">2006</option><option value="2005">2005</option><option value="2004">2004</option><option value="2003">2003</option><option value="2002">2002</option> <option value="2001">2001</option> <option value="2000">2000</option><option value="1999">1999</option>  <option value="1998">1998</option>   <option value="1997">1997</option>   <option value="1996">1996</option>  <option value="1995">1995</option>  <option value="1994">1994</option> <option value="1993">1993</option>  <option value="1992">1992</option>  <option value="1991">1991</option> <option value="1990">1990</option>'; 
            html+='</select>'; 
          html+='<div class="clearfix"></div>'; 
          html+='</div>'; 
          html+='<div class="form-group col-md-6">'; 
          html+='<label class="form-label">Details </label>'; 
          html+='<div class="input-group">'; 
          html+='<textarea name="WeDetails[]" class="form-control" placeholder="e.g. In publishing and graphic design," autocomplete="off" style="height: 108px;"></textarea>'; 
          html+='<span class="input-group-append">'; 
              html+='<button class="btn btn-danger btn_remove" type="button" id="'+i+'"><i class="fa fa-times"></i></button>'; 
            html+='</span>'; 
          html+='</div>'; 
          html+='<div class="clearfix"></div>'; 
          html+='</div>';
           html+='</div>';
           $('#dynamic_field').append(html);
        });  

      $(document).on('click', '.btn_remove', function(){  
           var button_id = $(this).attr("id");  
           if(confirm("Are you sure you want to delete?"))  
           { 
           $('#row'+button_id+'').remove();  
           }
      }); 


      var i2=1;  
          $('#add_more2').click(function(){  
           i2++;  
           var html = '';
           html+='<div class="form-row" id="row2'+i2+'">'; 
           html+='<div class="form-group col-md-4">'; 
           html+='<label class="form-label">Title </label>'; 
           html+='<input type="text" name="EtTitle[]" class="form-control" placeholder="e.g. Architecure" value="" autocomplete="off">'; 
          html+='<div class="clearfix"></div>'; 
           html+='<label class="form-label" style="padding-top: 7px;">Degree </label>'; 
 html+='<input type="text" name="EtDegree[]" class="form-control" placeholder="e.g. B.Tech" value="" autocomplete="off" >'; 
 html+='<div class="clearfix"></div>'; 
 html+='<label class="form-label" style="padding-top: 7px;">School/College Name </label>'; 
 html+='<input type="text" name="EtCollege[]" class="form-control" placeholder="e.g. YCCE" value="" autocomplete="off" >'; 
 html+='<div class="clearfix"></div>'; 
          html+='</div>'; 
          html+='<div class="form-group col-md-1">'; 
          html+='<label class="form-label">Year </label>'; 
          html+='<select class="form-control" name="EtYear[]">'; 
          html+='<option value="2022">2022</option><option value="2021">2021</option><option value="2020">2020</option><option value="2019">2019</option> <option value="2018">2018</option><option value="2017">2017</option><option value="2016">2016</option> <option value="2015">2015</option> <option value="2014">2014</option> <option value="2013">2013</option><option value="2012">2012</option><option value="2011">2011</option><option value="2010">2010</option><option value="2009">2009</option><option value="2008">2008</option><option value="2007">2007</option><option value="2006">2006</option><option value="2005">2005</option><option value="2004">2004</option><option value="2003">2003</option><option value="2002">2002</option> <option value="2001">2001</option> <option value="2000">2000</option><option value="1999">1999</option>  <option value="1998">1998</option>   <option value="1997">1997</option>   <option value="1996">1996</option>  <option value="1995">1995</option>  <option value="1994">1994</option> <option value="1993">1993</option>  <option value="1992">1992</option>  <option value="1991">1991</option> <option value="1990">1990</option>'; 
            html+='</select>'; 
          html+='<div class="clearfix"></div>'; 
          html+='</div>'; 
          html+='<div class="form-group col-md-1">'; 
          html+='<label class="form-label">&nbsp; </label>'; 
          html+='<select class="form-control" name="EtYear2[]">'; 
          html+='<option value="Till Date" >Till Date</option><option value="2022">2022</option><option value="2021">2021</option><option value="2020">2020</option><option value="2019">2019</option> <option value="2018">2018</option><option value="2017">2017</option><option value="2016">2016</option> <option value="2015">2015</option> <option value="2014">2014</option> <option value="2013">2013</option><option value="2012">2012</option><option value="2011">2011</option><option value="2010">2010</option><option value="2009">2009</option><option value="2008">2008</option><option value="2007">2007</option><option value="2006">2006</option><option value="2005">2005</option><option value="2004">2004</option><option value="2003">2003</option><option value="2002">2002</option> <option value="2001">2001</option> <option value="2000">2000</option><option value="1999">1999</option>  <option value="1998">1998</option>   <option value="1997">1997</option>   <option value="1996">1996</option>  <option value="1995">1995</option>  <option value="1994">1994</option> <option value="1993">1993</option>  <option value="1992">1992</option>  <option value="1991">1991</option> <option value="1990">1990</option>'; 
            html+='</select>'; 
          html+='<div class="clearfix"></div>'; 
          html+='</div>'; 
          html+='<div class="form-group col-md-6">'; 
          html+='<label class="form-label">Details </label>'; 
          html+='<div class="input-group">'; 
          html+='<textarea name="EtDetails[]" class="form-control" placeholder="e.g. In publishing and graphic design," autocomplete="off" style="height: 108px;"></textarea>'; 
          html+='<span class="input-group-append">'; 
              html+='<button class="btn btn-danger btn_remove2" type="button" id="'+i2+'"><i class="fa fa-times"></i></button>'; 
            html+='</span>'; 
          html+='</div>'; 
          html+='<div class="clearfix"></div>'; 
          html+='</div>';
           html+='</div>';
           $('#dynamic_field2').append(html);
        });  

      $(document).on('click', '.btn_remove2', function(){  
           var button_id = $(this).attr("id");  
           if(confirm("Are you sure you want to delete?"))  
           { 
           $('#row2'+button_id+'').remove();  
           }
      }); 


 var i3=1;  
          $('#add_more3').click(function(){  
           i3++;  
           var html = '';
           html+='<div class="form-row" id="row3'+i3+'">'; 
           html+='<div class="form-group col-md-4">'; 
           html+='<label class="form-label">Title </label>'; 
           html+='<input type="text" name="CtTitle[]" class="form-control" placeholder="e.g. Architecure" value="" autocomplete="off">'; 
          html+='<div class="clearfix"></div>'; 
          html+='</div>'; 
          html+='<div class="form-group col-md-1">'; 
          html+='<label class="form-label">Year </label>'; 
          html+='<select class="form-control" name="CtYear[]">'; 
          html+='<option value="2022">2022</option><option value="2021">2021</option><option value="2020">2020</option><option value="2019">2019</option> <option value="2018">2018</option><option value="2017">2017</option><option value="2016">2016</option> <option value="2015">2015</option> <option value="2014">2014</option> <option value="2013">2013</option><option value="2012">2012</option><option value="2011">2011</option><option value="2010">2010</option><option value="2009">2009</option><option value="2008">2008</option><option value="2007">2007</option><option value="2006">2006</option><option value="2005">2005</option><option value="2004">2004</option><option value="2003">2003</option><option value="2002">2002</option> <option value="2001">2001</option> <option value="2000">2000</option><option value="1999">1999</option>  <option value="1998">1998</option>   <option value="1997">1997</option>   <option value="1996">1996</option>  <option value="1995">1995</option>  <option value="1994">1994</option> <option value="1993">1993</option>  <option value="1992">1992</option>  <option value="1991">1991</option> <option value="1990">1990</option>'; 
            html+='</select>'; 
          html+='<div class="clearfix"></div>'; 
          html+='</div>'; 
          html+='<div class="form-group col-md-1">'; 
          html+='<label class="form-label">&nbsp; </label>'; 
          html+='<select class="form-control" name="CtYear2[]">'; 
          html+='<option value="Till Date" >Till Date</option><option value="2022">2022</option><option value="2021">2021</option><option value="2020">2020</option><option value="2019">2019</option> <option value="2018">2018</option><option value="2017">2017</option><option value="2016">2016</option> <option value="2015">2015</option> <option value="2014">2014</option> <option value="2013">2013</option><option value="2012">2012</option><option value="2011">2011</option><option value="2010">2010</option><option value="2009">2009</option><option value="2008">2008</option><option value="2007">2007</option><option value="2006">2006</option><option value="2005">2005</option><option value="2004">2004</option><option value="2003">2003</option><option value="2002">2002</option> <option value="2001">2001</option> <option value="2000">2000</option><option value="1999">1999</option>  <option value="1998">1998</option>   <option value="1997">1997</option>   <option value="1996">1996</option>  <option value="1995">1995</option>  <option value="1994">1994</option> <option value="1993">1993</option>  <option value="1992">1992</option>  <option value="1991">1991</option> <option value="1990">1990</option>'; 
            html+='</select>'; 
          html+='<div class="clearfix"></div>'; 
          html+='</div>'; 
          html+='<div class="form-group col-md-6">'; 
          html+='<label class="form-label">Details </label>'; 
          html+='<div class="input-group">'; 
          html+='<textarea name="CtDetails[]" class="form-control" placeholder="e.g. In publishing and graphic design," autocomplete="off" style="height: 108px;"></textarea>'; 
          html+='<span class="input-group-append">'; 
              html+='<button class="btn btn-danger btn_remove3" type="button" id="'+i3+'"><i class="fa fa-times"></i></button>'; 
            html+='</span>'; 
          html+='</div>'; 
          html+='<div class="clearfix"></div>'; 
          html+='</div>';
           html+='</div>';
           $('#dynamic_field3').append(html);
        });  

      $(document).on('click', '.btn_remove3', function(){  
           var button_id = $(this).attr("id");  
           if(confirm("Are you sure you want to delete?"))  
           { 
           $('#row3'+button_id+'').remove();  
           }
      }); 

});
</script>
</body>
</html>