<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage="Page";
$Page = "About";
?>
<!DOCTYPE html>
<html lang="en" class="default-style layout-fixed layout-navbar-fixed">
<head>
<title><?php echo $Proj_Title; ?> - About Us</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
<meta name="description" content="">
<meta name="author" content="" />
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-PMLPJ8GKE1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-PMLPJ8GKE1');
</script>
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
$sql = "SELECT * FROM tbl_cms_details WHERE id=1";
$row = getRecord($sql);
  if(isset($_POST['submit'])){
    $AboutUs = addslashes(trim($_POST['AboutUs']));
    $PrivacyPolicy = addslashes(trim($_POST['PrivacyPolicy']));
    $Terms_Condition = addslashes(trim($_POST['Terms_Condition']));
    $Cancellation = addslashes(trim($_POST['Cancellation']));
   /* $OldPhoto = $_POST['OldPhoto'];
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
*/
    $sql = "UPDATE tbl_cms_details SET AboutUs='$AboutUs' WHERE id='1'";
    $conn->query($sql);?>
    <script>
        alert("Content Update Successfully");
        window.location.href="about-us.php";
    </script>
    <?php 
  }
 ?>

<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">About Us</h4>
<div class="text-muted small mt-0 mb-4 d-block breadcrumb">
<ol class="breadcrumb">
<li class="breadcrumb-item"><a href="index.php"><i class="feather icon-home"></i></a></li>
<li class="breadcrumb-item">Masters</li>
<li class="breadcrumb-item active">About Us</li>
</ol>
</div>

<div class="card mb-4">
<div class="card-body">
<div id="alert_message"></div>
<form id="validation-form" method="post" enctype="multipart/form-data">
<div class="form-row">
<div class="form-group col-md-12">
  <label class="form-label">About Us</label>
  <textarea class="form-control" name="AboutUs" id="editor1"><?php echo $row["AboutUs"]; ?></textarea>
</div>

<!-- <div class="form-group col-md-12">
  <label class="form-label">Privacy Policy</label>
  <textarea class="form-control" name="PrivacyPolicy" id="editor2"><?php echo $row["PrivacyPolicy"]; ?></textarea>
</div>

<div class="form-group col-md-12">
  <label class="form-label">Terms & Condition</label>
  <textarea class="form-control" name="Terms_Condition" id="editor3"><?php echo $row["Terms_Condition"]; ?></textarea>
</div> -->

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
    /*    CKEDITOR.replace( 'editor2');
        CKEDITOR.replace( 'editor3');*/
      
</script>
</body>
</html>
