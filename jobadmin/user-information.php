<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Customers";
$Page = "View-Customers";
?>
<!DOCTYPE html>
<html lang="en" class="default-style layout-fixed layout-navbar-fixed">
<head>
<title><?php echo $Proj_Title; ?> | View Customer Information</title>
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
$id = $_GET['id'];
$sql7 = "SELECT * FROM tbl_users WHERE id='$id'";
$row7 = getRecord($sql7);
?>
<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0"><?php echo $row7["Fname"]." ".$row7["Lname"]." (".$row7["CustomerId"].")"; ?>
<span style="float: right;">
<?php if($_GET['pageval'] == 'faculty'){?> 
<a href="add-faculty.php?id=<?php echo $_GET['id']; ?>" class="btn btn-primary">Edit</a>
<?php } if($_GET['pageval'] == 'parent'){?>
<a href="add-parent.php?id=<?php echo $_GET['id']; ?>" class="btn btn-primary">Edit</a>
<?php } ?>    
&nbsp;
<button type="button" class="btn btn-default" onclick="window.close();">Cancel</button>
</span>
</h4>
<div class="card overflow-hidden" style="width: 100%;">
<div class="row no-gutters row-bordered row-border-light">
<div class="col-md-3 pt-0">
<div class="list-group list-group-flush account-settings-links">
<a class="list-group-item list-group-item-action active" data-toggle="list" href="#account-general">Personal Information</a>

<a class="list-group-item list-group-item-action" data-toggle="list" href="#account-connections">Complaints</a>



</div>
</div>
<div class="col-md-9">
<div class="tab-content">
<div class="tab-pane fade show active" id="account-general">
<div class="card-body media align-items-center">
<?php if($row7["Photo"] == '') {?>
  <img src="user_icon.jpg" class="d-block ui-w-80"  style="width: 80px;height: 80px;"> 
<?php } else if(file_exists('../uploads/'.$row7["Photo"])){?>
   <img src="../uploads/<?php echo $row7["Photo"];?>" class="d-block ui-w-80" alt="" style="width: 80px;height: 80px;">
<?php }  else{?>
    <img src="user_icon.jpg" class="d-block ui-w-80" style="width: 80px;height: 80px;"> 
<?php } ?>	
</div>
<hr class="border-light m-0">
<div class="card-body">
<div class="form-group">
<label class="form-label">Package Amount</label>
<input type="text" class="form-control mb-1" disabled="" value="<?php echo $row7["PkgAmount"]; ?>">
<div class="clearfix"></div>
</div>
<div class="form-group">
<label class="form-label">Name</label>
<input type="text" class="form-control" value="<?php echo $row7["Fname"]." ".$row7["Lname"]; ?>" disabled>
<div class="clearfix"></div>
</div>
<div class="form-group">
<label class="form-label">E-mail</label>
<input type="text" class="form-control mb-1" value="<?php echo $row7["EmailId"]; ?>" disabled>
</div>
<div class="form-row">
<div class="form-group col-md-6">
<label class="form-label">Phone No</label>
<input type="text" class="form-control" value="<?php echo $row7["Phone"]; ?>" disabled>
<div class="clearfix"></div>
</div>
<div class="form-group col-md-6">
<label class="form-label">Another Phone No</label>
<input type="text" class="form-control" value="<?php echo $row7["Phone2"]; ?>" disabled>
<div class="clearfix"></div>
</div>
</div>
<div class="form-group">
<label class="form-label">Address</label>
<textarea class="form-control mb-1" disabled=""><?php echo $row7["Address"]; ?></textarea>
</div>

<div class="form-group">
<label class="form-label">Registered Date</label>
<input type="text" class="form-control mb-1" value="<?php echo date("d/m/Y", strtotime(str_replace('-', '/',$row7["CreatedDate"]))); ?>" disabled>
</div>

<div class="form-group">
<tr>
<td>Status:</td>
<td>
<?php if($row7["Status"]==1) {?>	
<span class="badge badge-outline-success">Active</span>
<?php } else{?>
<span class="badge badge-outline-danger">In-Active</span>
<?php } ?>	
</td>
</tr>
</div>
</div>
</div>



<div class="tab-pane fade" id="account-connections">
<div class="card-body pb-2">
<div class="card">
<div class="card-datatable table-responsive">
<table id="example" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
        <thead>
            <tr>
               <th>#</th>
                <th>Customer Name</th>
                <th>Customer Contact No</th>
                <th>Package Name</th>
                <th>Payment Id</th>
                <th>Amount</th>
                <th>Payment Status</th>
                <th>Payment Date</th>
                
            </tr>
        </thead>
        <tbody>
            
            <tr>
               <td><?php echo $i; ?></td>
                <td><?php echo $row['buyer_name']; ?></td>
                <td><?php echo $row['buyer_phone']; ?></td>
                <td><?php echo $row['Name']; ?></td>
                <td><?php echo $row['payment_id']; ?></td>
                <td>&#8377;<?php echo $row['amount']; ?></td>
                <td><?php echo $row['payment_status']; ?></td>
                <td><?php echo $row['created_at']; ?></td>
              
            </tr>
          
        </tbody>
    </table>
</div>
</div>
</div>
</div>



</div>
</div>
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
    $('#example2').DataTable({
      
    });
    $('#example3').DataTable({
      
    });
});
</script>
</body>
</html>
