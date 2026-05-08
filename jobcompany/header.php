<?php session_start();require_once 'config.php';
$userid = $_SESSION['User']['id'];
$uid = $_REQUEST['uid']; 
if($_REQUEST['uid'] == ''){
$sql11 = "SELECT * FROM tbl_users WHERE id='$userid'";
$row = getRecord($sql11);
$_SESSION['User'] = $row;
}   
else{
$sql11 = "SELECT * FROM tbl_users WHERE id='$uid'";
$row = getRecord($sql11);
$_SESSION['User'] = $row;
}
$userid = $_SESSION['User']['id'];
$UserId = $_SESSION['User']['id'];
$sql = "SELECT tu.*,tc.Name AS CityName,ts.Name As StateName FROM tbl_users tu 
        LEFT JOIN tbl_city tc ON tu.CityId=tc.id 
        LEFT JOIN tbl_state ts ON tu.StateId=ts.id WHERE tu.id='$userid'";
$row = getRecord($sql);
$MySkillId = $row['SkillId'];
$MyLattitude = $row['latitude'];
$MyLongitude = $row['longitude'];
$MyName = $row['CompName'];
$MyRoll = $row['Roll'];
if($MyRoll == 5){
    $CompUserId = $row['CompId'];
}
else if($MyRoll == 7){
    $CompUserId = $row['CompId'];
}
else{
    $CompUserId = $_SESSION['User']['id'];
}
?>
<!doctype html>
<html lang="en" class="h-100">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="generator" content="">
    <title><?php echo htmlspecialchars($Proj_Title); ?> — Company</title>

    <!-- manifest meta -->
    <meta name="apple-mobile-web-app-capable" content="yes">
    <link rel="manifest" href="manifest.json" />

    <!-- Favicons -->
    <link rel="apple-touch-icon" href="assets/img/favicon180.png" sizes="180x180">
    <link rel="icon" href="assets/img/favicon32.png" sizes="32x32" type="image/png">
    <link rel="icon" href="assets/img/favicon16.png" sizes="16x16" type="image/png">

    <!-- Google fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&amp;display=swap" rel="stylesheet">

    <!-- bootstrap icons -->
    <link rel="stylesheet" href="font/bootstrap-icons.css">

    <!-- swiper carousel css -->
    <link rel="stylesheet" href="assets/vendor/swiperjs-6.6.2/swiper-bundle.min.css">

    <!-- style css for this template -->
    <link href="assets/css/style.css" rel="stylesheet" id="style">
    <link href="assets/css/maha-pages.css" rel="stylesheet">
    <link href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet">
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyADZAncocVsQMiK8ebIDhli29nk5GWWydk&callback=initMap"></script>
</head>
<style>
.top-20 {
    padding-top: 0;
}

</style>
<body class="body-scroll d-flex flex-column h-100 theme-maha" data-page="wallet">

  <!-- loader section -->
    <div class="container-fluid loader-wrap">
        <div class="row h-100">
            <div class="col-10 col-md-6 col-lg-5 col-xl-3 mx-auto text-center align-self-center">
                <div class="">
                    <img src="logo.jpg" width="150px;">
                </div>
                <p class="mt-2"><span class="text-secondary"><strong>Please
                        wait...</strong></p>
            </div>
        </div>
    </div>
    <!-- loader section ends -->

 

       <!-- Header -->
        <header class="header position-fixed">
            <div class="row">
                <div class="col-auto">
                    <button type="button" class="btn btn-light btn-44 back-btn">
                        <i class="bi bi-arrow-left"></i>
                    </button>
                </div>
                <div class="col text-center">
                    <div class="">
                        <img src="logo.jpg" width="120px" alt="" />
                        
                    </div>
                </div>
                <div class="col-auto">
                    <a href="profile.php" target="_self" class="btn btn-light btn-44">
                        <i class="bi bi-person-circle"></i>
                        <span class="count-indicator"></span>
                    </a>
                </div>
            </div>
        </header>

    <main class="h-100 maha-main">
