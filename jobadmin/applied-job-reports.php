<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Reports";
$Page = "Applied-Job-Reports";
?>
<!DOCTYPE html>
<html lang="en" class="default-style layout-fixed layout-navbar-fixed">
<head>
<title><?php echo $Proj_Title; ?> | View Job Post Reports</title>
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
<h4 class="font-weight-bold py-3 mb-0">Job Post Report
  
</h4>

<div class="card mb-4">
<div class="card-body">
<div id="alert_message"></div>
<form id="validation-form" method="post" enctype="multipart/form-data">
<div class="form-row">
  <div class="form-group col-md-3">
<label class="form-label">Company</label>
<select class="select2-demo form-control" style="width: 100%" name="CompId" id="CompId" >
    <option value="" selected="">All</option>
      <?php 
        $sql4 = "SELECT * FROM tbl_users WHERE Status=1 AND Roll=3";
        $row4 = getList($sql4);
        foreach($row4 as $result){
      ?>
        <option <?php if($_REQUEST['CompId'] == $result['id']){?> selected <?php } ?> value="<?php echo $result['id']; ?>"><?php echo $result['CompName']; ?></option>
      <?php } ?>                                   
  </select>
<div class="clearfix"></div>
</div>
  <div class="form-group col-md-3">
<label class="form-label">Category</label>
<select class="select2-demo form-control" style="width: 100%" name="CatId" id="CatId" >
    <option value="" selected="">All</option>
      <?php 
        $sql4 = "SELECT * FROM tbl_category WHERE Status=1";
        $row4 = getList($sql4);
        foreach($row4 as $result){
      ?>
        <option <?php if($_REQUEST['CatId'] == $result['id']){?> selected <?php } ?> value="<?php echo $result['id']; ?>"><?php echo $result['Name']; ?></option>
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
    <th>Candidate Name</th>
                <th>Job Title</th>
    
                <th>Company</th>
                <th>Job Category</th>
                <th>Experience</th>
                <th>Location</th>
              <th>Resume</th>
                <th>Apply Date</th>
               
               
            </tr>
        </thead>
        <tbody>
            <?php 
            $i=1;
            $sql = "SELECT tpj.*,taj.CreatedDate As ApplyDate,tu.Fname,tu.Lname,tu.Phone,tpj.Title,tc.Name As Category,tu2.CompName,tu.File FROM `tbl_applied_jobs` taj 
LEFT JOIN tbl_users tu ON tu.id=taj.UserId 
LEFT JOIN tbl_post_jobs tpj ON tpj.id=taj.JobId 
LEFT JOIN tbl_category tc ON tc.id=tpj.CatId 
LEFT JOIN tbl_users tu2 ON tu2.id=tpj.CompId
                    WHERE tu.Roll=2 ";
            if($_REQUEST['CompId']!=''){
              $sql.=" AND tpj.CompId='".$_REQUEST['CompId']."'";
            }
            if($_REQUEST['CatId']!=''){
              $sql.=" AND tpj.CatId='".$_REQUEST['CatId']."'";
            }
            if($_REQUEST['CityId']!=''){
              $sql.=" AND tp.CityId='".$_REQUEST['CityId']."'";
            }
            if($_REQUEST['FreshExp']!=''){
              $sql.=" AND tp.FreshExp='".$_REQUEST['FreshExp']."'";
            }
            if($_REQUEST['CareerLevel']!=''){
              $sql.=" AND tp.Experience='".$_REQUEST['CareerLevel']."'";
            }
            if($_REQUEST['Sponsered']!=''){
              $sql.=" AND tp.Sponsered='".$_REQUEST['Sponsered']."'";
            }
            
            if($_REQUEST['FromDate']!=''){
              $sql.=" AND taj.CreatedDate>='".$_REQUEST['FromDate']."'";
            }
            if($_REQUEST['ToDate']!=''){
              $sql.=" AND taj.CreatedDate<='".$_REQUEST['ToDate']."'";
            }        
            $sql.=" ORDER BY taj.CreatedDate DESC";   
           // echo $sql;     
            $res = $conn->query($sql);
            while($row = $res->fetch_assoc())
            {
             
             ?>
            <tr>
              <td><?php echo $i;?></td>
               <td><?php echo $row['Fname']." ".$row['Lname']; ?></td>
             <td><?php echo $row['Title']; ?></td>
              <td><?php echo $row['CompName']; ?></td>
                <td><?php echo $row['Category']; ?></td>
           
                <td><?php echo $row['Experience']; ?></td>
                <td><?php echo $row['JobLocation']; ?></td>
               <td><a href="../uploads/<?php echo $row['File']; ?>" download>Download Resume</a></td>
              <td><?php echo date("d/m/Y", strtotime(str_replace('-', '/',$row['ApplyDate']))); ?></td>
           
           
              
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
