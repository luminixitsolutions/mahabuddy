<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage="Page";
$Page = "Add-Blogs";

?>
<!DOCTYPE html>
<html lang="en" class="default-style layout-fixed layout-navbar-fixed">
<head>
<title><?php echo $Proj_Title; ?> - Courses</title>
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
$id = $_GET['id'];
$sql7 = "SELECT * FROM tbl_blogs WHERE id='$id'";
$res7 = $conn->query($sql7);
$row7 = $res7->fetch_assoc();
?>

<?php 
  if(isset($_POST['submit'])){
     $Title = addslashes(trim($_POST["Title"]));
     
      function php_slug($string)  
     {  
          $slug = preg_replace('/[^a-z0-9-]+/', '-', trim(strtolower($string)));  
          return $slug;  
     }

 $url = php_slug($Title);
   
$Status = $_POST["Status"];
$BlogDate = $_POST['BlogDate'];
$Details = addslashes(trim($_POST["Details"]));
$ShortDetails = addslashes(trim($_POST["ShortDetails"]));
$CreatedDate = date('Y-m-d');
$ModifiedDate = date('Y-m-d');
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

if($_GET['id']==''){
    $qx = "INSERT INTO tbl_blogs SET Title='$Title',Status='$Status',Photo='$Photo',BlogDate = '$BlogDate',Details='$Details',CreatedDate='$CreatedDate',ShortDetails='$ShortDetails',url='$url'";
  $conn->query($qx);
  echo "<script>alert('Blog Added Successfully!');window.location.href='view-blogs.php';</script>";
}
else{
     $query2 = "UPDATE tbl_blogs SET Title='$Title',Status='$Status',Photo='$Photo',BlogDate = '$BlogDate',Details='$Details',ModifiedDate='$ModifiedDate',ShortDetails='$ShortDetails',url='$url' WHERE id = '$id'";
  $conn->query($query2);
  echo "<script>alert('Blog Updated Successfully!');window.location.href='view-blogs.php';</script>";
}
    //header('Location:courses.php'); 

  }
 ?>

<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">Blogs</h4>
<div class="text-muted small mt-0 mb-4 d-block breadcrumb">
<ol class="breadcrumb">
<li class="breadcrumb-item"><a href="index.php"><i class="feather icon-home"></i></a></li>
<li class="breadcrumb-item">Masters</li>
<li class="breadcrumb-item active">Blogs</li>
</ol>
</div>

<div class="card mb-4">
<div class="card-body">
<div id="alert_message"></div>
<form id="validation-form" method="post" enctype="multipart/form-data">
<div class="form-row">

  
<div class="form-group col">
<label class="form-label">Title <span class="text-danger">*</span></label>
<input type="text" name="Title" class="form-control" id="Title" placeholder="Title" value="<?php echo $row7["Title"]; ?>" required>
<div class="clearfix"></div>
</div>

<div class="form-group col-lg-12">
<label class="form-label">Short Details <span class="text-danger">*</span></label>
<textarea name="ShortDetails" class="form-control" placeholder="Short Details" required><?php echo $row7["ShortDetails"]; ?></textarea>
<div class="clearfix"></div>
</div>

<div class="form-group col-lg-12">
<label class="form-label">Details <span class="text-danger">*</span></label>
<textarea name="Details" class="form-control" id="editor1" placeholder="Details" required><?php echo $row7["Details"]; ?></textarea>
<div class="clearfix"></div>
</div>

<div class="form-group col">
<label class="form-label">Blog Date <span class="text-danger">*</span></label>
<input type="date" name="BlogDate" class="form-control" id="BlogDate" placeholder="Blog Date" value="<?php echo $row7["BlogDate"]; ?>" required>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-12">
  <label class="form-label"> Image </label>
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
</body>
</html>