<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Reports";
$Page = "Company-Reports";
?>
<!DOCTYPE html>
<html lang="en" class="default-style layout-fixed layout-navbar-fixed">
<head>
<title><?php echo $Proj_Title; ?> | View Company Reports</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
<meta name="description" content="" />
<meta name="keywords" content="">
<meta name="author" content="" />
<?php include_once 'header_script.php'; ?>

<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.bootstrap.min.css">
 <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.1.0/css/buttons.dataTables.min.css">
</head>
<body>

<div class="layout-wrapper layout-2">
<div class="layout-inner">

<?php include_once 'sidebar.php'; ?>


<div class="layout-container">

<?php include_once 'top_header.php'; ?>



<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">Company Report
  
</h4>

<div class="card mb-4">
<div class="card-body">
<div id="alert_message"></div>
<form id="validation-form" method="post" enctype="multipart/form-data">
<div class="form-row">

<div class="form-group col-md-3">
    <label class="form-label">State </label>
<select class="form-control" id="StateId" name="StateId" >
<option selected="" disabled="">Select State</option>
 <?php 
        $q = "select * from tbl_state WHERE CountryId='1' ORDER BY Name ASC";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option <?php if($_REQUEST['StateId']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
              <?php } ?>
</select>
  </div>
  <div class="form-group col-md-3">
      <label class="form-label">City/District </label>
<select class="form-control" id="CityId" name="CityId">
<option selected="" disabled="">Select City/District</option>
  <?php 
 $StateId = $_REQUEST['StateId'];
        $q = "select * from tbl_city WHERE StateId='$StateId' ORDER BY Name ASC";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option <?php if($_REQUEST['CityId']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
              <?php } ?>
</select>
  </div>
<div class="form-group col-md-2">
<label class="form-label">From Date </label>
<input type="date" name="FromDate" id="FromDate" class="form-control" value="<?php echo $_POST['FromDate'] ?>" autocomplete="off">
</div>
<div class="form-group col-md-2">
<label class="form-label">To Date</label>
<input type="date" name="ToDate" id="ToDate" class="form-control" value="<?php echo $_POST['ToDate'] ?>" autocomplete="off" >
</div>
<input type="hidden" name="Search" value="Search">
<div class="form-group col-md-2" style="padding-top:20px;">
<button type="submit" name="submit" class="btn btn-primary btn-finish">Search</button>
</div>
</div>

</form>
</div>
</div>
<style>
table, td, th {  
  border: 1px solid #ddd;
  text-align: left;
}

table {
  border-collapse: collapse;
  width: 100%;
}

th, td {
  padding: 15px;
}
</style>     
<div class="card" style="padding: 10px;">
<div class="card-datatable table-responsive">
<table id="example" class="table-striped table-bordered">
        <thead>
            <tr>
               <th>#</th>
    
                <th>Company Name</th>
                <th>Post Jobs</th>
                <th>Contact No</th>
                <th>Email Id</th>
                <th>Password</th>
                <th>Website</th>
                <th>Address</th>
                <th>State</th>
                <th>City</th>
                <th>Status</th>
                <th>Register Date</th>
               
            </tr>
        </thead>
        <tbody>
            <?php 
            $i=1;
            $sql = "SELECT tu.*,ts.Name As State,tc.Name As City FROM tbl_users tu 
                   
                    LEFT JOIN tbl_state ts ON ts.id=tu.StateId 
                    LEFT JOIN tbl_city tc ON tc.id=tu.CityId 
                    WHERE tu.Roll=3 ";
            
            if($_REQUEST['StateId']!=''){
              $sql.=" AND tu.StateId='".$_REQUEST['StateId']."'";
            }
            if($_REQUEST['CityId']!=''){
              $sql.=" AND tu.CityId='".$_REQUEST['CityId']."'";
            }
           
            if($_REQUEST['FromDate']!=''){
              $sql.=" AND tu.CreatedDate>='".$_REQUEST['FromDate']."'";
            }
            if($_REQUEST['ToDate']!=''){
              $sql.=" AND tu.CreatedDate<='".$_REQUEST['ToDate']."'";
            }        
            $sql.=" ORDER BY tu.CreatedDate DESC";   
            //echo $sql;     
            $res = $conn->query($sql);
            while($row = $res->fetch_assoc())
            {
                 $sql4 = "SELECT * FROM tbl_post_jobs WHERE CompId='".$row['id']."'";
                            $rncnt4 = getRow($sql4);
             
             ?>
            <tr>
              <td><?php echo $i;?></td>
             <td><?php echo $row['CompName']; ?></td>
              <td><a href="view-job-posts.php?compid=<?php echo $row['id'];?>" target="_blank"><?php echo $rncnt4;?></a></td>
           
                <td><?php echo $row['Phone']; ?></td>
                <td><?php echo $row['EmailId']; ?></td>
                <td><?php echo md5($row['Password']); ?></td>
                <td><?php echo $row['Website']; ?></td>
                  <td><?php echo $row['Address']; ?></td>
              <td><?php echo $row['State']; ?></td>
              <td><?php echo $row['City']; ?></td>
           
              <td><?php if($row['Status']=='1'){echo "<span style='color:green;'>Approved</span>";} else { echo "<span style='color:red;'>Pending</span>";} ?></td>
              <td><?php echo date("d/m/Y", strtotime(str_replace('-', '/',$row['CreatedDate']))); ?></td>
           
           
              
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.1.0/js/dataTables.buttons.min.js"></script>
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script> -->
<script src="https://cdn.datatables.net/buttons/2.1.0/js/buttons.html5.min.js"></script>
<script type="text/javascript">
 
	$(document).ready(function() {
    $('#example').DataTable({
      "scrollX": true,
        dom: 'Bfrtip',
        "order": [[ 2, "asc" ]],
        buttons: [
            
            'excelHtml5'
           
        ]
    });

      $(document).on("change", "#StateId", function(event){
  var val = this.value;
   var action = "getCity";
    $.ajax({
    url:"ajax_files/ajax_dropdown.php",
    method:"POST",
    data : {action:action,id:val},
    success:function(data)
    {
      $('#CityId').html(data);
    }
    });
 });
});
</script>
</body>
</html>
