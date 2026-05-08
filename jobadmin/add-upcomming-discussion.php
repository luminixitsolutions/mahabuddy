<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Upcoming-Discussion";
$Page = "Add-Upcoming-Discussion";

?>
<!DOCTYPE html>
<html lang="en" class="default-style layout-fixed layout-navbar-fixed">
<head>
<title><?php echo $Proj_Title; ?> - Upcoming Discussion</title>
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
$sql7 = "SELECT * FROM tbl_upcomming_discussions WHERE id='$id'";
$row7 = getRecord($sql7);

if(isset($_POST['submit'])){
  $DeptId = addslashes(trim($_POST['DeptId']));
  $CourseId = addslashes(trim($_POST['CourseId']));
  $BatchId = addslashes(trim($_POST['BatchId']));
  $Title = addslashes(trim($_POST['Title']));
  $Details = addslashes(trim($_POST['Details']));
  $Status = addslashes(trim($_POST['Status']));
  $Video = addslashes(trim($_POST['Video']));
  $Type = addslashes(trim($_POST['Type']));
  $Fees = addslashes(trim($_POST['Fees']));
  $StartDate = addslashes(trim($_POST['StartDate']));
  $StartTime = addslashes(trim($_POST['StartTime']));
  $DiscSubject = addslashes(trim($_POST['DiscSubject']));
  $SpeakerName = addslashes(trim($_POST['SpeakerName']));
  $CreatedDate = date('Y-m-d');

  $randno = rand(1,100);
  $src = $_FILES['Photo']['tmp_name'];
  $fnm = substr($_FILES["Photo"]["name"], 0,strrpos($_FILES["Photo"]["name"],'.')); 
  $fnm = str_replace(" ","_",$fnm);
  $ext = substr($_FILES["Photo"]["name"],strpos($_FILES["Photo"]["name"],"."));
  $dest = '../uploads/'. $randno . "_".$fnm . $ext;
  $imagepath =  $randno . "_".$fnm . $ext;
  if(move_uploaded_file($src, $dest))
  {
  $Photo = $imagepath ;
  } 
  else{
    $Photo = $_POST['OldPhoto'];
  }

  $randno2 = rand(1,100);
  $src2 = $_FILES['File']['tmp_name'];
  $fnm2 = substr($_FILES["File"]["name"], 0,strrpos($_FILES["File"]["name"],'.')); 
  $fnm2 = str_replace(" ","_",$fnm2);
  $ext2 = substr($_FILES["File"]["name"],strpos($_FILES["File"]["name"],"."));
  $dest2 = '../uploads/'. $randno2 . "_".$fnm2 . $ext2;
  $imagepath2 =  $randno2 . "_".$fnm2 . $ext2;
  if(move_uploaded_file($src2, $dest2))
  {
  $File = $imagepath2 ;
  } 
  else{
  $File = $_POST['OldFile'];
  }

  if($_GET['id'] == ''){
    $sql = "INSERT INTO tbl_upcomming_discussions SET DeptId='$DeptId',CourseId='$CourseId',BatchId='$BatchId',Title='$Title',Type='$Type',Fees='$Fees',Details='$Details',Video='$Video',File='$File',Photo='$Photo',StartDate='$StartDate',StartTime='$StartTime',DiscSubject='$DiscSubject',SpeakerName='$SpeakerName',Status='$Status',CreatedBy='$user_id',CreatedDate='$CreatedDate'";
    $conn->query($sql);
    echo "<script>alert('Upcoming Discussion Created Successfully!');window.location.href='view-upcomming-discussions.php';</script>";
  }
  else{
     $sql = "UPDATE tbl_upcomming_discussions SET DeptId='$DeptId',CourseId='$CourseId',BatchId='$BatchId',Title='$Title',Type='$Type',Fees='$Fees',Details='$Details',Video='$Video',File='$File',Photo='$Photo',StartDate='$StartDate',StartTime='$StartTime',DiscSubject='$DiscSubject',SpeakerName='$SpeakerName',Status='$Status',ModifiedBy='$user_id',ModifiedDate='$CreatedDate' WHERE id='$id'";
    $conn->query($sql);
    echo "<script>alert('Upcoming Discussion Updated Successfully!');window.location.href='view-upcomming-discussions.php';</script>";
  }

}
?>
<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">Upcoming Discussion</h4>


<div class="card mb-4">
<div class="card-body">
<div id="alert_message"></div>
<form id="validation-form" method="post" enctype="multipart/form-data">
<div class="form-row">
<input type="hidden" name="id" value="<?php echo $_GET['id']; ?>" id="userid">
<input type="hidden" name="action" value="Save" id="action">

<div class="form-group col-lg-12">
    <label class="form-label">Department <span class="text-danger">*</span></label>
    <select class="form-control" name="DeptId" id="DeptId" required="">
<option selected="" disabled="">Select Department</option>
    <?php 
      $q = "select * from tbl_departments WHERE Status=1";
      $r = getList($q);
      foreach($r as $rw)
      {
    ?>
      <option <?php if($row7['DeptId']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
    <?php } ?>
</select>
  </div>

<div class="form-group col-lg-6">
    <label class="form-label">Course Name <span class="text-danger">*</span></label>
    <select class="form-control" name="CourseId" id="CourseId" required="">
<option selected="" disabled="">Select Course</option>
 <?php 
      $q = "select * from tbl_courses WHERE Status=1 AND DeptId='".$row7['DeptId']."'";
      $r = getList($q);
      foreach($r as $rw)
      {
    ?>
      <option <?php if($row7['CourseId']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
    <?php } ?>
</select>
</div>

<div class="form-group col-lg-6">
<label class="form-label">Batch Name <span class="text-danger">*</span></label>
 <select class="form-control" name="BatchId" id="BatchId" required="">
<option selected="" disabled="">Select Batch</option>
 <?php 
      $q = "select * from tbl_batches WHERE Status=1 AND DeptId='".$row7['DeptId']."' AND CourseId='".$row7['CourseId']."'";
      $r = getList($q);
      foreach($r as $rw)
      {
    ?>
      <option <?php if($row7['BatchId']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['BatchName']; ?></option>
    <?php } ?>
</select>
<div class="clearfix"></div>
</div>


<div class="form-group col-md-6">
<label class="form-label"> Type <span class="text-danger">*</span></label>
  <select class="form-control" id="Type" name="Type" required="">
<option selected="" disabled="" value="">Select Course Type</option>
<option value="Free" <?php if($row7["Type"]=='Free') {?> selected <?php } ?>>Free</option>
<option value="Paid" <?php if($row7["Type"]=='Paid') {?> selected <?php } ?>>Paid</option>
</select>
<div class="clearfix"></div>
</div>

 <div class="form-group col-lg-6">
<label class="form-label"> Fees<span class="text-danger">*</span></label>
<div class="input-group">
<div class="input-group-prepend">
<div class="input-group-text">&#8377;</div>
</div>
<input type="text" id="Fees" name="Fees" class="form-control" value="<?php echo $row7["Fees"]; ?>" required="" onKeyPress="return isNumberKey(event)">
<div class="clearfix"></div>
</div>
</div>

<div class="form-group col-lg-12">
<label class="form-label">Discussion Subject <span class="text-danger">*</span></label>
<input type="text" name="DiscSubject" class="form-control" id="DiscSubject" placeholder="" value="<?php echo $row7["DiscSubject"]; ?>" required>
<div class="clearfix"></div>
</div>

<div class="form-group col-lg-12">
<label class="form-label">Speaker Name <span class="text-danger">*</span></label>
<input type="text" name="SpeakerName" class="form-control" id="SpeakerName" placeholder="" value="<?php echo $row7["SpeakerName"]; ?>" required>
<div class="clearfix"></div>
</div>

<div class="form-group col-lg-6">
<label class="form-label">Date <span class="text-danger">*</span></label>
<input type="date" name="StartDate" class="form-control" id="StartDate" value="<?php echo $row7["StartDate"]; ?>" required>
<div class="clearfix"></div>
</div>

<div class="form-group col-lg-6">
<label class="form-label">Time <span class="text-danger">*</span></label>
<input type="time" name="StartTime" class="form-control" id="StartTime" value="<?php echo $row7["StartTime"]; ?>" required>
<div class="clearfix"></div>
</div>

 <div class="form-group col-md-12">
  <label class="form-label">Description </label>
  <textarea class="form-control" name="Details" id="editor1"><?php echo $row7["Details"]; ?></textarea>
</div> 



<div class="form-group col-md-12">
  <label class="form-label"> Upload Document <span class="text-danger">*</span></label>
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
  <label class="form-label"> Photo </label>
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
  <label class="form-label">Video Link  </label>
  <textarea class="form-control" name="Video"><?php echo $row7["Video"]; ?></textarea>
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
   $(document).ready(function(){
   

$(document).on("click", "#delete_photo", function(event){
event.preventDefault();  
if(confirm("Are you sure you want to delete Course Photo?"))  
           {  
             var action = "deletePhoto";
             var id = $('#userid').val();
             var Photo = $('#OldPhoto').val();
             $.ajax({
    url:"ajax_files/ajax_upcomming_discussion.php",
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
    url:"ajax_files/ajax_upcomming_discussion.php",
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

$(document).on("change", "#DeptId", function(event){
  var val = this.value;
   var action = "getCourse";
    $.ajax({
    url:"ajax_files/ajax_dropdown.php",
    method:"POST",
    data : {action:action,id:val},
    success:function(data)
    {
      $('#CourseId').html(data);
    }
    });

 });

$(document).on("change", "#CourseId", function(event){
  var val = this.value;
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

 });
  
});
</script>
</body>
</html>