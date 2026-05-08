<?php session_start();require_once 'config.php';require_once 'auth.php';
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
$sql = "SELECT tu.*,tc.Name AS CityName,ts.Name As StateName FROM tbl_users tu 
        LEFT JOIN tbl_city tc ON tu.CityId=tc.id 
        LEFT JOIN tbl_state ts ON tu.StateId=ts.id WHERE tu.id='$userid'";
$row = getRecord($sql);
$MySkillId = $row['SkillId'];
$MyLattitude = $row['latitude'];
$MyLongitude = $row['longitude'];
$MyPartTimeStatus = $row['PartTimeStatus'];
$MyName = $row['Fname']." ".$row['Lname'];
$maha_sidebar_page = basename($_SERVER['PHP_SELF'] ?? '');
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="generator" content="">
    <title><?php echo htmlspecialchars($Proj_Title); ?> — Jobs</title>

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
    <link href="assets/css/maha-job.css" rel="stylesheet">
    <link href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet">
      <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyADZAncocVsQMiK8ebIDhli29nk5GWWydk&callback=initMap"></script>
</head>
<style type="text/css">
</style>
<body class="body-scroll theme-maha" data-page="index">

    <!-- loader section -->
    <div class="container-fluid loader-wrap">
        <div class="row h-100">
            <div class="col-10 col-md-6 col-lg-5 col-xl-3 mx-auto text-center align-self-center">
                <div class="">
                    <img src="logo.jpg" width="150px;">
                </div>
                <p class="mt-2"><span class="text-secondary">Find your next Hotel Job</span><br><strong>Please
                        wait...</strong></p>
            </div>
        </div>
    </div>
    <!-- loader section ends -->

    <!-- Sidebar main menu -->
    <div class="sidebar-wrap  sidebar-overlay">
        <!-- Add pushcontent or fullmenu instead overlay -->
        <div class="closemenu text-muted">Close Menu</div>
        <div class="sidebar ">
            <!-- user information -->
            <div class="row my-3">
                <div class="col-12 profile-sidebar">
                   

                    <div class="row ">
                        <div class="col-auto">
                            <figure class="avatar avatar-60 rounded-20 p-1 bg-white shadow-sm">
                                <?php if($row['Photo'] == ''){?>
                                    <img src="user_icon.jpeg" alt="" class="rounded-18">
                                <?php } else {?>
                                    <img src="../uploads/<?php echo $row['Photo'];?>" alt="" class="rounded-18">
                                <?php } ?>
                                
                            </figure>
                        </div>
                        <div class="col px-0 align-self-center">
                            <h5 class="mb-2"><?php echo $row['Fname']." ".$row['Lname'];?></h5>
                            <p class="text-muted size-12"><?php echo $row['CityName'].", ".$row['StateName'];?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar navigation (same destinations as app) -->
            <div class="row">
                <div class="col-12">
                    <ul class="nav nav-pills">
                        <li class="nav-item">
                            <a class="nav-link<?php echo $maha_sidebar_page === 'home.php' ? ' active' : ''; ?>" <?php echo $maha_sidebar_page === 'home.php' ? 'aria-current="page" ' : ''; ?>href="home.php">
                                <div class="avatar avatar-40 icon"><i class="bi bi-house-door"></i></div>
                                <div class="col">Home</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link<?php echo ($maha_sidebar_page === 'all-jobs.php' || $maha_sidebar_page === 'jobs.php') ? ' active' : ''; ?>" href="all-jobs.php" tabindex="-1">
                                <div class="avatar avatar-40 icon"><i class="bi bi-briefcase-fill"></i></div>
                                <div class="col">All Jobs</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a>
                        </li>
                       
                        <li class="nav-item">
                            <a class="nav-link<?php echo $maha_sidebar_page === 'saved-jobs.php' ? ' active' : ''; ?>" href="saved-jobs.php" tabindex="-1">
                                <div class="avatar avatar-40 icon"><i class="bi bi-heart-fill"></i></div>
                                <div class="col">Saved Jobs</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link<?php echo $maha_sidebar_page === 'companies.php' ? ' active' : ''; ?>" href="companies.php" tabindex="-1">
                                <div class="avatar avatar-40 icon"><i class="bi bi-building"></i></div>
                                <div class="col">Companies</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link<?php echo $maha_sidebar_page === 'search-jobs.php' ? ' active' : ''; ?>" href="search-jobs.php" tabindex="-1">
                                <div class="avatar avatar-40 icon"><i class="bi bi-search"></i></div>
                                <div class="col">Search Jobs</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link<?php echo $maha_sidebar_page === 'part-time-job-request.php' ? ' active' : ''; ?>" href="part-time-job-request.php" tabindex="-1">
                                <div class="avatar avatar-40 icon"><i class="bi bi-clock-history"></i></div>
                                <div class="col">Part Time Jobs</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link<?php echo $maha_sidebar_page === 'profile.php' ? ' active' : ''; ?>" href="profile.php" tabindex="-1">
                                <div class="avatar avatar-40 icon"><i class="bi bi-person-circle"></i></div>
                                <div class="col">Profile</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="javascript:void(0)" onclick="logout()" tabindex="-1">
                                <div class="avatar avatar-40 icon"><i class="bi bi-box-arrow-right"></i></div>
                                <div class="col">Log Out</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- Sidebar main menu ends -->

    <!-- Begin page -->
    <main class="h-100 maha-main">

        <!-- Header -->
        <header class="header position-fixed">
            <div class="row">
                <div class="col-auto">
                    <a href="javascript:void(0)" target="_self" class="btn btn-light btn-44 menu-btn">
                        <i class="bi bi-list"></i>
                    </a>
                </div>
                <div class="col text-center">
                    <div class="">
                        <img src="logo.jpg" alt=""  width="120px;" />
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
        <!-- Header ends -->
         <script>
          function logout(){
       if (typeof Android !== 'undefined' && Android.logout) Android.logout();
       window.location.href="logout.php";
  }
      </script>
