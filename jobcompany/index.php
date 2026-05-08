<?php 
echo "<script>window.location.href='signin2.php?Roll=3';</script>";exit();?>
<!doctype html>
<html lang="en" class="h-100">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="generator" content="">
    <title>Maha Buddy</title>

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
    <link href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet">
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyADZAncocVsQMiK8ebIDhli29nk5GWWydk&callback=initMap"></script>
</head>

<body class="body-scroll d-flex flex-column h-100 " data-page="landing">

 

    <!-- Begin page content -->
    <main class="container-fluid h-100">
        <div class="row h-100">
            <div class="col-11 col-sm-11 mx-auto">
                <!-- header -->
                <div class="row">
                    <header class="header">
                        <div class="row">
                            <div class="col">
                                <div class="">
                                    <img src="logo.png" alt="" />
                                    
                                </div>
                            </div>
                           <!-- <div class="col-auto align-self-center">
                                <a href="signin.php">Skip</a>
                            </div>-->
                        </div>
                    </header>
                </div>
                <!-- header ends -->
            </div>
            <div class="col-12 px-0 mx-auto">
                <!-- Swiper -->
                <div class="swiper-container introswiper">
                    <div class="swiper-wrapper">
                       
                        
                        <div class="swiper-slide swiper-slide-three">
                            <div class="row ">
                                <div class="col-12 px-0 align-self-center">
                                    <div class="row mx-0">
                                        
                                        <div class="col-10 col-md-8 col-lg-4  col-ld-6 mx-auto">
                                            <h1 class=""><span
                                                    class="text-secondary fw-light">Access Your Account</h1>
                                         
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mb-4">
                <div class="col-12">
                    <a href="signin2.php?Roll=3"><div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-auto">
                                    
                                        <figure class="avatar avatar-60 shadow-sm rounded-20">
                                            <img src="user1.jpg" alt="">
                                        </figure>
                                    
                                </div>
                                <div class="col align-self-center ps-0">
                                    <p class="size-10 text-secondary mb-0">Account type</p>
                                    <p>Company Login</p>
                                </div>
                            </div>
                        </div>
                    </div></a>
                </div>

                 <div class="col-12">
                    <a href="signin2.php?Roll=4"><div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-auto">
                                    
                                        <figure class="avatar avatar-60 shadow-sm rounded-20">
                                            <img src="user1.jpg" alt="">
                                        </figure>
                                    
                                </div>
                                <div class="col align-self-center ps-0">
                                    <p class="size-10 text-secondary mb-0">Account type</p>
                                    <p>Franchise Login</p>
                                </div>
                            </div>
                        </div>
                    </div></a>
                </div>

                <div class="col-12">
                    <a href="signin2.php?Roll=5,7"><div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-auto">
                                    <figure class="avatar avatar-60 shadow-sm rounded-20">
                                            <img src="user88.jpg" alt="">
                                        </figure>
                                </div>
                                <div class="col align-self-center ps-0">
                                    <p class="size-10 text-secondary mb-0">Account type</p>
                                    <p>HR/Manager Login</p>
                                </div>
                            </div>
                        </div>
                    </div></a>
                </div>

                <div class="col-12">
                    <a href="../employee/signin2.php?Roll=6"><div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-auto">
                                    <figure class="avatar avatar-60 shadow-sm rounded-20">
                                            <img src="user88.jpg" alt="">
                                        </figure>
                                </div>
                                <div class="col align-self-center ps-0">
                                    <p class="size-10 text-secondary mb-0">Account type</p>
                                    <p>Employee Login</p>
                                </div>
                            </div>
                        </div>
                    </div></a>
                </div>
            </div>

            <!--<div class="col-11 col-sm-11 mt-auto mx-auto py-4">
                <div class="row ">
                    <div class="col-12 text-end d-grid">
                        <a href="signin2.php?Roll=3" class="btn btn-light btn-lg shadow-sm">Company Login</a>
                    </div>
                    <div class="col-12 d-grid">
                        <a href="signin2.php?Roll=6" class="btn btn-default btn-lg shadow-sm">Employee Login</a>
                    </div>
                </div>
            </div>-->
        </div>

    </main>
    <!-- Page content ends -->

    <!-- PWA app install toast message -->
    <!-- <div class="position-fixed top-0 start-50 translate-middle-x z-index-9">
        <div class="toast mt-3" role="alert" aria-live="assertive" aria-atomic="true" id="toastinstall"
            data-bs-animation="true">
            <div class="toast-header">
                <img src="assets/img/favicon32.png" class="rounded me-2" alt="...">
                <strong class="me-auto">Install PWA App</strong>
                <small>now</small>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">
                <div class="row">
                    <div class="col">
                        Click "Install" to install PWA app & experience indepedent.
                    </div>
                    <div class="col-auto align-self-center ps-0">
                        <button class="btn-default btn btn-sm" id="addtohome">Install</button>
                    </div>
                </div>
            </div>
        </div>
    </div> -->




    <!-- Required jquery and libraries -->
    <script src="assets/js/jquery-3.3.1.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/vendor/bootstrap-5/js/bootstrap.bundle.min.js"></script>

    <!-- swiper js script -->
    <script src="assets/vendor/swiperjs-6.6.2/swiper-bundle.min.js"></script>

    <!-- page level custom script -->
    <script src="assets/js/app.js"></script>

    <!-- Customized jquery file  -->
    <script src="assets/js/main.js"></script>
    <script src="assets/js/color-scheme.js"></script>

    <!-- PWA app service registration and works -->
    <script src="assets/js/pwa-services.js"></script>

</body>

</html>