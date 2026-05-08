<?php 
session_start();
include_once '../config.php';
$user_id = $_SESSION['Admin']['id'];
if($_POST['action'] == 'getState'){?>
    <option value="" selected="selected" disabled="">Select State</option>
<?php 
    $CountryId = $_POST['id'];
        $q = "select * from tbl_state WHERE CountryId = '$CountryId' AND Status='1'";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
<?php } } 

if($_POST['action'] == 'getCity'){?>
    <option value="" selected="selected" disabled="">Select City</option>
<?php 
    $StateId = $_POST['id'];
        $q = "select * from tbl_city WHERE StateId = '$StateId' AND Status='1'";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
<?php } } 

if($_POST['action'] == 'getArea'){?>
    <option value="" selected="selected" disabled="">Select Area</option>
<?php 
    $CityId = $_POST['id'];
        $q = "select * from tbl_area WHERE CityId = '$CityId' AND Status='1'";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
<?php } } 


if($_POST['action'] == 'getCourse'){?>
    <option value="" selected="selected" disabled="">Select Course</option>
<?php 
    $DeptId = $_POST['id'];
        $q = "select * from tbl_courses WHERE DeptId = '$DeptId' AND Status='1'";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
    <option value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
<?php } }

if($_POST['action'] == 'getBatch'){?>
    <option value="" selected="selected" disabled="">Select Batch</option>
<?php 
    $CourseId = $_POST['id'];
        $q = "select * from tbl_batches WHERE CourseId = '$CourseId' AND Status='1'";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
    <option value="<?php echo $rw['id']; ?>"><?php echo $rw['BatchName']; ?></option>
<?php } }

if($_POST['action'] == 'getStudent'){?>
    <option value="" selected="selected" disabled="">Select Student</option>
<?php 
    $BatchId = $_POST['id'];
        $q = "select * from tbl_users WHERE BatchId = '$BatchId' AND Status='1' AND Roll=2";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
    <option value="<?php echo $rw['id']; ?>"><?php echo $rw['Fname']." ".$rw['Lname']; ?></option>
<?php } }


if($_POST['action'] == 'getCourseDetails'){
 $id = $_POST['id'];
    $query = "SELECT Type,Duration,CourseFees FROM tbl_courses WHERE id = '$id'";
    $row = getRecord($query);
    echo json_encode($row);
}

if($_POST['action'] == 'getBatchDetails'){
 $id = $_POST['id'];
    $query = "SELECT StartDate,BatchTime,Strength FROM tbl_batches WHERE id = '$id'";
    $row = getRecord($query);

    $sql = "SELECT * FROM tbl_users WHERE BatchId='$id' AND Roll=2";
    $rncnt = getRow($sql);

    $Seats = $row['Strength'] - $rncnt;

    echo json_encode(array('StartDate'=> $row['StartDate'],'BatchTime'=> $row['BatchTime'],'Seats'=> $Seats));
}

if($_POST['action'] == 'getStudentDetails'){
 $StudId = $_POST['id'];
 $DeptId = $_POST['DeptId'];
 $CourseId = $_POST['CourseId'];
 $BatchId = $_POST['BatchId'];
    $query = "SELECT CourseFees FROM tbl_users WHERE id = '$StudId'";
    $row = getRecord($query);

    $sql = "SELECT SUM(Amount) As Amount FROM tbl_general_ledger WHERE CustId='$StudId' AND Type='PR' AND DeptId='$DeptId' AND CourseId='$CourseId' AND BatchId='$BatchId' AND CrDr='dr'";
    $row2 = getRecord($sql);

    $BalAmt = $row['CourseFees'] - $row2['Amount'];

    echo json_encode(array('CourseFees'=> $row['CourseFees'],'BalAmt'=> $BalAmt));
}

if($_POST['action'] == 'getTestSeries'){?>
    <option value="" selected="selected" disabled="">Select Test Series</option>
<?php 
    $CourseId = $_POST['id'];
        $q = "select * from tbl_test_series WHERE CourseId = '$CourseId' AND Status='1'";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
    <option value="<?php echo $rw['id']; ?>"><?php echo $rw['TestName']; ?></option>
<?php } }

if($_POST['action'] == 'getSkills'){?>
<!--     <option value="" selected="selected" disabled="">Select Skills</option> -->
<?php 
    $CatId = $_POST['id'];
        $q = "select * from tbl_skills WHERE CatId = '$CatId' AND Status='1'";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
<option value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
<?php } } 

if($_POST['action'] == 'getSkills2'){?>
  <option value="" selected="selected" disabled="">Select Skill</option> 
<?php 
    $CatId = $_POST['id'];
        $q = "select * from tbl_skills WHERE CatId = '$CatId' AND Status='1'";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
<option value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
<?php } } 
?>