<?php
session_start();
require_once 'config.php';
?>
<!doctype html>
<html lang="en" class="h-100">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Register your hotel or company on Maha Buddy">
    <title>Maha Buddy — Company registration</title>

    <meta name="apple-mobile-web-app-capable" content="yes">
    <link rel="manifest" href="manifest.json" />

    <link rel="apple-touch-icon" href="assets/img/favicon180.png" sizes="180x180">
    <link rel="icon" href="assets/img/favicon32.png" sizes="32x32" type="image/png">
    <link rel="icon" href="assets/img/favicon16.png" sizes="16x16" type="image/png">

    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&amp;display=swap" rel="stylesheet">

    <link rel="stylesheet" href="font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/vendor/swiperjs-6.6.2/swiper-bundle.min.css">
    <link href="assets/css/style.css" rel="stylesheet" id="style">
    <link href="assets/css/maha-pages.css" rel="stylesheet">
    <link href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet">
</head>

<body class="body-scroll d-flex flex-column h-100 theme-maha auth-landing" data-page="landing">

    <div class="container-fluid loader-wrap">
        <div class="row h-100">
            <div class="col-10 col-md-6 col-lg-5 col-xl-3 mx-auto text-center align-self-center">
                <div class="">
                    <img src="logo.jpg" width="150px" alt="">
                </div>
                <p class="mt-2"><span class="text-secondary"><strong>Please
                        wait...</strong></span></p>
            </div>
        </div>
    </div>

    <main class="container-fluid h-100">
        <div class="row h-100">
            <div class="col-11 col-sm-11 mx-auto">
                <div class="row">
                    <header class="header">
                        <div class="row">
                            <div class="col-auto align-self-center">
                                <a href="signup.php" class="btn btn-light btn-44 rounded-circle" title="Back"><i class="bi bi-arrow-left"></i></a>
                            </div>
                            <div class="col text-center">
                                <img src="logo.png" alt="Maha Buddy" />
                            </div>
                            <div class="col-auto align-self-center">
                                <a href="signin2.php?Roll=3">Sign in</a>
                            </div>
                        </div>
                    </header>
                </div>
            </div>
            <div class="col-11 col-sm-11 col-md-6 col-lg-5 col-xl-3 mx-auto align-self-center py-4">
                <h1 class="mb-4"><span class="text-secondary fw-light">Register</span><br/>your company</h1>
                <p class="text-secondary mb-3">Add your business details. We will send an OTP to your mobile to verify your account.</p>
                <div class="alert alert-danger" role="alert" id="danger_message" style="display: none;"></div>
                <div class="alert alert-success" role="alert" id="success_message" style="display: none;"></div>

                <div class="form-floating is-valid mb-3">
                    <input type="text" class="form-control" value="" placeholder="Company name" id="CompName" name="CompName" autocomplete="organization">
                    <label for="CompName">Company / hotel name <span class="text-danger">*</span></label>
                </div>
                <div class="form-floating is-valid mb-3">
                    <input type="text" class="form-control" value="" placeholder="First name" id="Fname" name="Fname" autocomplete="given-name">
                    <label for="Fname">Contact first name <span class="text-danger">*</span></label>
                </div>
                <div class="form-floating is-valid mb-3">
                    <input type="text" class="form-control" value="" placeholder="Last name" id="Lname" name="Lname" autocomplete="family-name">
                    <label for="Lname">Contact last name <span class="text-danger">*</span></label>
                </div>
                <div class="form-floating is-valid mb-3">
                    <input type="email" class="form-control" value="" placeholder="Email" id="EmailId" name="EmailId" autocomplete="email">
                    <label for="EmailId">Work email (optional)</label>
                </div>
                <div class="form-floating is-valid mb-3">
                    <input type="text" class="form-control" value="" inputmode="numeric" pattern="[0-9]*" maxlength="10"
                        placeholder="Mobile" id="Phone" name="Phone" autocomplete="tel">
                    <label for="Phone">Mobile number <span class="text-danger">*</span></label>
                </div>
            </div>
            <div class="col-11 col-sm-11 mt-auto mx-auto py-4">
                <div class="row ">
                    <div class="col-12 d-grid">
                        <button type="button" class="btn btn-default btn-lg shadow-sm" id="login">Next</button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="assets/js/jquery-3.3.1.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/vendor/bootstrap-5/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/color-scheme.js"></script>
    <script src="assets/js/pwa-services.js"></script>
    <script src="assets/js/app.js"></script>
    <script>
        $(document).ready(function () {
            $(document).on("click", "#login", function () {
                var action = "CompanyNewRegister";
                var CompName = $('#CompName').val();
                var Fname = $('#Fname').val();
                var Lname = $('#Lname').val();
                var Phone = $('#Phone').val();
                var EmailId = $('#EmailId').val().trim();
                if (CompName.trim() === '') {
                    $('#danger_message').css('display', 'block').html("Please enter company name");
                    $('#CompName').focus();
                    setTimeout(function () { $('#danger_message').fadeOut("Slow"); }, 2000);
                    return;
                }
                if (Fname.trim() === '') {
                    $('#danger_message').css('display', 'block').html("Please enter first name");
                    $('#Fname').focus();
                    setTimeout(function () { $('#danger_message').fadeOut("Slow"); }, 2000);
                    return;
                }
                if (Lname.trim() === '') {
                    $('#danger_message').css('display', 'block').html("Please enter last name");
                    $('#Lname').focus();
                    setTimeout(function () { $('#danger_message').fadeOut("Slow"); }, 2000);
                    return;
                }
                if (Phone.trim() === '') {
                    $('#danger_message').css('display', 'block').html("Please enter mobile number");
                    $('#Phone').focus();
                    setTimeout(function () { $('#danger_message').fadeOut("Slow"); }, 2000);
                    return;
                }
                if (!/^([0-9]{10})$/.test(Phone)) {
                    $('#danger_message').css('display', 'block').html("Mobile number must be 10 digits");
                    $('#Phone').focus();
                    setTimeout(function () { $('#danger_message').fadeOut("Slow"); }, 2000);
                    return;
                }
                if (EmailId !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(EmailId)) {
                    $('#danger_message').css('display', 'block').html("Please enter a valid email");
                    $('#EmailId').focus();
                    setTimeout(function () { $('#danger_message').fadeOut("Slow"); }, 2000);
                    return;
                }
                $.ajax({
                    url: "ajax_files/ajax_employee.php",
                    method: "POST",
                    data: { action: action, CompName: CompName, Fname: Fname, Lname: Lname, Phone: Phone, EmailId: EmailId },
                    beforeSend: function () {
                        $('#login').attr('disabled', 'disabled');
                        $('#login').text('Please Wait...');
                    },
                    success: function (data) {
                        var res = JSON.parse(data);
                        var status = res.Status;
                        var Username = res.Username;
                        if (status == 0) {
                            $('#danger_message').css('display', 'block').html("This mobile number or email is already registered");
                            setTimeout(function () { $('#danger_message').fadeOut("Slow"); }, 2000);
                        } else {
                            $('#success_message').css('display', 'block').html("OTP sent to your mobile number");
                            setTimeout(function () {
                                window.location.href = 'login-otp-verify.php?phone=' + encodeURIComponent(Username) + '&value=reg';
                            }, 2000);
                        }
                        $('#login').attr('disabled', false);
                        $('#login').text('SENT OTP');
                    }
                });
            });
        });
    </script>
</body>

</html>
