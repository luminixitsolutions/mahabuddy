<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
include('../email_files/class.phpmailer.php');
include('../email_files/class.smtp.php');
$user_id = $_SESSION['Admin']['id'];
$MainPage="Mails";
$Page = "Mails";
?>
<!DOCTYPE html>
<html lang="en" class="default-style layout-fixed layout-navbar-fixed">
<head>
<title><?php echo $Proj_Title; ?> - All Mails</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
<meta name="description" content="">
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
  if(isset($_POST['submit'])){
    $AccType = $_POST['AccType'];
    $AccName = $_POST['AccName'];
    $Title = addslashes(trim($_POST['Title']));
    $Message = addslashes(trim($_POST['Message']));
    $CreatedDate = date('Y-m-d');
    $CreatedTime = date('h:i a');
    $sql73 = "SELECT id,EmailId,Fname FROM tbl_users WHERE Status=1 ";
    if($AccName == 'all'){
      $sql73.= "";
    }
    else{
        $sql73.= " AND Roll='$AccName'";
      }
    $row = getList($sql73);
    foreach($row as $result){
        $ReceiverId = $result['id'];
        $to = $result['EmailId'];
        $Fname = $result['Fname'];
        include '../email_files/incadminmail.php';
        include '../email_files/sendmailsmtp.php';
    }
    ?>
    <script>
        alert("Mail Sent Successfully");
        window.location.href="send-mails.php";
    </script>
    <?php 
  }
 ?>

<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">Send Mails</h4>


<div class="card mb-4">
<div class="card-body">
<div id="alert_message"></div>
<form id="validation-form" method="post" enctype="multipart/form-data">
<div class="form-row">
<div class="form-group col-md-12">
<label class="form-label">Acccount Type<span class="text-danger">*</span></label>
<select class="form-control" id="AccName" name="AccName" required>
    <option value="all" selected>All</option>
    <option  value="2">Candidate</option>
    <option  value="3">Company</option>
    <option  value="4">Recruiter</option>

 
</select>
<div class="clearfix"></div>
</div>
<div class="form-group col-md-12">
<label class="form-label">Title <span class="text-danger">*</span></label>
<input type="text" name="Title" id="Title" class="form-control" placeholder="Title" value="" autocomplete="off" required>
</div>
<div class="form-group col-md-12">
  <label class="form-label">MailDetails <span class="text-danger">*</span></label>
  <textarea class="form-control" id="editor1" name="Message" required></textarea>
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
</body>
</html>
