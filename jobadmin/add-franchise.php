<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage="Franchise";
$Page = "Add-Franchise";

?>
<!DOCTYPE html>
<html lang="en" class="default-style layout-fixed layout-navbar-fixed">
<head>
<title><?php echo $Proj_Title; ?> - Company</title>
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

?>
<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">Franchise</h4>


<div class="card mb-4">
<div class="card-body">
<div id="alert_message"></div>
<form id="validation-form" method="post" enctype="multipart/form-data" action="ajax_files/ajax_franchise.php">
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

<div class="form-group col-md-12">
<label class="form-label">Franchise Name <span class="text-danger">*</span></label>
<input type="text" name="CompName" id="CompName" class="form-control" placeholder="" value="<?php echo $row7["CompName"]; ?>" autocomplete="off" required>
</div>

<div class="form-group col-md-6">
<label class="form-label">Email Id </label>
<input type="email" name="EmailId" id="EmailId" class="form-control" placeholder="Email Id" value="<?php echo $row7["EmailId"]; ?>" autocomplete="off">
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
<div class="form-group col-md-6">
<label class="form-label">Password</label>
<input type="password" name="Password" id="Password" class="form-control" placeholder="Password" value="<?php echo $row7["Password"]; ?>">
<span class="password-tog-info show2" onclick="myFunction2()"><i class="fa fa-eye" aria-hidden="true"></i></span>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-6">
<label class="form-label">Company size </label>
<input type="text" name="CompSize" list="DataList" id="CompSize" class="form-control" placeholder="" value="<?php echo $row7["CompSize"]; ?>">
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
<label class="form-label">Founded in </label>
<input type="text" name="FoundedIn" list="DataList2" id="FoundedIn" class="form-control" placeholder="e.g. 2015" value="<?php echo $row7["FoundedIn"]; ?>" >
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

<div class="form-group col-md-12">
<label class="form-label">Industry</label>
<input type="text" name="Industry" id="Industry" class="form-control" placeholder="" value="<?php echo $row7["Industry"]; ?>">

<div class="clearfix"></div>
</div>

<div class="form-group col-md-6">
<label class="form-label">Website </label>
<input type="text" name="Website" id="Website" class="form-control" placeholder="" value="<?php echo $row7["Website"]; ?>">

<div class="clearfix"></div>
</div>

<div class="form-group col-lg-12">
<label class="form-label">Short Details </label>
<textarea name="ShortDetails" class="form-control" placeholder=""><?php echo $row7["ShortDetails"]; ?></textarea>
<div class="clearfix"></div>
</div>

<div class="form-group col-lg-12">
<label class="form-label">Full Details </label>
<textarea name="Details" class="form-control" id="editor1" placeholder=""><?php echo $row7["Details"]; ?></textarea>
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
<label class="form-label">Pincode No</label>
<input type="text" name="Pincode" class="form-control" placeholder="Pincode No" value="<?php echo $row7["Pincode"]; ?>" autocomplete="off">
<div class="clearfix"></div>
</div>

<div class="form-group col-lg-12">
<label class="form-label">Address</label>
<textarea name="Address" class="form-control" placeholder=""><?php echo $row7["Address"]; ?></textarea>
<div class="clearfix"></div>
</div>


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
  <label class="form-label"> Banner Photo </label>
<label class="custom-file">
<input type="file" class="custom-file-input" name="Photo2" style="opacity: 1;">
<input type="hidden" name="OldPhoto2" value="<?php echo $row7['Photo2'];?>" id="OldPhoto2">
<span class="custom-file-label"></span>
</label>
<?php if($row7['Photo2']=='') {} else{?>
  <span id="show_photo2">
<div class="ui-feed-icon-container float-left pt-2 mr-3 mb-3"><a href="javascript:void(0)" class="ui-icon ui-feed-icon ion ion-md-close bg-secondary text-white" id="delete_photo2"></a><img src="../uploads/<?php echo $row7['Photo2'];?>" alt="" class="img-fluid ticket-file-img" style="width: 64px;height: 64px;"></div>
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
  $id = $_GET['id'];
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

  <div class="form-group col-md-3">
<label class="form-label">Youtube Video Link 1 </label>
<input type="text" name="VideoLink1" class="form-control" placeholder="e.g.,0cD4XO9Pj1s" value="<?php echo $row7["VideoLink1"]; ?>" autocomplete="off" >
<div class="clearfix"></div>
</div>

 <div class="form-group col-md-3">
<label class="form-label">Youtube Video Link 2 </label>
<input type="text" name="VideoLink2" class="form-control" placeholder="e.g.,0cD4XO9Pj1s" value="<?php echo $row7["VideoLink2"]; ?>" autocomplete="off" >
<div class="clearfix"></div>
</div>

 <div class="form-group col-md-3">
<label class="form-label">Youtube Video Link 3 </label>
<input type="text" name="VideoLink3" class="form-control" placeholder="e.g.,0cD4XO9Pj1s" value="<?php echo $row7["VideoLink3"]; ?>" autocomplete="off" >
<div class="clearfix"></div>
</div>

 <div class="form-group col-md-3">
<label class="form-label">Youtube Video Link 4 </label>
<input type="text" name="VideoLink4" class="form-control" placeholder="e.g.,0cD4XO9Pj1s" value="<?php echo $row7["VideoLink4"]; ?>" autocomplete="off" >
<div class="clearfix"></div>
</div>

<!-- <div class="form-group col-md-12">
<label class="form-label">Show In Home Page <span class="text-danger">*</span></label>
  <select class="form-control" id="Best" name="Best" required="">
<option selected="" disabled="" value="">Select</option>
<option value="1" <?php if($row7["Best"]=='1') {?> selected <?php } ?>>Yes</option>
<option value="0" <?php if($row7["Best"]=='0') {?> selected <?php } ?>>No</option>
</select>
<div class="clearfix"></div>
</div> -->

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
<button type="submit" name="submit" class="btn btn-primary btn-finish">Submit</button>
</form>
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
   $(document).ready(function(){
   

$(document).on("click", "#delete_photo", function(event){
event.preventDefault();  
if(confirm("Are you sure you want to delete Profile Photo?"))  
           {  
             var action = "deletePhoto";
             var id = $('#userid').val();
             var Photo = $('#OldPhoto').val();
             $.ajax({
    url:"ajax_files/ajax_company.php",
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
if(confirm("Are you sure you want to delete Banner Photo?"))  
           {  
             var action = "deletePhoto2";
             var id = $('#userid').val();
             var Photo = $('#OldPhoto2').val();
             $.ajax({
    url:"ajax_files/ajax_company.php",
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
});

   function showProdImages(pid){
  var action = "showProdImages";
    $.ajax({
    url:"ajax_files/ajax_company.php",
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
    url:"ajax_files/ajax_company.php",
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
</script>
</body>
</html>