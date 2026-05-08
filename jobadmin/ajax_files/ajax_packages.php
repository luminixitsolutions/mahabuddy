<?php 
session_start();
include_once '../config.php';
$user_id = $_SESSION['Admin']['id'];
if($_POST['action'] == 'Add'){
$Name = addslashes(trim($_POST["Name"]));
$Status = $_POST["Status"];
$Amount = $_POST["Amount"];
$Gst = $_POST['Gst'];
$Amount2 = $_POST["Amount2"];
$Duration = $_POST["Duration"];
$Period = $_POST["Period"];
$Discount = $_POST['Discount'];
$PkgFor = $_POST['PkgFor'];
$PostJob = $_POST['PostJob'];
$Detail1 = addslashes(trim($_POST["Detail1"]));
$Detail2 = addslashes(trim($_POST["Detail2"]));
$Detail3 = addslashes(trim($_POST["Detail3"]));
$Detail4 = addslashes(trim($_POST["Detail4"]));
$Detail5 = addslashes(trim($_POST["Detail5"]));
$CreatedDate = date('Y-m-d H:i:s');
$GstAmt = $_POST['Amount']*($Gst/100);


$randno = rand(1,100);
$src = $_FILES['Photo']['tmp_name'];
$fnm = substr($_FILES["Photo"]["name"], 0,strrpos($_FILES["Photo"]["name"],'.')); 
$fnm = str_replace(" ","_",$fnm);
$ext = substr($_FILES["Photo"]["name"],strpos($_FILES["Photo"]["name"],"."));
$dest = '../../uploads/'. $randno . "_".$fnm . $ext;
$imagepath =  $randno . "_".$fnm . $ext;
if(move_uploaded_file($src, $dest))
{
$Photo = $imagepath ;
} 
else{
  //$Photo = $_POST['OldPhoto'];
}

$query = "SELECT * FROM tbl_packages WHERE (Amount = '$Amount' OR Name='$Name')";
$result = $conn->query($query);
$row_cnt = mysqli_num_rows($result);
if($row_cnt > 0){
  echo 0;
}
else{
$qx = "INSERT INTO tbl_packages SET Name = '$Name',Amount='$Amount',Amount2='$Amount2',Duration='$Duration',Discount='$Discount',Period = '$Period',Detail1='$Detail1',Detail2='$Detail2',Detail3='$Detail3',Detail4='$Detail4',Detail5='$Detail5',PkgFor='$PkgFor',PostJob='$PostJob',Status='$Status',Photo='$Photo',CreatedDate='$CreatedDate',CreatedBy='$user_id',Gst='$Gst',GstAmt='$GstAmt'";
	$conn->query($qx);
	echo 1;
}
}

if($_POST['action'] == 'fetch_record'){
 $id = $_POST['id'];
    $query = "SELECT * FROM tbl_packages WHERE id = '$id'";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    echo json_encode($row);


}

if($_POST['action'] == 'Edit') {
     $id = $_POST['id'];
$Name = addslashes(trim($_POST["Name"]));
$Status = $_POST["Status"];
$Amount = $_POST["Amount"];
$Amount2 = $_POST["Amount2"];
$Duration = $_POST["Duration"];
$Period = $_POST["Period"];
$Discount = $_POST['Discount'];
$PkgFor = $_POST['PkgFor'];
$PostJob = $_POST['PostJob'];
$Detail1 = addslashes(trim($_POST["Detail1"]));
$Detail2 = addslashes(trim($_POST["Detail2"]));
$Detail3 = addslashes(trim($_POST["Detail3"]));
$Detail4 = addslashes(trim($_POST["Detail4"]));
$Detail5 = addslashes(trim($_POST["Detail5"]));
$CreatedDate = date('Y-m-d H:i:s');
$Gst = $_POST['Gst'];
$GstAmt = $_POST['Amount']*($Gst/100);

$OldPhoto = $_POST['OldPhoto'];
$randno = rand(1,100);
$src = $_FILES['Photo']['tmp_name'];
$fnm = substr($_FILES["Photo"]["name"], 0,strrpos($_FILES["Photo"]["name"],'.')); 
$fnm = str_replace(" ","_",$fnm);
$ext = substr($_FILES["Photo"]["name"],strpos($_FILES["Photo"]["name"],"."));
$dest = '../../uploads/'. $randno . "_".$fnm . $ext;
$imagepath =  $randno . "_".$fnm . $ext;
if(move_uploaded_file($src, $dest))
{
  $src = "../../uploads/$OldPhoto";
  unlink($src); 
$Photo = $imagepath ;
} 
else{
  $Photo = $_POST['OldPhoto'];
}
$query = "SELECT * FROM tbl_packages WHERE (Amount = '$Amount' OR Name='$Name') AND id != '$id'";
$result = $conn->query($query);
$row_cnt = mysqli_num_rows($result);
if($row_cnt > 0){
  echo 0;
}
else{
  $query2 = "UPDATE tbl_packages SET Name = '$Name',Amount='$Amount',Amount2='$Amount2',Duration='$Duration',Discount='$Discount',Period = '$Period',Detail1='$Detail1',Detail2='$Detail2',Detail3='$Detail3',Detail4='$Detail4',Detail5='$Detail5',PkgFor='$PkgFor',PostJob='$PostJob',Status='$Status',Photo='$Photo',ModifiedDate='$CreatedDate',ModifiedBy='$user_id',Gst='$Gst',GstAmt='$GstAmt' WHERE id = '$id'";
 	$conn->query($query2);
  echo 1;
}
}

  if($_POST['action'] == 'delete') {
   
      $id = $_POST['id'];
      $query = "DELETE FROM tbl_packages WHERE id = '$id'";
      $conn->query($query);
      echo "Delete Successfully";

  }


  if($_POST['action']=='view'){?>
<table id="example" class="table table-striped table-bordered" style="width:100%">
        <thead>
            <tr>
              <th>#</th>
              <th>Package Name</th>
              <th>Details</th>
              <!--  <th>One Day Amount</th> -->
               <th>Amount</th>
               <th>GST</th>
               <th>Duration</th>
               <th>Job Post</th>
               <th>Status</th>
               <th>Action</th>
            </tr>
        </thead>
        <tbody>
          <?php 
 $srno = 1;
  $sql = "SELECT * FROM tbl_packages WHERE id!=1 ORDER BY id ASC";
   $rx = $conn->query($sql);
  while($nx = $rx->fetch_assoc()){
    if($nx['Period'] == 1){
      $Period = "Month";
    }
    else{
      $Period = "Year";
    }
  ?>
           <tr>
             <td><?php echo $srno; ?></td>
             <td><?php echo $nx['Name']; ?></td>
             <td><?php echo $nx['Detail1']; ?></td>
           <td>&#8377;<?php echo $nx['Amount']; ?></td>
           <td><?php echo $nx['Gst']; ?>%</td>

            <td><?php echo $nx['Duration']." ".$Period; ?></td>
            <td><?php echo $nx['PostJob']; ?></td>
            <!--  <td>&#8377;<?php echo $nx['Amount2']; ?></td> -->
             <td><?php if($nx['Status']=='1'){echo "<span style='color:green;'>Active</span>";} else { echo "<span style='color:red;'>Inactive</span>";} ?></td>
             <td><a data-id="<?php echo $nx['id']; ?>" href='javascript:void(0);' data-toggle="tooltip" data-placement="top" title="Edit" data-original-title="Edit" class="update"><i class="lnr lnr-pencil mr-2"></i></a>&nbsp;&nbsp;<a data-id="<?php echo $nx['id']; ?>" href='javascript:void(0);' data-toggle="tooltip" data-placement="top" title="Delete" data-original-title="Delete" class="delete" id="bootbox-confirm"><i class="lnr lnr-trash text-danger"></i></a>
             </td>
            </tr>
             <?php $srno++;} ?>
        </tbody>
    </table>
    <script type="text/javascript">
      $(document).ready(function() {
      $('#example').DataTable( {
        "scrollX": true

      });
      });
    </script>
 <?php }
?>