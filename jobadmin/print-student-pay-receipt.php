<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Student-Payment";
$Page = "View-Student-Payment";
?>
<!DOCTYPE html>
<html lang="en" class="default-style layout-fixed layout-navbar-fixed">
<head>
<title><?php echo $Proj_Title; ?> | Student Payment</title>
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
<script>
function myFunction() {
  window.print();
}
</script>
<?php 
    $id = $_GET['id'];
    $query = "SELECT * FROM tbl_general_ledger WHERE id = '$id'";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();

    $number = $row['Amount'];
  include_once 'convert_currancy.php';
  
 ?>
    <style type="text/css">
    .recp_color{
        background-color: #cdcdd5 !important;
        text-align: center;font-size: 20px;
        border: 1px solid gray;
    }
    @page {
    size: auto;
    margin: 0; 

}
@media print {
  body{
    -webkit-print-color-adjust: exact; /*chrome & webkit browsers*/
    color-adjust: exact; /*firefox & IE */
  } 
}
</style>
    <!-- Begin page -->
    <div id="wrapper">
        <!-- Top Bar Start -->
      
       
        <div class="content-page">
            <!-- Start content -->
            <div class="content">
                <div class="container-fluid">
                    <div class="page-title-box">
                        <br>
                        <div class="row align-items-center">
                            <div class="col-sm-6">
                             
                            </div>
                            <div class="col-sm-6">
                                <div class="float-right d-none d-md-block">
                                    <form method="post" action="print.php">
                                    <div class="dropdown">
                                       <input type="hidden" name="id" value="<?php echo $_GET['id']; ?>">
                                        <!--  <button class="btn btn-danger arrow-none waves-effect waves-light" type="submit"><i class="fa fa-file-pdf mr-2"></i> PDF</button> -->
                                   
                                        <button class="btn btn-primary arrow-none waves-effect waves-light" type="button" onclick="myFunction()"><i class="fa fa-print mr-2"></i> Print</button>
                                       
                                    </div>
                                      </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br>
                    <!-- end row -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card m-b-20" style="border: 1px solid gray;">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="invoice-title">
                                               <!--  <h4 class="float-right font-16"><strong>Receipt No # 1</strong></h4> -->
                                                <h3 class="mt-0 float-right"><img src="logo.png" alt="logo" height="50"></h3></div>
                                                 <div class="row">
                                                <div class="col-12"><address><strong>Address : </strong><br>Yash Academy, Buildi, Nagpur</address></div>
                                               
                                            </div>
                                          
                                            <div class="recp_color">VOUCHER</div><br>
                                            <div class="row">
                                                <div class="col-6"><strong>Voucher No : </strong>#<?php echo $row['Code']; ?>
                                                    <br><br><strong>Account Name : </strong><?php echo $row['CustName']; ?>
                                                       
                                                       <br><br>
                                                    <strong>Sum Of Rupees : </strong><?php echo  $result . "Rupees"; ?>
                                                    <br><br>
                                                <strong>Payment Mode : </strong><?php echo $row['PayType']; ?>
                                                <?php if($row['PayType'] == 'Cash'){} else{?>
                                                &nbsp;&nbsp;&nbsp;<strong>Cheque No : </strong><?php echo $row['ChequeNo']; ?>&nbsp;&nbsp;&nbsp;<strong>Cheque Date : </strong><?php echo $row['ChequeDate']; ?> <br><br>
    
    <strong>Bank Name : </strong><?php echo $row11['AccountName']; ?>
    &nbsp;&nbsp;&nbsp;<strong>Branch Name : </strong><?php echo $row11['BranchName']; ?><?php } ?><br><br>
                                                 <strong>Narration : </strong><?php echo $row['Narration']; ?>
                                                   <br><br>   
                                                <strong>Amount : </strong><span style="border: 2px solid gray;font-size: 20px;">&nbsp; <?php echo $row['Amount']; ?>/-&nbsp;</span>
                                                    <br><br>

                                               </div>

                                                <div class="col-6 text-right"><address><strong>Receipt Date : </strong><?php echo $row['CreatedDate']; ?> <br><!-- <strong>Time : </strong><?php echo $currentTime; ?> --></address><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
                                                 <span class="text-right">Authorised Signatory</span></div>
                                                 
                                            </div>
                                           
                                        </div>
                                    </div>
                                
                                  
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-12">
                            <div class="card m-b-20" style="border: 1px solid gray;">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="invoice-title">
                                               <!--  <h4 class="float-right font-16"><strong>Receipt No # 1</strong></h4> -->
                                                <h3 class="mt-0 float-right"><img src="logo.png" alt="logo" height="50"></h3></div>
                                                 <div class="row">
                                                <div class="col-12"><address><strong>Address : </strong><br>Yash Academy, Buildi, Nagpur</address></div>
                                               
                                            </div>
                                          
                                            <div class="recp_color">VOUCHER</div><br>
                                              <div class="row">
                                                <div class="col-6"><strong>Voucher No : </strong>#<?php echo $row['Code']; ?>
                                                    <br><br><strong>Account Name : </strong><?php echo $row['CustName']; ?>
                                                       
                                                       <br><br>
                                                    <strong>Sum Of Rupees : </strong><?php echo  $result . "Rupees"; ?>
                                                    <br><br>
                                                <strong>Payment Mode : </strong><?php echo $row['PayType']; ?>
                                                <?php if($row['PayType'] == 'Cash'){} else{?>
                                                &nbsp;&nbsp;&nbsp;<strong>Cheque No : </strong><?php echo $row['ChequeNo']; ?>&nbsp;&nbsp;&nbsp;<strong>Cheque Date : </strong><?php echo $row['ChequeDate']; ?> <br><br>
    
    <strong>Bank Name : </strong><?php echo $row11['AccountName']; ?>
    &nbsp;&nbsp;&nbsp;<strong>Branch Name : </strong><?php echo $row11['BranchName']; ?><?php } ?><br><br>
                                                 <strong>Narration : </strong><?php echo $row['Narration']; ?>
                                                   <br><br>   
                                                <strong>Amount : </strong><span style="border: 2px solid gray;font-size: 20px;">&nbsp; <?php echo $row['Amount']; ?>/-&nbsp;</span>
                                                    <br><br>

                                               </div>

                                                <div class="col-6 text-right"><address><strong>Receipt Date : </strong><?php echo $row['CreatedDate']; ?> <br><!-- <strong>Time : </strong><?php echo $currentTime; ?> --></address><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
                                                 <span class="text-right">Authorised Signatory</span></div>
                                                 
                                            </div>
                                           
                                        </div>
                                    </div>
                                
                                  
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end row -->
                </div>
                <!-- container-fluid -->
            </div>


<?php include_once 'footer.php'; ?>

</div>

</div>

</div>

<div class="layout-overlay layout-sidenav-toggle"></div>
</div>


<?php include_once 'footer_script.php'; ?>
</body>
</html>