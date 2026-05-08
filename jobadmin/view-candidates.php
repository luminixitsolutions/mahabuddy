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



<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">List Of Candidates</h4><br>

<div class="card">
<div class="card-datatable table-responsive">
<table id="example" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
        <thead>
            <tr>
               <th>Photo</th>
    
                <th>Candidate Name</th>
                <th>Phone</th>
                <th>Resume</th>
                <th>Applied For</th>
                <th>Status</th>
                <th>Date</th>
               
                <!-- <th>Action</th> -->
   
            </tr>
        </thead>
        <tbody>
            <?php 
            $sql = "SELECT taj.*,tp.Title As JobTitle,tu.Fname,tu.Lname,tu.Photo,tu.File,tu.url FROM tbl_applied_jobs taj 
                    LEFT JOIN tbl_post_jobs tp ON tp.id=taj.JobId 
                    LEFT JOIN tbl_users tu ON tu.id=taj.UserId 
                    WHERE tu.Roll=2";
            if($_GET['jobid']!=''){
              $sql.= " AND taj.JobId='".$_GET['jobid']."'";
            } 

            $sql.= "ORDER BY tu.CreatedDate DESC";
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
          
             <td><a href="../employer-profile/id/<?php echo $row['UserId']; ?>/url/<?php echo $row['url']; ?>" target="_blank"><?php echo $row['Fname']." ".$row['Lname']; ?></a></td>
             <td><?php echo $row['Phone']; ?></td>
              <td> <?php if($row["File"] == '') {?>
                  <span style="color:red;">Resume Not Found!</span>
                <?php } else if(file_exists('../uploads/'.$row["File"])){?>  
                <a href="../uploads/<?php echo $row['File']; ?>" target="_blank"><i class="feather icon-download"></i> Download</a>
                <?php } else{?>
                  <span style="color:red;">Resume Not Found!</span>
                <?php } ?></td>  
           
                <td><?php echo $row['JobTitle']; ?></td>
                <td><?php if($row['Status']=='1'){echo "<span class='badge badge-pill badge-success'>Approved</span>";} else if($row['Status']=='2'){echo "<span class='badge badge-pill badge-danger'>Reject</span>";} else { echo "<span class='badge badge-pill badge-secondary'>N/A</span>";} ?></td>
                 <td><?php echo date("d/m/Y", strtotime(str_replace('-', '/',$row['CreatedDate']))); ?></td>
           
              
           <!--  <td>
               <a href="../employer-profile/id/<?php echo $row['UserId']; ?>/url/<?php echo $row['url']; ?>" data-toggle="tooltip" data-placement="top" title="" data-original-title="View" target="_blank"><i class="lnr lnr-eye mr-2"></i></a>&nbsp;&nbsp;
              <a href="send-message.php?id=<?php echo $row['UserId']; ?>&jobid=<?php echo $row['JobId'];?>" data-toggle="tooltip" data-placement="top" title="" data-original-title="Message"><i class="lnr lnr-envelope mr-2"></i></a>&nbsp;&nbsp;
              <a onClick="return confirm('Are you sure you want Approve?');" href="<?php echo $_SERVER['PHP_SELF']; ?>?id=<?php echo $row['id']; ?>&action=approve" data-toggle="tooltip" data-placement="top" title="" data-original-title="Approve"><i class="feather icon-check mr-2"></i></a>&nbsp;&nbsp;
              <a onClick="return confirm('Are you sure you want Reject?');" href="<?php echo $_SERVER['PHP_SELF']; ?>?id=<?php echo $row['id']; ?>&action=reject" data-toggle="tooltip" data-placement="top" title="" data-original-title="Reject"><i class="feather icon-x-circle mr-2"></i></a>&nbsp;&nbsp;<a onClick="return confirm('Are you sure you want delete this Employee?\nNote : Delete all records related this Employee (Y/N)');" href="<?php echo $_SERVER['PHP_SELF']; ?>?id=<?php echo $row['id']; ?>&action=delete" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"><i class="lnr lnr-trash text-danger"></i></a>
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
