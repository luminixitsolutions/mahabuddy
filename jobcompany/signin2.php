
<?php include 'headerlog.php' ?>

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
                                <a href="signup.php">Sign up</a>
                            </div>
                        </div>
                    </header>
                </div>
                <!-- header ends -->
            </div>
            <div class="col-11 col-sm-11 col-md-6 col-lg-5 col-xl-3 mx-auto align-self-center py-4">
                <h1 class="mb-4"><span class="text-secondary fw-light">Sign in to</span><br/><span class="text-dark">your account</span></h1>
<form>
                <div class="form-group form-floating mb-3 is-valid">
                    <input type="number" name="Username" id="Username" class="form-control" placeholder="Mobile No">
                    <label class="form-control-label" for="email">Mobile No</label>
                </div>
<div class="alert alert-danger" role="alert" id="danger_message" style="display: none;"></div>
<div class="alert alert-success" role="alert" id="success_message" style="display: none;"></div>
               <!--  <div class="form-group form-floating is-invalid mb-3">
                    <input type="password" class="form-control " id="password" placeholder="Password">
                    <label class="form-control-label" for="password">Password</label>
                    <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"
                        data-bs-placement="left" title="Enter valid Password" id="passworderror">
                        <i class="bi bi-info-circle"></i>
                    </button>
                </div> -->
                <!-- <p class="mb-3 text-end">
                    <a href="forgot-password.html" class="">
                        Forgot your password?
                    </a>
                </p> -->
            </div>
            <input type="hidden" name="PageValue" id="PageValue" placeholder="" class="form-control" value="<?php echo $_GET['value'];?>">     
            <input type="hidden" name="Roll" id="Roll" placeholder="" class="form-control" value="<?php echo $_GET['Roll'];?>">     
            <div class="col-11 col-sm-11 mt-auto mx-auto py-4">
                <div class="row ">
                    <div class="col-12 d-grid">
                        <button type="button" class="btn btn-default btn-lg shadow-sm rounded-15" id="login">GET OTP</button>
                    </div>
                </div>
            </div>
            </form>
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
<script type="text/javascript">

         $(document).ready(function(){
         $(document).on("click", "#login", function(event){
         
                 var action = "Login";
                var Username = $('#Username').val();
                 var Password = $('#Password').val();
                 var PageValue = $('#PageValue').val();
                 var Roll = $('#Roll').val();
                 var catid = $('#catid').val();
                 if(Username.trim() == ''){
                    $('#danger_message').css('display','block').html("Please Enter Phone No");
                    $('#Username').focus();
                      setTimeout(function(){  
                        $('#danger_message').fadeOut("Slow"); 
                    }, 2000); 
                }
                 /*else if(Password.trim() == ''){
                     $('#danger_message').css('display','block').html("Please Enter Password");
                    $('#Password').focus();
                      setTimeout(function(){  
                        $('#danger_message').fadeOut("Slow"); 
                    }, 2000); 
                }*/
               
                else{
                     $.ajax({  
                url :"ajax_files/ajax_login.php",  
                method:"POST",  
                data:{action:action,Username:Username,PageValue:PageValue,Roll:Roll},
                 beforeSend:function(){
     $('#login').attr('disabled','disabled');
     $('#login').text('Please Wait...');
    },
                success:function(data){ 
                    //alert(data);
                   // console.log(data);exit();
                    var res = JSON.parse(data);
                    var status = res.Status;
                    var roll = res.roll;
                    var Username = res.Username;
                    var uid = res.uid;
                     if(status == 0){
                         $('#danger_message').css('display','block').html("Invalid Phone No");
                      setTimeout(function(){  
                        $('#danger_message').fadeOut("Slow"); 
                    }, 2000); 
                     }
                     else{
                        // Android.loginUser(Username,uid);
                        $('#success_message').css('display','block').html("OTP Sent On Your Mobile No...!");
                      setTimeout(function(){  
                       window.location.href = 'login-otp-verify.php?phone='+Username; 
                      
                    
                    }, 2000); 
                     }
                    $('#login').attr('disabled',false);
                    $('#login').text('SENT OTP');
                }
                });
                }

              }); 
         }); 
          </script>
</body>

</html>