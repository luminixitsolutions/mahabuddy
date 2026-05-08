<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage="Test-Series";
$Page = "Add-Ques-Ans";
?>
<!DOCTYPE html>
<html lang="en" class="default-style layout-fixed layout-navbar-fixed">
<head>
<title><?php echo $Proj_Title; ?> - <?php if($_GET['id']) {?>Edit <?php } else{?> Add <?php } ?> Question & Answer</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
<meta name="description" content="" />
<meta name="keywords" content="">
<meta name="author" content="" />

<?php include_once 'header_script.php'; ?>
<script src="ckeditor/ckeditor.js"></script>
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
$sql7 = "SELECT * FROM tbl_question_answer WHERE id='$id'";
$res7 = $conn->query($sql7);
$row7 = $res7->fetch_assoc();
if($_REQUEST['CourseId']!=''){
$CourseId = $_REQUEST['CourseId'];
}
else{
$CourseId = $row7['CourseId'];
}

if($_REQUEST['TestSeriesId']!=''){
$TestSeriesId = $_REQUEST['TestSeriesId'];
}
else{
$TestSeriesId = $row7['TestSeriesId'];
}
if(isset($_POST['submit'])){
  $CourseId = $_POST['CourseId'];
  $DeptId = $_POST['DeptId'];
  $Question = addslashes(trim($_POST['Question']));
  $TestSeriesId = addslashes(trim($_POST['TestSeriesId']));
  $Option1 = addslashes(trim($_POST['Option1']));
  $Option2 = addslashes(trim($_POST['Option2']));
  $Option3 = addslashes(trim($_POST['Option3']));
  $Option4 = addslashes(trim($_POST['Option4']));
  $Answer = addslashes(trim($_POST['Answer']));
  $Marks = addslashes(trim($_POST['Marks']));
  $Type = addslashes(trim($_POST['Type']));
  $Status = $_POST['Status'];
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

  $sql3 = "SELECT MAX(QueNo) As QueNo FROM tbl_question_answer WHERE TestSeriesId='$TestSeriesId'";
  $rncnt3 = getRow($sql3);
  $row3 = getRecord($sql3);
  if($rncnt3 > 0){
    $QueNo = $row3['QueNo'] + 1;
  }
  else{
   $QueNo = 1; 
  }
  

if($_GET['id'] == ''){
  $sql11 = "INSERT INTO tbl_question_answer SET QueNo='$QueNo',CourseId='$CourseId',DeptId='$DeptId',TestSeriesId='$TestSeriesId',Question='$Question',Option1='$Option1',Option2='$Option2',Option3='$Option3',Option4='$Option4',Answer='$Answer',Photo='$Photo',Type='$Type',Status='$Status',CreatedBy='$user_id',CreatedDate='$CreatedDate'";
  $conn->query($sql11);
  echo "<script>alert('Question Added Successfully!');window.location.href='add-question-answer.php?CourseId=$CourseId&TestSeriesId=$TestSeriesId';</script>";
}
else{
$sql11 = "UPDATE tbl_question_answer SET CourseId='$CourseId',DeptId='$DeptId',TestSeriesId='$TestSeriesId',Question='$Question',Option1='$Option1',Option2='$Option2',Option3='$Option3',Option4='$Option4',Answer='$Answer',Photo='$Photo',Type='$Type',ModifiedBy='$user_id',ModifiedDate='$CreatedDate' WHERE id='$id'";
  $conn->query($sql11);
  echo "<script>alert('Question Updated Successfully!');window.location.href='view-question-answer.php';</script>";
}
}
?>

<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0"><?php if($_GET['id']) {?>Edit <?php } else{?> Add <?php } ?> Question & Answer</h4>
<div class="text-muted small mt-0 mb-4 d-block breadcrumb">
<ol class="breadcrumb">
<li class="breadcrumb-item"><a href="index.php"><i class="feather icon-home"></i></a></li>
<li class="breadcrumb-item">Question & Answer</li>
<li class="breadcrumb-item active"><?php if($_GET['id']) {?>Edit <?php } else{?> Add <?php } ?> Question & Answer</li>
</ol>
</div>
<div class="card mb-4">
<div class="card-body">
<div id="alert_message"></div>
<form id="validation-form" method="post" autocomplete="off" enctype="multipart/form-data" >
  <input type="hidden" name="id" value="<?php echo $_GET['id']; ?>" id="userid">
  <input type="hidden" name="action" value="Save" id="action">
<div class="form-row">
<!-- <div class="form-group col-lg-12">
    <label class="form-label">Job Category <span class="text-danger">*</span></label>
    <select class="form-control" name="DeptId" id="DeptId" required="">
<option selected="" disabled="">Select Job Category</option>
    <?php 
      $q = "select * from tbl_category WHERE Status=1";
      $r = getList($q);
      foreach($r as $rw)
      {
    ?>
      <option <?php if($row7['DeptId']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
    <?php } ?>
</select>
  </div> -->

<div class="form-group col-lg-12">
    <label class="form-label">Skill Name <span class="text-danger">*</span></label>
    <select class="form-control" name="CourseId" id="CourseId" required="">
<option selected="" disabled="">Select Skill</option>
 <?php 
      $q = "select * from tbl_skills WHERE Status=1";
      $r = getList($q);
      foreach($r as $rw)
      {
    ?>
      <option <?php if($CourseId==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
    <?php } ?>
</select>
</div>

<div class="form-group col-md-12">
<label class="form-label">Test Series <span class="text-danger">*</span></label>
 <select class="form-control" name="TestSeriesId" id="TestSeriesId" required>
<option selected="" value="">Select Test Series</option>
 <?php 
  $DeptId = $row7["DeptId"];
  $CourseId = $CourseId;
  $sql12 = "SELECT * FROM tbl_test_series WHERE Status='1' AND CourseId='$CourseId'";
  $row12 = getList($sql12);
  foreach($row12 as $result){
     ?>
  <option <?php if($TestSeriesId == $result['id']) {?> selected <?php } ?> value="<?php echo $result['id'];?>">
    <?php echo $result['TestName']; ?></option>
<?php } ?>
</select>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-12">
<label class="form-label"> Question Type <span class="text-danger">*</span></label>
  <select class="form-control" id="Type" name="Type" required="" onchange="getOptions(this.value)">
<option selected="" disabled="" value="">Select Course Type</option>
<option value="Text" <?php if($row7["Type"]=='Text') {?> selected <?php } ?>>Text</option>
<option value="Image" <?php if($row7["Type"]=='Image') {?> selected <?php } ?>>Image</option>
</select>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-12 imgtype" <?php if($row7["Type"]=='Image'){?> style="display: block;" <?php } else{?> style="display:none;" <?php } ?>>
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

<div class="form-group col-md-12 txttype" <?php if($row7["Type"]=='Text'){?> style="display: block;" <?php } else{?> style="display:none;" <?php } ?>>
<label class="form-label">Question <span class="text-danger">*</span></label>
<!-- <input type="text" name="Question" id="Question" class="form-control" placeholder="Question" value="<?php echo $row7["Question"]; ?>" autocomplete="off"> -->
 <textarea class="form-control" name="Question" id="editor1"><?php echo $row7["Question"]; ?></textarea>
</div>


<div class="form-group col-md-12 txttype" <?php if($row7["Type"]=='Text'){?> style="display: block;" <?php } else{?> style="display:none;" <?php } ?>>
<label class="form-label">Option - 1 <span class="text-danger">*</span></label>
<input type="text" name="Option1" id="Option1" class="form-control txttypereq" placeholder="Option - 1" value="<?php echo $row7["Option1"]; ?>">
<div class="clearfix"></div>
</div>

<div class="form-group col-md-12 txttype" <?php if($row7["Type"]=='Text'){?> style="display: block;" <?php } else{?> style="display:none;" <?php } ?>>
<label class="form-label">Option - 2 <span class="text-danger">*</span></label>
<input type="text" name="Option2" id="Option2" class="form-control txttypereq" placeholder="Option - 2" value="<?php echo $row7["Option2"]; ?>">
<div class="clearfix"></div>
</div>

<div class="form-group col-md-12 txttype" <?php if($row7["Type"]=='Text'){?> style="display: block;" <?php } else{?> style="display:none;" <?php } ?>>
<label class="form-label">Option - 3 <span class="text-danger">*</span></label>
<input type="text" name="Option3" id="Option3" class="form-control txttypereq" placeholder="Option - 3" value="<?php echo $row7["Option3"]; ?>">
<div class="clearfix"></div>
</div>

<div class="form-group col-md-12 txttype" style="display:none">
<label class="form-label">Option - 4 <span class="text-danger">*</span></label>
<input type="text" name="Option4" id="Option4" class="form-control txttypereq" placeholder="Option - 4" value="<?php echo $row7["Option4"]; ?>">
<div class="clearfix"></div>
</div>

<div class="form-group col-md-12">
<label class="form-label">Correct Answer <span class="text-danger">*</span></label>
<select class="form-control" name="Answer" required>
  <option value="" selected disabled>Select Correct Answer</option>
  <?php for($i=1;$i<=4;$i++){?>
  <option value="<?php echo $i; ?>" <?php if($row7["Answer"] == $i) {?> selected <?php } ?>><?php echo $i; ?></option>
<?php } ?>
</select>
<div class="clearfix"></div>
</div>

<!-- <div class="form-group col-md-12">
<label class="form-label">Marks <span class="text-danger">*</span></label>
<input type="text" name="Marks" id="Marks" class="form-control" placeholder="Marks" value="<?php echo $row7["Marks"]; ?>" required>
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
<!-- <button id="growl-default" class="btn btn-default">Default</button> -->
<button type="submit" name="submit" class="btn btn-primary btn-finish" id="submit">Save</button>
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
  function getOptions(val){
    if(val == 'Text'){
      $('.imgtype').hide();
      $('.txttype').show();
    }
    else{
      $('.imgtype').show();
      $('.txttype').hide();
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
 

 $(document).on("change", "#DeptId", function(event){
  var val = this.value;
   var action = "getSkills2";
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
   var action = "getTestSeries";
    $.ajax({
    url:"ajax_files/ajax_dropdown.php",
    method:"POST",
    data : {action:action,id:val},
    success:function(data)
    {
      $('#TestSeriesId').html(data);
    }
    });

 });


   $(document).on("click", "#delete_photo", function(event){
event.preventDefault();  
if(confirm("Are you sure you want to delete Course Photo?"))  
           {  
             var action = "deletePhoto";
             var id = $('#userid').val();
             var Photo = $('#OldPhoto').val();
             $.ajax({
    url:"ajax_files/ajax_ques_ans.php",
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

         
});
</script>
</body>
</html>
