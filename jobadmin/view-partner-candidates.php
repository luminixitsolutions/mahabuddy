<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Freelancer";
$Page = "Job-Seeker-List";
?>
<!DOCTYPE html>
<html lang="en" class="default-style layout-fixed layout-navbar-fixed">
<head>
<title><?php echo $Proj_Title; ?> | View Students List</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
<meta name="description" content="" />
<meta name="keywords" content="">
<meta name="author" content="" />
<?php include_once 'header_script.php'; ?>

<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.bootstrap.min.css">
</head>
<body>

<div class="layout-wrapper layout-2">
<div class="layout-inner">

<?php include_once 'sidebar.php'; ?>


<div class="layout-container">

<?php include_once 'top_header.php'; ?>

<?php
if($_GET["action"]=="delete")
{
  $id = $_GET["id"];
  $sql11 = "DELETE FROM tbl_users WHERE id = '$id'";
  $conn->query($sql11);
  ?>
    <script type="text/javascript">
      alert("Deleted Successfully!");
      window.location.href="view-partner-candidates.php";
    </script>
<?php } ?>

<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">View Partner Job Seeker List

</h4>

<div class="card mb-4">
<div class="card-body">
<div id="alert_message"></div>
<form id="validation-form" method="post" enctype="multipart/form-data">
<div class="form-row">
  <div class="form-group col-md-3">
<label class="form-label">Partner</label>
<select class="select2-demo form-control" style="width: 100%" name="pid" id="pid" >
    <option value="all" selected="">All</option>
      <?php 
        $sql4 = "SELECT * FROM tbl_users WHERE Roll IN(9,22,23)";
        $row4 = getList($sql4);
        foreach($row4 as $result){
      ?>
        <option <?php if($_REQUEST['pid'] == $result['id']){?> selected <?php } ?> value="<?php echo $result['id']; ?>"><?php echo $result['Fname']." ".$result['Lname']; ?></option>
      <?php } ?>                                   
  </select>
<div class="clearfix"></div>
</div>


<div class="form-group col-md-2">
<label class="form-label">From Date </label>
<input type="date" name="FromDate" id="FromDate" class="form-control" value="<?php echo $_REQUEST['FromDate'] ?>" autocomplete="off">
</div>
<div class="form-group col-md-2">
<label class="form-label">To Date</label>
<input type="date" name="ToDate" id="ToDate" class="form-control" value="<?php echo $_REQUEST['ToDate'] ?>" autocomplete="off" >
</div>
<input type="hidden" name="Search" value="Search">
<div class="form-group col-md-2" style="padding-top:20px;">
<button type="submit" name="submit" class="btn btn-primary btn-finish">Search</button>
</div>
</div>

</form>
</div>
</div>

<div class="card">
<div class="card-datatable table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
        <thead>
            <tr>
               <th>Photo</th>
    
                <th>Candidate Name</th>
                <th>Contact No</th>
                <th>Email Id</th>
                <th>Password</th>
                <th>Category</th>
               
                
                <th>Address</th>
                <th>Status</th>
                <th>Register Date</th>
                <th>Action</th>
   
            </tr>
        </thead>
        <tbody>
            <?php 
            $sql = "SELECT tu.*,td.Name As Category FROM tbl_users tu 
                    LEFT JOIN tbl_category td ON td.id=tu.CatId 
                    
                    WHERE tu.Roll=2 ";
            if($_REQUEST['pid']!=''){
                if($_REQUEST['pid']=='all'){
                    $sql.=" ";
                }
                else{
                $sql.=" AND tu.CreatedBy='".$_REQUEST['pid']."'";
                }
            }
            if($_REQUEST['FromDate']!=''){
              $sql.=" AND tu.CreatedDate>='".$_REQUEST['FromDate']."'";
            }
            if($_REQUEST['ToDate']!=''){
              $sql.=" AND tu.CreatedDate<='".$_REQUEST['ToDate']."'";
            }      
            $sql.=" ORDER BY tu.CreatedDate DESC";
            $res = $conn->query($sql);
            while($row = $res->fetch_assoc())
            {
             
             ?>
            <tr>
               <td> <?php if($row["Photo"] == '') {?>
                  <img src="user_icon.jpg" class="d-block ui-w-40 rounded-circle"  style="width: 40px;height: 40px;"> 
                 <?php } else if(file_exists('../uploads/'.$row["Photo"])){?>
                 <img src="../uploads/<?php echo $row["Photo"];?>" class="d-block ui-w-40 rounded-circle" alt="" style="width: 40px;height: 40px;">
                  <?php }  else{?>
                 <img src="user_icon.jpg" class="d-block ui-w-40 rounded-circle" style="width: 40px;height: 40px;"> 
             <?php } ?></td>
          
              <td><?php echo $row['Fname']." ".$row['Lname']; ?></td>
                
           
                <td><?php echo $row['Phone']; ?></td>
                <td><?php echo $row['EmailId']; ?></td>
                <td><?php echo md5($row['Password']); ?></td>
                <td><?php echo $row['Category']; ?></td>
             
                  <td><?php echo $row['Address']; ?></td>
              
                    
                 <td><?php if($row['Status']=='1'){echo "<span style='color:green;'>Approved</span>";} else { echo "<span style='color:red;'>Pending</span>";} ?></td>
            <td><?php echo date("d/m/Y", strtotime(str_replace('-', '/',$row['CreatedDate']))); ?></td>
           
            <td>
              <a href="add-candidate.php?id=<?php echo $row['id']; ?>" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit"><i class="lnr lnr-pencil mr-2"></i></a>&nbsp;&nbsp;<a onClick="return confirm('Are you sure you want delete this Employee?\nNote : Delete all records related this Employee (Y/N)');" href="<?php echo $_SERVER['PHP_SELF']; ?>?id=<?php echo $row['id']; ?>&action=delete" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"><i class="lnr lnr-trash text-danger"></i></a>
            </td>
         
              
            </tr>
           <?php } ?>
        </tbody>
    </table>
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


<script src="https://cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.3/js/responsive.bootstrap.min.js"></script>


<script type="text/javascript">
 
	$(document).ready(function() {
    $('#example').DataTable({
      
    });
});
</script>
</body>
</html>
