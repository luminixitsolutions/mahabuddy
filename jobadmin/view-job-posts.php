<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage="Job-Post";
$Page = "View-Job-Post";
?>
<!DOCTYPE html>
<html lang="en" class="default-style layout-fixed layout-navbar-fixed">
<head>
<title><?php echo $Proj_Title; ?> | View Job Post</title>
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
if($_REQUEST["action"]=="delete")
{
  $id = $_REQUEST["id"];
  $sql11 = "DELETE FROM tbl_post_jobs WHERE id = '$id'";
  $conn->query($sql11);
  $sql11 = "DELETE FROM tbl_applied_jobs WHERE JobId = '$id'";
  $conn->query($sql11);
 
  
  ?>
    <script type="text/javascript">
      alert("Deleted Successfully!");
       window.location.href="view-job-posts.php";
    </script>
<?php } ?>

<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">List Of Job Posts
  <span style="float: right;">
<a href="post-job.php" class="btn btn-secondary btn-round"><i class="ion ion-md-add mr-2"></i> Post New Job</a></span></h4><br>

<div class="card">
<div class="card-datatable table-responsive">
<table id="example" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
        <thead>
            <tr>
               <th>Job Title</th>
    
                <th>Company</th>
                <th>Job Category</th>
                <th>Experience</th>
                <th>Location</th>
                <th>Vacancy</th>
               
                
                <th>Salary</th>
                <th>Status</th>
                <th>Register Date</th>
                <th>Action</th>
   
            </tr>
        </thead>
        <tbody>
            <?php 
            
             if($_GET['compid']!=''){
             $sql = "SELECT tp.*,td.Name As Category,tu.CompName FROM tbl_post_jobs tp 
                    LEFT JOIN tbl_category td ON td.id=tp.CatId 
                    LEFT JOIN tbl_users tu ON tu.id=tp.CompId WHERE tp.CompId='".$_GET['compid']."' AND tp.DeletStatus=0
                     ORDER BY tp.CreatedDate DESC";
             }   
             if($_GET['recid']!=''){
              $sql = "SELECT tp.*,td.Name As Category,tu.CompName FROM tbl_post_jobs tp 
                    LEFT JOIN tbl_category td ON td.id=tp.CatId 
                    LEFT JOIN tbl_users tu ON tu.id=tp.CompId WHERE tp.RecId='".$_GET['recid']."' AND tp.DeletStatus=0
                     ORDER BY tp.CreatedDate DESC";   
             }
             else{
               $sql = "SELECT tp.*,td.Name As Category,tu.CompName FROM tbl_post_jobs tp 
                    LEFT JOIN tbl_category td ON td.id=tp.CatId 
                    LEFT JOIN tbl_users tu ON tu.id=tp.CompId WHERE tp.DeletStatus=0
                     ORDER BY tp.CreatedDate DESC"; 
             }     
            $res = $conn->query($sql);
            while($row = $res->fetch_assoc())
            {
             
             ?>
            <tr>
             <td><?php echo $row['Title']; ?></td>
              <td><?php echo $row['CompName']; ?></td>
                <td><?php echo $row['Category']; ?></td>
           
                <td><?php echo $row['Experience']; ?></td>
                <td><?php echo $row['JobLocation']; ?></td>
                <td><?php echo $row['Vaccancy']; ?></td>
                
             
                  <td><?php echo $row['MinSalary']." - ".$row['MaxSalary']; ?></td>
              
                    
                 <td><?php if($row['Status']=='1'){echo "<span style='color:green;'>Approved</span>";} else { echo "<span style='color:red;'>Pending</span>";} ?></td>
            <td><?php echo date("d/m/Y", strtotime(str_replace('-', '/',$row['CreatedDate']))); ?></td>
           
            <td>
              <a href="post-job.php?id=<?php echo $row['id']; ?>" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit"><i class="lnr lnr-pencil mr-2"></i></a>&nbsp;&nbsp;<a onClick="return confirm('Are you sure you want delete this Job?\nNote : Delete all records related this Job (Y/N)');" href="<?php echo $_SERVER['PHP_SELF']; ?>?id=<?php echo $row['id']; ?>&action=delete" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"><i class="lnr lnr-trash text-danger"></i></a>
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
