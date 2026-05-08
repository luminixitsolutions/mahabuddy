<?php 
session_start();
include_once '../config.php';
$userid = $_SESSION['User']['id'];
if($_POST['action'] == 'applyJob'){
	$jobid = intval($_POST['jobid']);
	$CreatedDate = date('Y-m-d');
	$CreatedTime = date('h:i a');
	$sql = "SELECT * FROM tbl_applied_jobs WHERE UserId='$userid' AND JobId='$jobid'";
	$rncnt = getRow($sql);
	if($rncnt > 0){
		echo 0;
	}
	else{
		$compId = 0;
		$catId = 0;
		$jq = $conn->query("SELECT CompId, CatId FROM tbl_post_jobs WHERE id='$jobid' AND DeletStatus=0 LIMIT 1");
		if ($jq && ($jr = $jq->fetch_assoc())) {
			$compId = intval($jr['CompId']);
			$catId = intval($jr['CatId']);
		}
		$sql = "INSERT INTO tbl_applied_jobs SET UserId='$userid',JobId='$jobid',CompId='$compId',CatId='$catId',Status=0,CreatedDate='$CreatedDate',CreatedTime='$CreatedTime'";
		$conn->query($sql);
		echo 1;
	}
}

if($_POST['action'] == 'saveJob'){
	$jobid = $_POST['jobid'];
	$savedid = $_POST['savedid'];
	$CreatedDate = date('Y-m-d');
	$CreatedTime = date('h:i a');
	if($savedid == 0){
		$sql = "DELETE FROM tbl_favourite_jobs WHERE UserId='$userid' AND JobId='$jobid'";
		$conn->query($sql);
	}
	else{
	$sql = "SELECT * FROM tbl_favourite_jobs WHERE UserId='$userid' AND JobId='$jobid'";
	$rncnt = getRow($sql);
	if($rncnt > 0){
		echo 0;
	}
	else{
		$sql = "INSERT INTO tbl_favourite_jobs SET UserId='$userid',JobId='$jobid',Status=1,CreatedDate='$CreatedDate',CreatedTime='$CreatedTime'";
		$conn->query($sql);
		echo 1;
	}
}
}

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

if($_POST['action'] == 'followComp'){
    $compid = $_POST['compid'];
    $CreatedDate = date('Y-m-d');
	$CreatedTime = date('h:i a');
    $sql = "SELECT * FROM tbl_follow_comp WHERE UserId='$userid' AND CompId='$compid'";
    $rncnt = getRow($sql);
    if($rncnt > 0){
        $sql = "DELETE FROM tbl_follow_comp WHERE UserId='$userid' AND CompId='$compid'";
        $conn->query($sql);
        echo 0;
    }
    else{
        $sql = "INSERT INTO tbl_follow_comp SET UserId='$userid',CompId='$compid',CreatedDate='$CreatedDate',CreatedTime='$CreatedTime'";
        $conn->query($sql);
        echo 1;
    }
    
}
?>