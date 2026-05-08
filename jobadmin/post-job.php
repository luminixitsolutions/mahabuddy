<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage="Job-Post";
$Page = "Post-Job";

?>
<!DOCTYPE html>
<html lang="en" class="default-style layout-fixed layout-navbar-fixed">
<head>
<title><?php echo $Proj_Title; ?> - Post Job</title>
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
$sql7 = "SELECT * FROM tbl_post_jobs WHERE id='$id'";
$res7 = $conn->query($sql7);
$row7 = $res7->fetch_assoc();
$row7['SkillId'] = explode(",",$row7['SkillId']);
//$row7['JobType'] = explode(",",$row7['JobType']);
if($_GET['id']){
    $EndDate = $row7['EndDate'];
    $CompName = $row7['CompName'];
    $CompSize = $row7['CompSize'];
    $FoundedIn = $row7['FoundedIn'];
    $Phone = $row7['Phone'];
    $EmailId = $row7['EmailId'];
    $Website = $row7['Website'];
    $Industry = $row7['Industry'];
}
else{
  $EndDate = date('Y-m-d');  
  $CompName = $row77['CompName'];
    $CompSize = $row77['CompSize'];
    $FoundedIn = $row77['FoundedIn'];
    $Phone = $row77['Phone'];
    $EmailId = $row77['EmailId'];
    $Website = $row77['Website'];
    $Industry = $row77['Industry'];
}
?>

<?php 
  if(isset($_POST['submit'])){
$CompId = $_POST['CompId'];
$CatId = $_POST['CatId'];
$SkillId = implode(",",$_POST['SkillId']);
//$JobType = implode(",",$_POST['JobType']);
$JobType = addslashes(trim($_POST['JobType']));
$MinSalary = $_POST['MinSalary'];
$MaxSalary = $_POST['MaxSalary'];
$Title = addslashes(trim($_POST['Title']));
$Details = addslashes(trim($_POST['Details']));
$FreshExp = addslashes(trim($_POST['FreshExp']));
$JobLocation = addslashes(trim($_POST['JobLocation'])); 
$Skills = addslashes(trim($_POST['Skills']));
$JobMap = addslashes(trim($_POST['JobMap']));
$Experience = addslashes(trim($_POST['Experience'])); 
$Vaccancy = addslashes(trim($_POST['Vaccancy']));
$Education = addslashes(trim($_POST['Education']));
$StateId = addslashes($_POST['StateId']);
$Sponsered = addslashes($_POST['Sponsered']);
$JobCategory = addslashes($_POST['JobCategory']);
//echo $Sponsered;exit();
if($Sponsered == 0){
$DayAmt = 0;
$MonthAmt = 0;
$CurrDate = addslashes($_POST['CurrDate']);
$EndDate = '';
$PkgType = 0;
$Amount = 0;
$PayStatus = 0;
}
else{
$DayAmt = addslashes($_POST['DayAmt']);
$MonthAmt = addslashes($_POST['MonthAmt']);
$CurrDate = addslashes($_POST['CurrDate']);
$EndDate = addslashes($_POST['EndDate']);
$PkgType = addslashes($_POST['PkgType']);
$Amount = addslashes($_POST['Amount']);    
$PayStatus = 1;
}

$CityId = addslashes($_POST['CityId']);
$CompName = addslashes($_POST['CompName']);
$CompSize = addslashes($_POST['CompSize']);
$FoundedIn = addslashes($_POST['FoundedIn']);
$Phone = addslashes($_POST['Phone']);
$EmailId = addslashes($_POST['EmailId']);
$Website = addslashes($_POST['Website']);
$Industry = addslashes(trim($_POST['Industry']));
$Status = $_POST['Status'];
$CreatedDate = date('Y-m-d');
 function php_slug($string)  
     {  
          $slug = preg_replace('/[^a-z0-9-]+/', '-', trim(strtolower($string)));  
          return $slug;  
     }

 $url = php_slug($Title);

if($_GET['id']==''){
    $qx = "INSERT INTO tbl_post_jobs SET CompId='$CompId',Title='$Title',CatId='$CatId',SkillId='$SkillId',FreshExp='$FreshExp',JobMap='$JobMap',MinSalary='$MinSalary',MaxSalary='$MaxSalary',Experience='$Experience',Vaccancy='$Vaccancy',Details='$Details',JobType='$JobType',JobLocation='$JobLocation',StateId='$StateId',CityId='$CityId',Sponsered='$Sponsered',DayAmt='$DayAmt',MonthAmt='$MonthAmt',CurrDate='$CurrDate',EndDate='$EndDate',PkgType='$PkgType',Amount='$Amount',Status='$Status',PayStatus='$PayStatus',Education='$Education',CreatedBy='$user_id',CreatedDate='$CreatedDate',url='$url',CompName='$CompName',CompSize='$CompSize',FoundedIn='$FoundedIn',Phone='$Phone',EmailId='$EmailId',Website='$Website',Industry='$Industry',JobCategory='$JobCategory'";
  $conn->query($qx);
  $jobid = mysqli_insert_id($conn);
 
    echo "<script>alert('Post Job Added Successfully!');window.location.href='view-job-posts.php';</script>";
  
  
}
else{
     $query2 = "UPDATE tbl_post_jobs SET CompId='$CompId',Title='$Title',CatId='$CatId',SkillId='$SkillId',FreshExp='$FreshExp',JobMap='$JobMap',MinSalary='$MinSalary',MaxSalary='$MaxSalary',Experience='$Experience',Vaccancy='$Vaccancy',Details='$Details',JobType='$JobType',JobLocation='$JobLocation',Education='$Education',StateId='$StateId',CityId='$CityId',Sponsered='$Sponsered',DayAmt='$DayAmt',MonthAmt='$MonthAmt',CurrDate='$CurrDate',EndDate='$EndDate',PkgType='$PkgType',Amount='$Amount',Status='$Status',PayStatus='$PayStatus',ModifiedBy='$user_id',ModifiedDate='$ModifiedDate',url='$url',CompName='$CompName',CompSize='$CompSize',FoundedIn='$FoundedIn',Phone='$Phone',EmailId='$EmailId',Website='$Website',Industry='$Industry',JobCategory='$JobCategory' WHERE id = '$id'";
  $conn->query($query2);
  $jobid = $id;
  
    echo "<script>alert('Post Job Updated Successfully!');window.location.href='view-job-posts.php';</script>";
  
  }
 
}

 ?>

<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">Post Job</h4>


<div class="card mb-4">
<div class="card-body">
<div id="alert_message"></div>
<form id="smartwizard-6" novalidate="novalidate" action="" method="POST" enctype="multipart/form-data" autocomplete="off">
<ul class="card px-4 pt-3 mb-3">
<li>
<a href="#smartwizard-6-step-1" class="mb-3">
<span class="sw-done-icon ion ion-md-checkmark"></span>
<span class="sw-number">1</span>
<div class="text-muted small">FIRST STEP</div>
Job Info
</a>
</li>
<li>
<a href="#smartwizard-6-step-2" class="mb-3">
<span class="sw-done-icon ion ion-md-checkmark"></span>
<span class="sw-number">2</span>
<div class="text-muted small">SECOND STEP</div>
Job Details
</a>
</li>
<li>
<a href="#smartwizard-6-step-3" class="mb-3">
<span class="sw-done-icon ion ion-md-checkmark"></span>
<span class="sw-number">3</span>
<div class="text-muted small">THIRD STEP</div>
Company Details
</a>
</li>
<li>
<a href="#smartwizard-6-step-4" class="mb-3">
<span class="sw-done-icon ion ion-md-checkmark"></span>
<span class="sw-number">4</span>
<div class="text-muted small">FOURTH STEP</div>
Work Experience 
</a>
</li>
<!-- <li>
<a href="#smartwizard-6-step-5" class="mb-3">
<span class="sw-done-icon ion ion-md-checkmark"></span>
<span class="sw-number">5</span>
<div class="text-muted small">FIFTH STEP</div>
Payment
</a>
</li> -->
</ul>
<div class="mb-3">
<div id="smartwizard-6-step-1" class="card animated fadeIn">
<div class="card-body">    
<div class="form-row">
<div class="form-group col-lg-12">
    <label class="form-label">Company Name <span class="text-danger">*</span></label>
    <select class="select2-demo form-control" name="CompId" id="CompId" required="">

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

 <div class="form-group col-lg-12">
  <label for="example-value">Job Title <span class="text-danger">*</span></label>
  <input type="text" name="Title" class="form-control" value="<?php echo $row7['Title']; ?>" placeholder="Job Title" required>
</div>


<div class="form-group col-lg-12">
<label class="form-label">Category <span class="text-danger">*</span></label>
    <select class="select2-demo form-control" name="CatId" id="CatId" required>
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
    <label class="form-label">Skills <span class="text-danger">*</span></label>
    <select class="select2-demo form-control" name="SkillId[]" id="SkillId" multiple required>

 <?php 
      $q = "select * from tbl_other_skills WHERE Status=1";
      $r = getList($q);
      foreach($r as $rw)
      {
    ?>
      <option <?php if(in_array($rw["id"],$row7['SkillId'])) { ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
    <?php } ?>
</select>
</div>

 <div class="form-group col-lg-6">
<label for="form-label">Job Category</label>
<select class="form-control" id="exampleFormControlSelect1" name="JobCategory" required>
<?php 
      $q = "select * from tbl_common_master WHERE Status=1 AND Roll=4";
      $r = getList($q);
      foreach($r as $rw)
      {
    ?>
      <option <?php if($row7['JobCategory']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
    <?php } ?>  

</select>
</div>    

 <div class="form-group col-lg-6">
<label for="form-label">Job Type</label>
<select class="form-control" id="exampleFormControlSelect1" name="JobType" required>
<?php 
      $q = "select * from tbl_job_types WHERE Status=1";
      $r = getList($q);
      foreach($r as $rw)
      {
    ?>
      <option <?php if($row7['JobType']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
    <?php } ?>  

</select>
</div>       
</div>
</div>
</div>



<div id="smartwizard-6-step-2" class="card animated fadeIn">
<div class="card-body">
 <div class="form-row">   
<div class="form-group col-md-6">
    <label class="form-label">State <span class="text-danger">*</span></label>
<select class="form-control" id="StateId" name="StateId" required>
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
  <div class="form-group col-md-6">
      <label class="form-label">City/District </label>
<select class="form-control" id="CityId" name="CityId" required>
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

 <div class="form-group col-lg-6">
                                <label for="form-label">Job Location <span class="text-danger">*</span></label>
                                <input type="text" name="JobLocation" class="form-control" value="<?php echo $row7['JobLocation']; ?>" placeholder="Job Location" required>
                            </div>
                            <div class="form-group col-lg-6">
                                <label for="form-label">Job Vacancy <span class="text-danger">*</span></label>
                                <input type="text" name="Vaccancy" value="<?php echo $row7['Vaccancy']; ?>" class="form-control" value="" placeholder="Job Vacancy" required >
                            </div>
                             <div class="form-group col-lg-6">
                                <label for="form-label">Min Salary<span class="text-danger">*</span></label>
                                <input type="text" placeholder="e.g. 10000" name="MinSalary" value="<?php echo $row7["MinSalary"]; ?>"  class="form-control" required>
                            </div>
                             <div class="form-group col-lg-6">
                                <label for="form-label">Max Salary</label>
                                <input type="text" type="text" placeholder="e.g. 20000" name="MaxSalary" value="<?php echo $row7["MaxSalary"]; ?>"  class="form-control" required>
                            </div>
                             <div class="form-group col-lg-12">
                                <label for="form-label">Job Description <span class="text-danger">*</span></label>
                                <textarea id="editor1" name="Details" class="form-control" required><?php echo $row7['Details']; ?></textarea>
                            </div>

                            <!--   <div class="form-group col-lg-12">
                                <label for="example-value">Required Skills and Abilities </label>
                                <textarea id="editor2" name="Skills" class="form-control"><?php echo $row7["Skills"]; ?></textarea>
                            </div>
 -->
                                <div class="form-group col-lg-12">
                            <label for="form-label">Jobs Location Embedded Map Code </label>
                            <textarea class="form-control" name="JobMap"><?php echo $row7['JobMap']; ?></textarea>
                        </div>




<div class="form-group col-md-12">
<label class="form-label">Status <span class="text-danger">*</span></label>
  <select class="form-control" id="Status" name="Status" >
<!-- <option selected="" disabled="" value="">Select Status</option> -->
<option value="1" <?php if($row7["Status"]=='1') {?> selected <?php } ?>>Active</option>
<option value="0" <?php if($row7["Status"]=='0') {?> selected <?php } ?>>Inctive</option>
</select>
<div class="clearfix"></div>
</div>
</div>
</div>
</div>

<div id="smartwizard-6-step-3" class="card animated fadeIn">
 <div class="card-body">
 <div class="form-row">     
<div class="form-group col-md-12">
<label class="form-label">Company Name <span class="text-danger">*</span></label>
<input type="text" name="CompName" id="CompName" class="form-control" placeholder="Company Name" value="<?php echo $CompName; ?>" autocomplete="off" required>
</div>

<div class="form-group col-md-6">
<label class="form-label">Email Id <span class="text-danger">*</span></label>
<input type="email" name="EmailId" id="EmailId" class="form-control" placeholder="Email Id" value="<?php echo $EmailId; ?>" autocomplete="off" required>
<div class="clearfix"></div>
</div>
<div class="form-group col-md-6">
<label class="form-label">Mobile No <span class="text-danger">*</span></label>
<input type="text" name="Phone" id="Phone" class="form-control" placeholder="Mobile No" value="<?php echo $Phone; ?>" required>
<div class="clearfix"></div>
</div>



<div class="form-group col-md-6">
<label class="form-label">Company size <span class="text-danger">*</span></label>
<input type="text" name="CompSize" list="DataList" id="CompSize" class="form-control" placeholder="" value="<?php echo $CompSize; ?>" required>
 <datalist id="DataList">
  <?php
    $sql = "SELECT DISTINCT(CompSize) As CompSize FROM tbl_users";
    $row = getList($sql);
    foreach($row as $result){?>    
    <option value="<?php echo $result['CompSize']; ?>">
  <?php } ?>
</datalist>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-6">
<label class="form-label">Founded in <span class="text-danger">*</span></label>
<input type="text" name="FoundedIn" list="DataList2" id="FoundedIn" class="form-control" placeholder="e.g. 2015" value="<?php echo $FoundedIn; ?>" required>
<datalist id="DataList2">
  <?php
    $sql = "SELECT DISTINCT(FoundedIn) As FoundedIn FROM tbl_users";
    $row = getList($sql);
    foreach($row as $result){?>    
    <option value="<?php echo $result['FoundedIn']; ?>">
  <?php } ?>
</datalist>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-6">
<label class="form-label">Industry <span class="text-danger">*</span></label>
<input type="text" name="Industry" id="Industry" class="form-control" placeholder="" value="<?php echo $Industry; ?>" required>

<div class="clearfix"></div>
</div>

<div class="form-group col-md-6">
<label class="form-label">Website <span class="text-danger">*</span></label>
<input type="text" name="Website" id="Website" class="form-control" placeholder="" value="<?php echo $Website; ?>" required>

<div class="clearfix"></div>
</div>
</div>
</div>

</div>

<div id="smartwizard-6-step-4" class="card animated fadeIn">
<div class="card-body">
<div class="form-row">  
<div class="form-group col-md-6">
<label class="form-label">Fresher/Experience <span class="text-danger">*</span></label>
  <select class="form-control" id="FreshExp" name="FreshExp" required>
<option selected="" disabled="" value="">Select </option>
<option value="1" <?php if($row7["FreshExp"]=='1') {?> selected <?php } ?>>Fresher</option>
<option value="2" <?php if($row7["FreshExp"]=='2') {?> selected <?php } ?>>Experience</option>
</select>
<div class="clearfix"></div>
</div>

<!-- <div class="form-group col-md-6">
<label class="form-label">Experience <span class="text-danger">*</span></label>
<select class="form-control" id="Experience" name="Experience" required>
<option selected="" disabled="" value="">Select Experience</option>
<option value="No Experience" <?php if($row7["Experience"]=='No Experience') {?> selected <?php } ?>>No Experience</option>
<option value="Entry-Level" <?php if($row7["Experience"]=='Entry-Level') {?> selected <?php } ?>>Entry-Level</option>
<option value="Mid-Level" <?php if($row7["Experience"]=='Mid-Level') {?> selected <?php } ?>>Mid-Level</option>
<option value="Senior-Level" <?php if($row7["Experience"]=='Senior-Level') {?> selected <?php } ?>>Senior-Level</option>
<option value="Manager / Executive" <?php if($row7["Experience"]=='Manager / Executive') {?> selected <?php } ?>>Manager / Executive</option>
</select>
<div class="clearfix"></div>
</div> -->

<div class="form-group col-md-6">
<label class="form-label">Experience <span class="text-danger">*</span></label>
  <input type="text" name="Experience" class="form-control" value="<?php echo $row7['Experience']; ?>" placeholder="e.g., 2-5 Yrs" required>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-12">
<label class="form-label">Education <span class="text-danger">*</span></label>
  <input type="text" name="Education" class="form-control" value="<?php echo $row7['Education']; ?>" placeholder="e.g., B.E." required>
<div class="clearfix"></div>
</div>
    
</div>
</div>
</div>

<div id="smartwizard-6-step-5" class="card animated fadeIn">
<div class="card-body">
<div class="form-row">  
<div class="form-group col-md-12">
        <label class="form-label">Sponsered <span class="text-danger">*</span></label>
<div class="custom-controls-stacked">

    <div class="row">
        <div class="col-md-4">
<label class="custom-control custom-radio">
<input name="Sponsered" type="radio" class="custom-control-input" <?php if($row7['Sponsered']=='0') {?> checked="" <?php } ?> value="0" required onclick="getOption(0)" required>
<span class="custom-control-label">Free</span>
</label>
</div>
<div class="col-md-4">
<label class="custom-control custom-radio">
<input name="Sponsered" type="radio" class="custom-control-input" <?php if($row7['Sponsered']=='1') {?> checked="" <?php } ?> value="1" onclick="getOption(1)" <?php if($_GET['id']=='') {?> checked <?php } ?>>
<span class="custom-control-label">Paid</span>
</label>
</div>
</div>
</div>
</div>

<?php 
$sql3 = "SELECT * FROM tbl_packages WHERE id=1";
$row3 = getRecord($sql3);
if($_GET['id']){} else{
 ?>
 <input type="hidden" id="DayAmt" name="DayAmt" value="<?php echo $row3['Amount'];?>">
  <input type="hidden" id="MonthAmt" name="MonthAmt" value="<?php echo $row3['Amount2'];?>">
  <input type="hidden" id="CurrDate" name="CurrDate" value="<?php echo date('Y-m-d');?>">
  <input type="hidden" id="MonthDate" name="MonthDate" value="<?php echo date('Y-m-d', strtotime("+30 days"));?>">
<div class="form-group col-md-8 paidopt" style="display:block;">
<label class="form-label">Amount<span class="text-danger">*</span></label>
<div class="input-group">
<div class="input-group-prepend">
<div class="input-group-text">&#8377;</div>
</div>
<input type="text" id="Amount" name="Amount" class="form-control" value="<?php echo $row3['Amount'];?>" required="" onKeyPress="return isNumberKey(event)" readonly>

<div class="clearfix"></div>
</div>
</div>

<div class="form-group col-md-4 paidopt" style="display:block;">
<label class="form-label">&nbsp;</label>
 <select class="form-control" id="PkgType" name="PkgType" onchange="getAmount(this.value)">
<option selected="" value="1">Daily Avarage</option>
<option value="2">Monthly Avarage</option>
</select>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-12 paidopt" style="display:block;">
<label class="form-label">End Date <span class="text-danger">*</span></label>
  <input type="date" name="EndDate" id="EndDate" class="form-control" value="<?php echo $EndDate; ?>" onchange="calculateAmt(this.value);">
<div class="clearfix"></div>
</div>
<?php } ?>
</div>
</div>
</div>

</div>
<!-- <button type="submit" name="submit" class="btn btn-primary btn-finish">Submit</button>
 --></form>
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
function getOption(val){
   if(val == 1){
    $('.paidopt').show();
   }
   else{
    $('.paidopt').hide();
   }
}

function calculateAmt(date){
    var action = "calculateAmt";
    var DayAmt = $('#DayAmt').val();
    $.ajax({
    url:"ajax_files/ajax_dropdown.php",
    method:"POST",
    data : {action:action,date:date,DayAmt:DayAmt},
    success:function(data)
    {
        //alert(data);
      $('#Amount').val(data);
    }
    });
}

function getAmount(val){
    var DayAmt = $('#DayAmt').val();
    var MonthAmt = $('#MonthAmt').val();
    var CurrDate = $('#CurrDate').val();
    var MonthDate = $('#MonthDate').val();
    if(val == 1){
       $('#Amount').val(DayAmt);
       $('#EndDate').val(CurrDate).attr("readonly",false);
    }
    else{

      $('#Amount').val(MonthAmt);  
      $('#EndDate').val(MonthDate).attr("readonly",true);

    }
}
$(document).ready(function(){
        /* $(document).on("change", "#CatId", function(event){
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

 });*/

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
          });
</script>
</body>
</html>