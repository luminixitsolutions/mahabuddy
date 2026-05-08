<?php include 'header.php' ?>
    <!-- Begin page content -->
    <main class="container-fluid h-100 ">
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
                            <div class="col-auto align-self-center">
                                <a href="signin.html">Sign in</a>
                            </div>
                        </div>
                    </header>
                </div>
                <!-- header ends -->
            </div>
            <div class="col-11 col-sm-11 col-md-6 col-lg-5 col-xl-3 mx-auto align-self-center py-4">
                <h1 class="mb-3"><span class="text-secondary fw-light">Verify your</span><br/>Phone Number</h1>
                <p class="text-secondary mb-4">We have send you an OTP with instruction.</p>

                <div class="form-group form-floating mb-3 is-valid">
                    <input type="text" class="form-control" value="" id="OTP" placeholder="Enter OTP">
                    <label class="form-control-label" for="OTP">Enter option</label>
                </div> 
                

            </div>
            <div class="col-11 col-sm-11 mt-auto mx-auto py-4">               
                <div class="row ">
                    <div class="col-auto text-center mx-auto">
                        <span class="progressstimer">
                            <img src="assets/img/progress.png" alt="">
                            <span class="timer" id="timer">3:00</span>
                        </span>
                        <br />
                        <p class="mb-3"><span class="text-muted">Didn't received yet?</span> <a href="#">Resend OTP</a>
                        </p>
                    </div>
                    <div class="col-12 d-grid">
                        <a href="thankyou2.html" class="btn btn-default btn-lg shadow-sm">Verify Account</a>
                    </div>
                </div>
            </div>
        </div>
    </main>


    <!-- Required jquery and libraries -->
    <script src="assets/js/jquery-3.3.1.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/vendor/bootstrap-5/js/bootstrap.bundle.min.js"></script>

    <!-- Customized jquery file  -->
    <script src="assets/js/main.js"></script>
    <script src="assets/js/color-scheme.js"></script>

    <!-- PWA app service registration and works -->
    <script src="assets/js/pwa-services.js"></script>

    <!-- page level custom script -->
    <script src="assets/js/app.js"></script>
</body>

</html>