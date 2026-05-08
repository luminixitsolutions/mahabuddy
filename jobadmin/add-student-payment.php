<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Student-Payment";
$Page = "Add-Student-Payment";

?>
<!DOCTYPE html>
<html lang="en" class="default-style layout-fixed layout-navbar-fixed">
<head>
<title><?php echo $Proj_Title; ?> - Student Payment</title>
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
$sql7 = "SELECT * FROM tbl_general_ledger WHERE id='$id'";
$row7 = getRecord($sql7);

$query = "SELECT (case when max(srno) is null then 1 else max(srno)+1 end ) as mxsrno FROM tbl_general_ledger WHERE Type = 'PR'";
$max_id = getRecord($query);
if($_GET['id']){
$sr_cnt = $row7['srno'];
$Code = $row7['Code'];
}
else{
$sr_cnt = $max_id['mxsrno'];
$Code = "PR".$sr_cnt;
}

if(isset($_POST['submit'])){
  $srno = $_POST['srno'];
  $Code = $_POST['Code'];
  $DeptId = addslashes(trim($_POST['DeptId']));
  $CourseId = addslashes(trim($_POST['CourseId']));
  $BatchId = addslashes(trim($_POST['BatchId']));
  $StudId = addslashes(trim($_POST['StudId']));
  $CourseFees = addslashes(trim($_POST['CourseFees']));
  $BalAmt = addslashes(trim($_POST['BalAmt']));
  $Amount = addslashes(trim($_POST['Amount']));
  $PaymentDate = addslashes(trim($_POST['PaymentDate']));
  $PayType = addslashes(trim($_POST['PayType']));
  $Narration = addslashes(trim($_POST['Narration']));
  $CreatedDate = date('Y-m-d');

   if($PayType == 'Cheque'){
    $AccName2 = "AC4";
    $CustName2 = "Bank Transfer";
    $ChequeNo = $_POST['ChequeNo'];
  $ChqDate = $_POST['ChqDate'];
  $BankName = $_POST['BankName'];
  $UpiNo = '';
  }
  else if($PayType == 'UPI'){
    $AccName2 = "AC5";
    $CustName2 = "UPI Transfer";
    $ChequeNo = '';
  $ChqDate = '';
  $BankName = '';
  $UpiNo = $_POST['UpiNo'];
  }
  else {
    $AccName2 = "AC1";
    $CustName2 = "Cash In Hand";
     $ChequeNo = '';
  $ChqDate = '';
  $BankName = '';
  $UpiNo = '';
  }

  $query = "SELECT CustomerId,Fname,Lname FROM tbl_users WHERE id = '$StudId'";
  $row = getRecord($query);
  $CustCode = $row['CustomerId'];
  $CustName = $row['Fname']." ".$row['Lname'];

  if($_GET['id'] == ''){
     $sql = "INSERT INTO tbl_general_ledger SET srno='$srno',Code='$Code',CustId='$StudId',CustCode='$CustCode',CustName='$CustName',Type='PR',CourseFees='$CourseFees',Amount='$Amount',CrDr='dr',DeptId='$DeptId',CourseId='$CourseId',BatchId='$BatchId',Narration='$Narration',CreatedDate='$CreatedDate',PayType='$PayType',ChequeNo='$ChequeNo',ChqDate='$ChqDate',BankName='$BankName',UpiNo='$UpiNo',PaymentDate='$PaymentDate',Status=1,Roll=2";
    $conn->query($sql);
    $post_id = mysqli_insert_id($conn);

    $sql2 = "INSERT INTO tbl_general_ledger SET srno='$srno',Code='$Code',CustId='$AccName2',CustCode='$AccName2',CustName='$CustName2',Type='PR',CourseFees='$CourseFees',Amount='$Amount',CrDr='cr',DeptId='$DeptId',CourseId='$CourseId',BatchId='$BatchId',Narration='$Narration',CreatedDate='$CreatedDate',PayType='$PayType',ChequeNo='$ChequeNo',ChqDate='$ChqDate',BankName='$BankName',UpiNo='$UpiNo',PaymentDate='$PaymentDate',post_id='$post_id',Status=1,Roll=2";
    $conn->query($sql2);
    echo "<script>alert('Payment Added Successfully!');window.location.href='view-student-payments.php';</script>";
  }
  else{
    $sql14 = "DELETE FROM tbl_general_ledger WHERE Code='$Code'";
   $conn->query($sql14);
    $sql = "INSERT INTO tbl_general_ledger SET srno='$srno',Code='$Code',CustId='$StudId',CustCode='$CustCode',CustName='$CustName',Type='PR',Amount='$Amount',CrDr='dr',DeptId='$DeptId',CourseId='$CourseId',BatchId='$BatchId',Narration='$Narration',CreatedDate='$CreatedDate',PayType='$PayType',ChequeNo='$ChequeNo',ChqDate='$ChqDate',BankName='$BankName',UpiNo='$UpiNo',PaymentDate='$PaymentDate',Status=1,Roll=2";
    $conn->query($sql);
    $post_id = mysqli_insert_id($conn);

    $sql2 = "INSERT INTO tbl_general_ledger SET srno='$srno',Code='$Code',CustId='$AccName2',CustName='$CustName2',Type='PR',Amount='$Amount',CrDr='cr',DeptId='$DeptId',CourseId='$CourseId',BatchId='$BatchId',Narration='$Narration',CreatedDate='$CreatedDate',PayType='$PayType',ChequeNo='$ChequeNo',ChqDate='$ChqDate',BankName='$BankName',UpiNo='$UpiNo',PaymentDate='$PaymentDate',post_id='$post_id',Status=1,Roll=2";
    $conn->query($sql2);
    echo "<script>alert('Payment Updated Successfully!');window.location.href='view-student-payments.php';</script>";
  }

}
?>
<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">Student Payment</h4>


<div class="card mb-4">
<div class="card-body">
<div id="alert_message"></div>
<form id="validation-form" method="post" enctype="multipart/form-data">
<div class="form-row">
<div class="form-group col-lg-7">  
<input type="hidden" name="id" value="<?php echo $_GET['id']; ?>" id="userid">
<input type="hidden" name="action" value="Save" id="action">

<div class="form-row">
<div class="form-group col-lg-12">
<label class="form-label">Voucher No. <span class="text-danger">*</span></label>
<input type="text" name="Code" class="form-control" id="Code" placeholder="Voucher No" value="<?php echo $Code; ?>" required readonly>
<div class="clearfix"></div>
</div>

<input type="hidden" name="srno" value="<?php echo $sr_cnt; ?>">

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

<div class="form-group col-lg-12">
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

<div class="form-group col-lg-12">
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

<div class="form-group col-lg-12">
<label class="form-label">Student <span class="text-danger">*</span></label>
 <select class="form-control" name="StudId" id="StudId" required="">
<option selected="" disabled="">Select Student</option>
 <?php 
      $q = "select * from tbl_users WHERE Status=1 AND Roll=2 AND DeptId='".$row7['DeptId']."' AND CourseId='".$row7['CourseId']."' AND BatchId='".$row7['BatchId']."'";
      $r = getList($q);
      foreach($r as $rw)
      {
    ?>
      <option <?php if($row7['CustId']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Fname']." ".$rw['Lname']; ?></option>
    <?php } ?>
</select>
<div class="clearfix"></div>
</div>

<div class="form-group col-lg-6">
<label class="form-label">Course Fees<span class="text-danger">*</span></label>
<input type="text" name="CourseFees" class="form-control" id="CourseFees" placeholder="" value="<?php echo $row7['CourseFees']; ?>" readonly>
<div class="clearfix"></div>
</div>


<?php if($_GET['id'] == ''){?>
<div class="form-group col-lg-6">
<label class="form-label">Balance Amount<span class="text-danger">*</span></label>
<input type="text" name="BalAmt" class="form-control" id="BalAmt" placeholder="" value="<?php echo $row7['BalAmt']; ?>" readonly>
<div class="clearfix"></div>
</div>
<?php } ?>

<div class="form-group col-lg-12">
<label class="form-label">Amount <span class="text-danger">*</span></label>
<input type="text" name="Amount" class="form-control" id="Amount" placeholder="" value="<?php echo $row7["Amount"]; ?>" required>
<div class="clearfix"></div>
</div>

<div class="form-group col-lg-12">
<label class="form-label">Payment Date <span class="text-danger">*</span></label>
<input type="date" name="PaymentDate" class="form-control" id="PaymentDate" value="<?php echo $row7["PaymentDate"]; ?>" required>
<div class="clearfix"></div>
</div>
</div>


<div class="form-row">
<div class="form-group col">
<label class="form-label">Payment Type <span class="text-danger">*</span></label>
  <select class="form-control" id="PayType" name="PayType" required="" onchange="getPayType(this.value);">
<option selected="" disabled="" value="">Select Payment Type</option>
<option <?php if($row7['PayType'] == 'Cash') {?> selected <?php } ?> value="Cash">Cash</option>
<option <?php if($row7['PayType'] == 'Cheque') {?> selected <?php } ?> value="Cheque">Cheque/Bank Transfer</option>
<option <?php if($row7['PayType'] == 'UPI') {?> selected <?php } ?> value="UPI">UPI</option>
</select>
<div class="clearfix"></div>
</div>
</div>

<div id="chequeoption" <?php if($row7['PayType'] == 'Cheque') {?> style="display: block;" <?php } else{?>style="display: none;" <?php } ?>>
  <div class="form-row">
<div class="form-group col">
<label class="form-label">Cheque No <span class="text-danger">*</span></label>
<input type="text" name="ChequeNo" class="form-control" id="ChequeNo" placeholder="Cheque No" value="<?php echo $row7['ChequeNo']; ?>">
<div class="clearfix"></div>
</div>
</div>

  <div class="form-row">
<div class="form-group col">
<label class="form-label">Cheque Date <span class="text-danger">*</span></label>
<input type="date" name="ChqDate" class="form-control" id="ChqDate" placeholder="Cheque Date" value="<?php echo $row7['ChqDate']; ?>">
<div class="clearfix"></div>
</div>
</div>

  <div class="form-row">
<div class="form-group col">
<label class="form-label">Bank Name <span class="text-danger">*</span></label>
<input type="text" name="BankName" class="form-control" id="BankName" placeholder="Bank Name" value="<?php echo $row7['BankName']; ?>">
<div class="clearfix"></div>

</div>
</div>
</div>

<div class="form-row" id="upioption" <?php if($row7['PayType'] == 'UPI') {?> style="display: block;" <?php } else{?>style="display: none;" <?php } ?>>
<div class="form-group col">
<label class="form-label">UPI No/ Transaction Id <span class="text-danger">*</span></label>
<input type="text" name="UpiNo" class="form-control" id="UpiNo" placeholder="UPI No/ Transaction Id" value="<?php echo $row7['UpiNo']; ?>">
<div class="clearfix"></div>
</div>
</div>

 <div class="form-row">
<div class="form-group col">
<label class="form-label">Narration <span class="text-danger">*</span></label>
<input type="text" name="Narration" class="form-control" id="Narration" placeholder="Narration" value="<?php echo $row7['Narration']; ?>">
<div class="clearfix"></div>
</div>
</div>
<button type="submit" name="submit" class="btn btn-primary btn-finish">Submit</button>
</form>
</div>

<div class="form-group col-lg-5"> 
<div class="card-datatable table-responsive" id="custresult">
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
<script type="text/javascript">
  function category_lists(StudId,DeptId,CourseId,BatchId){
  var action = 'viewStudPayDetails';
      $.ajax({
  type: "POST",
  url: "ajax_files/ajax_payment.php",
   data:{action:action,StudId:StudId,DeptId:DeptId,CourseId:CourseId,BatchId:BatchId},  
  success: function(data){
      $('#custresult').html(data);
  }
  });
    }

   function getPayType(val){
    if(val == 'Cheque'){
      $('#chequeoption').show();
      $('#upioption').hide();
    }
    else if(val == 'UPI'){
      $('#chequeoption').hide();
      $('#upioption').show();
    }
    else{
      $('#chequeoption').hide();
      $('#upioption').hide();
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
   $(document).ready(function(){

$(document).on("click", "#delete_photo", function(event){
event.preventDefault();  
if(confirm("Are you sure you want to delete Course Photo?"))  
           {  
             var action = "deletePhoto";
             var id = $('#userid').val();
             var Photo = $('#OldPhoto').val();
             $.ajax({
    url:"ajax_files/ajax_online_classes.php",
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
    url:"ajax_files/ajax_online_classes.php",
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

$(document).on("change", "#BatchId", function(event){
  var val = this.value;
  var action = "getStudent";
    $.ajax({
    url:"ajax_files/ajax_dropdown.php",
    method:"POST",
    data : {action:action,id:val},
    success:function(data)
    {
      $('#StudId').html(data);
    }
    });

 });

$(document).on("change", "#StudId", function(event){
  var val = this.value;
  var DeptId = $('#DeptId').val();
  var CourseId = $('#CourseId').val();
  var BatchId = $('#BatchId').val();
     category_lists(val,DeptId,CourseId,BatchId);
  var action = "getStudentDetails";
    $.ajax({
    url:"ajax_files/ajax_dropdown.php",
    method:"POST",
    data : {action:action,id:val,DeptId:DeptId,CourseId:CourseId,BatchId:BatchId}, 
    success:function(data)
    {
      var res = JSON.parse(data);
      $('#CourseFees').val(res.CourseFees);  
      $('#BalAmt').val(res.BalAmt);
    }
    });

 });
  
});
</script>
</body>
</html>