<?php 
session_start();
include_once '../config.php';
$userid = $_SESSION['User']['id'];
if($_POST['action'] == 'SaveProduct'){
	$id = $_POST['id'];
	$Name = addslashes(trim($_POST['Name']));
	$Price = addslashes(trim($_POST['Price']));
	$Qty = $_POST['Qty'];
	$Status = $_POST['Status'];
	$CreatedDate = date('Y-m-d');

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
  $Photo = $_POST['OldPhoto'];
}

	if($id == ''){
		$sql = "INSERT INTO tbl_products SET CompId='$userid',Name='$Name',Price='$Price',Status='$Status',Qty='$Qty',CreatedDate='$CreatedDate',CreatedBy='$userid',Photo='$Photo'";
		$conn->query($sql);
		$ProdId = mysqli_insert_id($conn);
		$sql = "INSERT INTO tbl_product_stocks SET CompId='$userid',ProdId='$ProdId',Qty='$Qty',Status='Cr',CreatedDate='$CreatedDate',CreatedBy='$userid',Main=1,Narration='Opening Qty'";
		$conn->query($sql);
		echo 1;
	}
	else{
		$sql = "UPDATE tbl_products SET CompId='$userid',Name='$Name',Price='$Price',Status='$Status',Qty='$Qty',CreatedDate='$CreatedDate',CreatedBy='$userid',Photo='$Photo' WHERE id='$id'";
		$conn->query($sql);
		$ProdId = $id;
		$sql = "DELETE FROM tbl_product_stocks WHERE CompId='$userid' AND ProdId='$ProdId' AND Main=1";
		$conn->query($sql);
		$sql = "INSERT INTO tbl_product_stocks SET CompId='$userid',ProdId='$ProdId',Qty='$Qty',Status='Cr',CreatedDate='$CreatedDate',CreatedBy='$userid',Main=1,Narration='Opening Qty'";
		$conn->query($sql);
		echo 1;
	}
}

if($_POST['action'] == 'SaveProductStock'){
	$id = $_POST['id'];
	$ProdId = addslashes(trim($_POST['ProdId']));
	$Qty = $_POST['Qty'];
	$Status = $_POST['Status'];
	$Narration = addslashes(trim($_POST['Narration']));
	$CreatedDate = $_POST['CreatedDate'];
	$sql = "INSERT INTO tbl_product_stocks SET CompId='$userid',ProdId='$ProdId',Qty='$Qty',Status='$Status',CreatedDate='$CreatedDate',CreatedBy='$userid',Narration='$Narration'";
	$conn->query($sql);
	echo 1;
}

?>