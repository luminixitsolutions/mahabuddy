<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Complaints";
$Page = "View-Teacher-Complaints";
?>
<!DOCTYPE html>
<html lang="en" class="default-style layout-fixed layout-navbar-fixed">
<head>
<title><?php echo $Proj_Title; ?> | View Teacher Complaints List</title>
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
  $sql11 = "DELETE FROM tbl_pages WHERE id = '$id'";
  $conn->query($sql11);
 
  
  ?>
    <script type="text/javascript">
      alert("Deleted Successfully!");
       window.location.href="view-pages.php";
    </script>
<?php } ?>

<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">Teacher Complaints List</h4>

<div class="card">
<div class="card-datatable table-responsive">
<table id="example" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
          <thead>
                                <tr>
                          <th>#</th>
                          <th>Teacher Name</th>
                          <th>School Name</th>
                          <th>Contact No</th>
                          <th>Title</th>
                          <th>Complaints</th>
                          <th>Date</th>
                          <th>Status</th>
                     
                                </tr>
                            </thead>
                            <tbody>
                             <?php 
             $i=1;                
            $sql = "SELECT tc.*,tu.Fname,tu.Lname,tu2.SchoolName,tu.Phone FROM tbl_complaints tc 
                    LEFT JOIN tbl_users tu ON tu.id=tc.UserId 
                    LEFT JOIN tbl_users tu2 ON tu2.id=tu.SchoolId 
                    WHERE tc.Roll=3";
            $res = $conn->query($sql);
            while($row = $res->fetch_assoc())
            {
             
             ?>
            <tr>
               <td><?php echo $i;?></td>
             <td><?php echo $row['Fname']." ".$row['Lname']; ?></td>
             <td><?php echo $row['Phone']; ?></td>  
             <td><?php echo $row['SchoolName']; ?></td>  
             <td><?php echo $row['Title']; ?></td>
             <td><?php echo $row['Complaints']; ?></td>
             <td><?php echo date("d/m/Y", strtotime(str_replace('-', '/',$row['CreatedDate']))); ?></td>
            <td><?php echo $row['Status']; ?></td>

           <!--  <td>
              
              <a href="add-complaint.php?id=<?php echo $row['id']; ?>&page=Update" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit"><i class="icon feather icon-edit f-16  text-success"></i></a>&nbsp;&nbsp;<a onClick="return confirm('Are you sure you want delete this Project?\nNote : Delete all records related this Project (Y/N)');" href="<?php echo $_SERVER['PHP_SELF']; ?>?id=<?php echo $row['id']; ?>&action=delete" data-toggle="tooltip" data-placement="top" title data-original-title="Delete"><i class="feather icon-trash-2 ml-3 f-16 text-danger"></i></a>
        
            </td> -->
               
                 
              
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
