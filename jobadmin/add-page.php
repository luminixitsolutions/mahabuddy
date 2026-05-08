<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage="Page";
$Page = "Add-Page";
?>
<!DOCTYPE html>
<html lang="en" class="default-style layout-fixed layout-navbar-fixed">
<head>
<title><?php echo $Proj_Title; ?> - <?php if($_GET['id']) {?>Edit <?php } else{?> Add <?php } ?> Page</title>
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
$sql7 = "SELECT * FROM tbl_pages WHERE id='$id'";
$res7 = $conn->query($sql7);
$row7 = $res7->fetch_assoc();

if(isset($_POST['submit'])){
$id = $_POST['id'];
$Details = addslashes(trim($_POST['Details']));
$Title = addslashes(trim($_POST['Title']));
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
  $Photo = $row7['Photo'];
}

if($id == ''){
$sql = "INSERT INTO tbl_pages SET Details='$Details',Title='$Title',Photo='$Photo'";
$conn->query($sql);
$PostId = mysqli_insert_id($conn);

if (isset($_FILES['MulPhotos'])) {
    $errors = array();
    foreach ($_FILES['MulPhotos']['tmp_name'] as $key => $tmp_name) {
        $file_name = $key . $_FILES['MulPhotos']['name'][$key];
        $file_size = $_FILES['MulPhotos']['size'][$key];
        $file_tmp = $_FILES['MulPhotos']['tmp_name'][$key];
        $file_type = $_FILES['MulPhotos']['type'][$key];
        $FileName = $_FILES['MulPhotos']['name'][$key];
        
        if ($file_size > 2097152) {
            $errors[] = 'File size must be less than 2 MB';
        }
        if ($file_name == '0' || $file_size == '0') {} else {
             $query = "INSERT into tbl_page_images SET PostId='$PostId',Files='$file_name',FileName='$FileName'";
            $desired_dir = "../uploads/";
            if (empty($errors) == true) {
                if (is_dir($desired_dir) == false) {
                    mkdir("$desired_dir", 0700); // Create directory if it does not exist
                }
                if (is_dir("$desired_dir/" . $file_name) == false) {
                    move_uploaded_file($file_tmp, "../uploads/" . $file_name);
                } else {
                    // rename the file if another one exist
                    $new_dir = "../uploads/" . $file_name . time();
                    rename($file_tmp, $new_dir);
                }
                $conn->query($query);
            } else {
                print_r($errors);
            }
        }
        if (empty($error)) {
           
           
        }
    }
}

if (isset($_FILES['Files'])) {
    $errors = array();
    foreach ($_FILES['Files']['tmp_name'] as $key => $tmp_name) {
        $file_name = $key . $_FILES['Files']['name'][$key];
        $file_size = $_FILES['Files']['size'][$key];
        $file_tmp = $_FILES['Files']['tmp_name'][$key];
        $file_type = $_FILES['Files']['type'][$key];
        $FileName = $_FILES['Files']['name'][$key];
        
        if ($file_size > 2097152) {
            $errors[] = 'File size must be less than 2 MB';
        }
        if ($file_name == '0' || $file_size == '0') {} else {
             $query = "INSERT into tbl_page_files SET PostId='$PostId',Files='$file_name',FileName='$FileName'";
            $desired_dir = "../uploads/";
            if (empty($errors) == true) {
                if (is_dir($desired_dir) == false) {
                    mkdir("$desired_dir", 0700); // Create directory if it does not exist
                }
                if (is_dir("$desired_dir/" . $file_name) == false) {
                    move_uploaded_file($file_tmp, "../uploads/" . $file_name);
                } else {
                    // rename the file if another one exist
                    $new_dir = "../uploads/" . $file_name . time();
                    rename($file_tmp, $new_dir);
                }
                $conn->query($query);
            } else {
                print_r($errors);
            }
        }
        if (empty($error)) {
           
           
        }
    }
}

 $number33 = count($_POST["YoutubeLink"]);
            if($number33 > 0)  
            {  
                for($i=0; $i<$number33; $i++)  
                {  
                    if(trim($_POST["YoutubeLink"][$i] != ''))  
                    {
                    $Links = addslashes(trim($_POST['YoutubeLink'][$i]));
                    $sql = "INSERT INTO tbl_youtube_links SET PostId='$PostId',Links='$Links'";
                    $conn->query($sql);
                    }
                }
            } 

?>
<script type="text/javascript">
  alert("Page Created Successfully!");
  window.location.href="view-pages.php";
  exit();
</script>
<?php
}
}
?>

<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0"><?php if($_GET['id']) {?>Update <?php } else{?> Create <?php } ?> Page</h4>
<div class="text-muted small mt-0 mb-4 d-block breadcrumb">
<ol class="breadcrumb">
<li class="breadcrumb-item"><a href="index.php"><i class="feather icon-home"></i></a></li>
<li class="breadcrumb-item">Page</li>
<li class="breadcrumb-item active"><?php if($_GET['id']) {?>Edit <?php } else{?> Add <?php } ?> Page</li>
</ol>
</div>
<div class="card mb-4">
<div class="card-body">
<div id="alert_message"></div>
<form id="validation-form" method="post" autocomplete="off" enctype="multipart/form-data">
  <input type="hidden" name="id" value="<?php echo $_GET['id']; ?>" id="userid">
<div class="form-row">

<div class="form-group col-md-12">
<label class="form-label">Title <span class="text-danger">*</span></label>
<input type="text" name="Title" class="form-control" id="Title" placeholder="Title" value="<?php echo $row7['Title']; ?>" required>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-12">
  <label class="form-label">Description <span class="text-danger">*</span></label>
  <textarea class="form-control" name="Details" id="editor1"><?php echo $row7["Details"]; ?></textarea>
</div>


<div class="form-group col-md-12">
  <label class="form-label">Photo </label>
<label class="custom-file">
<input type="file" class="custom-file-input" id="Photo" name="Photo" style="opacity: 1;">
<input type="hidden" name="OldPhoto" id="OldPhoto">
<span class="custom-file-label"></span><br>
</label>
</div>


<div class="form-group col-md-12">
  <label class="form-label">Multiple Photo </label>
<label class="custom-file">
<input type="file" class="custom-file-input" id="MulPhotos" name="MulPhotos[]" style="opacity: 1;" multiple>
<span class="custom-file-label"></span><br>
</label>
</div>

<div class="form-group col-md-12">
  <label class="form-label">Attach Files </label>
<label class="custom-file">
<input type="file" class="custom-file-input" id="Files" name="Files[]" style="opacity: 1;" multiple>
<span class="custom-file-label"></span><br>
</label>
</div>


<?php for($i=1;$i<=10;$i++){?>
<div class="form-group col-md-6">
<label class="form-label">Youtube Video Link - <?php echo $i;?> </label>
<input type="text" name="YoutubeLink[]" class="form-control" id="Title" placeholder="" value="<?php echo $row7['Title']; ?>">
<div class="clearfix"></div>
</div>
<?php } ?>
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

<script type="text/javascript">
  CKEDITOR.replace( 'editor1');
 </script>
</body>
</html>
