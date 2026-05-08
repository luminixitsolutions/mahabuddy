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
                           <!--  <div class="col-auto align-self-center">
                                <a href="signup.php">Sing up</a>
                            </div> -->
                        </div>
                    </header>
                </div>
                <!-- header ends -->
            </div>
            <div class="col-11 col-sm-11 col-md-6 col-lg-5 col-xl-3 mx-auto align-self-center py-4">
                <h1 class="mb-3"><span class="text-secondary fw-light">Verify your</span><br/>OTP</h1>
                <p class="text-secondary mb-4">We have send you an mobile with OTP with instruction.</p>
 <form id="validation-form" method="post">
                <div class="form-group form-floating mb-3 is-valid">
                    <input type="number" class="form-control" value="<?php echo $_SESSION['otp'];?>" name="YourOtp" id="YourOtp" placeholder="Enter OTP">
                    <label class="form-control-label" for="OTP">Enter OTP</label>
                </div> 
                     <div class="alert alert-danger" role="alert" id="danger_message" style="display: none;"></div>
                           <div class="alert alert-success" role="alert" id="success_message" style="display: none;"></div>

 <input type="hidden" name="PageValue" id="PageValue" placeholder="" class="form-control" value="<?php echo $_GET['value'];?>">   
                   <input type="hidden" name="action" class="form-control" value="OtpVerify">
<input class="form-control" type="hidden" autocomplete="off" name="GetOtp" placeholder="Phone No" id="GetOtp" value="<?php echo $_SESSION['otp'];?>">
<input class="form-control" type="hidden" autocomplete="off" name="Phone" placeholder="Phone No" id="Phone" value="<?php echo $_REQUEST['phone'];?>">     
            </div>
            <div class="col-11 col-sm-11 mt-auto mx-auto py-4">               
                <div class="row ">
                    <div class="col-auto text-center mx-auto">
                        <span class="progressstimer" id="timer2">
                            <img src="assets/img/progress.png" alt="">
                            <span class="timer" id="timer">1:00</span>
                        </span>
                        <br />
                        <p class="mb-3"><span class="text-muted">Didn't received yet?</span> <a href="javascript:void(0)" onclick="resendotp()" id="resendotp">Resend OTP</a>
                        </p>
                    </div>
                    <div class="col-12 d-grid">
                        <button type="submit" id="submit" class="btn btn-default btn-lg shadow-sm" id="login">Verify OTP</button>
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

function resendotp(){
    var Phone = $('#Phone').val();
    var action = "resendotp";
    $.ajax({
    url:"ajax_files/ajax_login.php",
    method:"POST",
    data:{action:action,Phone:Phone},
    success:function(data)
    { 
        $('#GetOtp').val(data);
      $('#resendotp').hide();
      $('#timer2').show();
      timer(60);

    }
    });
  }
  let timerOn = true;
function timer(remaining) {
  var m = Math.floor(remaining / 60);
  var s = remaining % 60;
  
  m = m < 10 ? '0' + m : m;
  s = s < 10 ? '0' + s : s;
  document.getElementById('timer').innerHTML = m + ':' + s;
  remaining -= 1;
  
  if(remaining >= 0 && timerOn) {
    setTimeout(function() {
        timer(remaining);
    }, 1000);
    return;
  }

  if(!timerOn) {
    // Do validate stuff here
    return;
  }
  
  // Do timeout stuff here
  //alert('Timeout for otp');
  $('#resendotp').show();
  $('#resendotp').text('Resend OTP');
      $('#timer2').hide();

}

     $(document).ready(function(){
        timer(60);
            $('#validation-form').on('submit', function(e){
            e.preventDefault();    
            var PageValue = $('#PageValue').val();
           $.ajax({  
                url :"ajax_files/ajax_login.php",  
                method:"POST",  
                data:new FormData(this),  
                contentType:false,  
                processData:false,  
                 beforeSend:function(){
     $('#submit').attr('disabled','disabled');
     $('#submit').text('Please Wait...');
    },
                success:function(data){ 
                  //alert(data);
                   // console.log(data);exit();
                  res = JSON.parse(data);
                  Status = res.Status;
                  Roll = res.Roll;
                  var Username = res.Username;
                    var uid = res.uid;
                     if(Status == 1){
                         //success_toast();
                        // alert('OTP Verified!');
                         $('#success_message').css('display','block').html("OTP VERIFIED");
                      setTimeout(function(){  
                        $('#success_message').fadeOut("Slow"); 
                    }, 2000); 
                     setTimeout(function(){  
                    // Android.loginUser(Username,uid);
                   //  Android.startDriverTracking(Username,uid);
                     if(PageValue == 'reg'){
                window.location.href = 'job-roll.php'; 
                 }
                 else{
                    window.location.href = 'home.php'; 
                 }
                    }, 1000);
                     
                     }
                     else{
                        $('#danger_message').css('display','block').html("Invalid OTP");
                      setTimeout(function(){  
                        $('#danger_message').fadeOut("Slow"); 
                    }, 2000); 
                  
                     }
                      $('#submit').attr('disabled',false);
                    $('#submit').text('VERIFIED');
                }  
           })  



    
  });

       });
</script>
</body>

</html>