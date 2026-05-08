<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Reports";
$Page = "Faculty-Report";
?>
<!DOCTYPE html>
<html lang="en" class="default-style layout-fixed layout-navbar-fixed">
<head>
<title><?php echo $Proj_Title; ?> | View Faculty Report</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
<meta name="description" content="" />
<meta name="keywords" content="">
<meta name="author" content="" />
<?php include_once 'header_script.php'; ?>
<link rel="stylesheet" href="assets/libs/datatable-buttons/buttons.dataTables.min.css">
</head>
<body>

<div class="layout-wrapper layout-2">
<div class="layout-inner">

<?php include_once 'sidebar.php'; ?>


<div class="layout-container">

<?php include_once 'top_header.php'; ?>



<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">Faculty Reports</h4>

<div class="card mb-4">
<div class="card-body">
<div id="alert_message"></div>
<form id="validation-form" method="post" enctype="multipart/form-data">
<div class="form-row">
<div class="form-group col-md-3">
<label class="form-label">School</label>
  <select class="form-control" id="SchoolId" name="SchoolId">
<option selected="" value="">All</option>
<?php 
        $q = "select id,SchoolName from tbl_users WHERE Status='1' AND Roll=2";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
<option <?php if($_POST['SchoolId']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['SchoolName']; ?></option>
<?php } ?></select>
<div class="clearfix"></div>
</div>


<div class="form-group col-md-3">
<label class="form-label">District</label>
  <select class="form-control" id="CityId" name="CityId">
<option selected="" disabled="">Select City/District</option>
  <?php 
        $q = "select * from tbl_city ORDER BY Name ASC";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
<option <?php if($_POST['CityId']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
              <?php } ?>
</select>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-2">
<label class="form-label">From Date </label>
<input type="date" name="FromDate" id="FromDate" class="form-control" value="<?php echo $_POST['FromDate'] ?>" autocomplete="off">
</div>
<div class="form-group col-md-2">
<label class="form-label">To Date</label>
<input type="date" name="ToDate" id="ToDate" class="form-control" value="<?php echo $_POST['ToDate'] ?>" autocomplete="off">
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
<table id="example" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
        <thead>
            <tr>
               <th>Photo</th>
                <th>Faculty Name</th>
                <th>School Name</th>
                <th>Contact No</th>
                <th>Email Id</th>
                <th>Password</th>
                <th>Address</th>
                <th>Status</th>
                <th>Register Date</th>
               
            
            </tr>
        </thead>
        <tbody>
            <?php 
            $sql = "SELECT tu.*,ts.SchoolName FROM tbl_users tu INNER JOIN tbl_users ts ON tu.SchoolId=ts.id WHERE tu.Roll=3 ";
            if($_POST['SchoolId']!=''){
              $sql.=" AND tu.SchoolId='".$_POST['SchoolId']."'";
            }
            if($_POST['CityId']!=''){
              $sql.=" AND tu.CityId='".$_POST['CityId']."'";
            }
            if($_POST['FromDate']!=''){
              $sql.=" AND tu.CreatedDate>='".$_POST['FromDate']."'";
            }
            if($_POST['ToDate']!=''){
              $sql.=" AND tu.CreatedDate<='".$_POST['ToDate']."'";
            }
             $sql.=" ORDER BY tu.CreatedDate DESC";
             //echo $sql;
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
                <td><?php echo $row['SchoolName']; ?></td>
           
                <td><?php echo $row['Phone']; ?></td>
                <td><?php echo $row['EmailId']; ?></td>
                <td><?php echo $row['Password']; ?></td>
                  <td><?php echo $row['Address']; ?></td>
              
                    
                 <td><?php if($row['Status']=='1'){echo "<span style='color:green;'>Approved</span>";} else { echo "<span style='color:red;'>Pending</span>";} ?></td>
            <td><?php echo date("d/m/Y", strtotime(str_replace('-', '/',$row['CreatedDate']))); ?></td>
           
         
              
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

<script src="https://cdn.datatables.net/buttons/2.0.1/js/dataTables.buttons.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>

<script src="https://cdn.datatables.net/buttons/2.0.1/js/buttons.html5.min.js"></script>

<script type="text/javascript">
 
	$(document).ready(function() {
    $('#example').DataTable({
      dom: 'Bfrtip',
        buttons: [
           
            'excelHtml5'
          
        ]
    });
});
</script>
</body>
</html>
