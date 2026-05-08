<?php 
session_start();
include_once '../config.php';
$userid = $_SESSION['User']['id'];
if($_POST['action'] == 'SaveProduct'){
	$id = $_POST['id'];
	$CompId = $_POST['CompId'];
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
		$sql = "INSERT INTO tbl_products SET CompId='$CompId',Name='$Name',Price='$Price',Status='$Status',Qty='$Qty',CreatedDate='$CreatedDate',CreatedBy='$userid',Photo='$Photo'";
		$conn->query($sql);
		$ProdId = mysqli_insert_id($conn);
		$sql = "INSERT INTO tbl_product_stocks SET CompId='$CompId',ProdId='$ProdId',Qty='$Qty',Status='Cr',CreatedDate='$CreatedDate',CreatedBy='$userid',Main=1,Narration='Opening Qty'";
		$conn->query($sql);
		echo 1;
	}
	else{
		$sql = "UPDATE tbl_products SET CompId='$CompId',Name='$Name',Price='$Price',Status='$Status',Qty='$Qty',CreatedDate='$CreatedDate',CreatedBy='$userid',Photo='$Photo' WHERE id='$id'";
		$conn->query($sql);
		$ProdId = $id;
		$sql = "DELETE FROM tbl_product_stocks WHERE CompId='$CompId' AND ProdId='$ProdId' AND Main=1";
		$conn->query($sql);
		$sql = "INSERT INTO tbl_product_stocks SET CompId='$CompId',ProdId='$ProdId',Qty='$Qty',Status='Cr',CreatedDate='$CreatedDate',CreatedBy='$userid',Main=1,Narration='Opening Qty'";
		$conn->query($sql);
		echo 1;
	}
}

if($_POST['action'] == 'SaveProductStock'){
	$id = $_POST['id'];
	$ProdId = addslashes(trim($_POST['ProdId']));
	$CompId = $_POST['CompId'];
	$Qty = $_POST['Qty'];
	$Status = $_POST['Status'];
	$Narration = addslashes(trim($_POST['Narration']));
	$CreatedDate = $_POST['CreatedDate'];
	$sql = "INSERT INTO tbl_product_stocks SET CompId='$CompId',ProdId='$ProdId',Qty='$Qty',Status='$Status',CreatedDate='$CreatedDate',CreatedBy='$userid',Narration='$Narration'";
	$conn->query($sql);
	echo 1;
}

if($_POST['action'] == 'availStock'){
	$pid = $_POST['pid'];
	$sql = "SELECT SUM(debitqty) AS SumDebit,SUM(creditqty) AS SumCredit, SUM(creditqty)-sum(debitqty) AS BalAmt FROM (SELECT (case when Status='Dr' then sum(Qty) else '0' end) as debitqty,(case when Status='Cr' then sum(Qty) else '0' end) as creditqty FROM `tbl_product_stocks` WHERE ProdId='$pid' GROUP by Status) as a";
	$row = getRecord($sql);
	echo $row['BalAmt'];
}
?>