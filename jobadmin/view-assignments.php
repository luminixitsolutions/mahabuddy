<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Assignments";
$Page = "View-Assignments";
?>
<!DOCTYPE html>
<html lang="en" class="default-style layout-fixed layout-navbar-fixed">
<head>
<title><?php echo $Proj_Title; ?> | Assignments</title>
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
  $sql11 = "DELETE FROM tbl_assignments WHERE id = '$id'";
  $conn->query($sql11);
 
  
  ?>
    <script type="text/javascript">
      alert("Deleted Successfully!");
       window.location.href="view-assignments.php";
    </script>
<?php } ?>

<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">View Assignments
<span style="float: right;">
<a href="add-assignment.php" class="btn btn-secondary btn-round"><i class="ion ion-md-add mr-2"></i> Add Assignment</a></span>
</h4>

<div class="card">
<div class="card-datatable table-responsive">
<table id="example" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
       <thead>
            <tr>
              <th>#</th>
              <th>Department</th>
              <th>Course Name</th>
              <th>Batch Name</th>
              <th>Assignment Name</th>
              <th>Document</th>
              <th>Created At</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
        </thead>
        <tbody>
          <?php 
            $i=1;
            $sql2 = "SELECT ts.*,td.Name As Department,tb.BatchName,tc.Name As Course FROM tbl_assignments ts 
                     LEFT JOIN tbl_departments td ON ts.DeptId = td.id 
                     LEFT JOIN tbl_courses tc ON ts.CourseId = tc.id 
                     LEFT JOIN tbl_batches tb ON ts.BatchId=tb.id 
                     ORDER BY ts.id DESC"; 
            $res2 = getList($sql2);
            foreach($res2 as $row){ ?>
            <tr>
              <td><?php echo $i; ?></td>
              <td><?php echo $row['Department']; ?></td>
              <td><?php echo $row['Course']; ?></td>
              <td><?php echo $row['BatchName']; ?></td>
              <td><?php echo $row['Title']; ?></td>
              <td>
                <?php if($row["File"] == '') {?>
                  <span style="color:red;">Assignments File Not Found!</span>
                <?php } else if(file_exists('../uploads/'.$row["File"])){?>  
                <a href="../uploads/<?php echo $row['File']; ?>" target="_blank"><i class="feather icon-download"></i> Download</a>
                <?php } else{?>
                  <span style="color:red;">Assignments File Not Found!</span>
                <?php } ?>
              </td>
              <td><?php echo date("d/m/Y", strtotime(str_replace('-', '/',$row['CreatedDate']))); ?></td>
              <td><?php if($row['Status']=='1'){echo "<span style='color:green;'>Active</span>";} else { echo "<span style='color:red;'>Inactive</span>";} ?></td>
              <td>
               <a href="add-assignment.php?id=<?php echo $row['id']; ?>" data-toggle="tooltip" data-placement="top" title="Edit" data-original-title="Edit"><i class="lnr lnr-pencil mr-2"></i></a>&nbsp;&nbsp;<a onClick="return confirm('Are you sure you want delete this Course?');" href="<?php echo $_SERVER['PHP_SELF']; ?>?id=<?php echo $row['id']; ?>&action=delete" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"><i class="lnr lnr-trash text-danger"></i></a>
              </td>
          </tr>
          <?php $i++;} ?>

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
