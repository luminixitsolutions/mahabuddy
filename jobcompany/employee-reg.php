<?php include 'headerlog.php' ?>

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
                            <div class="col-auto align-self-center">
                                <a href="signin.php">Sign in</a>
                            </div>
                        </div>
                    </header>
                </div>
                <!-- header ends -->
            </div>
            <div class="col-11 col-sm-11 col-md-6 col-lg-5 col-xl-3 mx-auto align-self-center py-4">        
                <h1 class="mb-4"><span class="text-secondary fw-light">Create</span><br/>your profile using</h1>            
                   <div class="alert alert-danger" role="alert" id="danger_message" style="display: none;"></div>
                           <div class="alert alert-success" role="alert" id="success_message" style="display: none;"></div>

                      <div class="form-floating mb-3" id="showfr">
                                     <select class="form-select form-control" id="CompId" name="CompId" required>
                                              
<option selected="" disabled="">Select Company</option>
 <?php 
      $q = "select id,CompName from tbl_users WHERE Status=1 AND Roll IN (3,4)";
      $r = getList($q);
      foreach($r as $rw)
      {
    ?>
      <option <?php if($row7['CompId']==$rw['id']) { ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['CompName']; ?></option>
    <?php } ?>
                                            </select>
                                    
                                    <label for="select">Company Name <span class="text-danger">*</span></label>
                                </div>

                   <div class="form-floating is-valid mb-3">
                        <input type="text" class="form-control" value="" placeholder="Username"
                            id="Fname" name="Fname">
                        <label for="username">First Name</label>
                    </div>
                    <div class="form-floating is-valid mb-3">
                        <input type="text" class="form-control" value="" placeholder="Username"
                            id="Lname" name="Lname">
                        <label for="username">Last Name</label>
                    </div>
                    <div class="form-floating is-valid mb-3">
                        <input type="number" class="form-control" value=""
                            placeholder="Email or Phone" id="Phone" name="Phone">
                        <label for="emailphone">Mobile Number</label>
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
         
                 var action = "NewRegister";
                var Fname = $('#Fname').val();
                 var Lname = $('#Lname').val();
                 var Phone = $('#Phone').val();
                 var CompId = $('#CompId').val();
                
                if(CompId.trim() == ''){
                    $('#danger_message').css('display','block').html("Select Company Name");
                    $('#CompId').focus();
                      setTimeout(function(){  
                        $('#danger_message').fadeOut("Slow"); 
                    }, 2000); 
                }

                 if(Fname.trim() == ''){
                    $('#danger_message').css('display','block').html("Please Enter First Name");
                    $('#Fname').focus();
                      setTimeout(function(){  
                        $('#danger_message').fadeOut("Slow"); 
                    }, 2000); 
                }
                 else if(Lname.trim() == ''){
                     $('#danger_message').css('display','block').html("Please Enter Last Name");
                    $('#Lname').focus();
                      setTimeout(function(){  
                        $('#danger_message').fadeOut("Slow"); 
                    }, 2000); 
                }
                else if(Phone.trim() == ''){
                     $('#danger_message').css('display','block').html("Please Enter Mobile No");
                    $('#Phone').focus();
                      setTimeout(function(){  
                        $('#danger_message').fadeOut("Slow"); 
                    }, 2000); 
                }
                else if(! /^([0-9]{10})+$/.test(Phone)) {
                 $('#danger_message').css('display','block').html("Mobile Number must be 10 Digit!");
                    $('#Phone').focus();
                      setTimeout(function(){  
                        $('#danger_message').fadeOut("Slow"); 
                    }, 2000); 
                
                }
               
                else{
                     $.ajax({  
                url :"ajax_files/ajax_employee.php",  
                method:"POST",  
                data:{action:action,Fname:Fname,Lname:Lname,Phone:Phone,CompId:CompId},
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
                         $('#danger_message').css('display','block').html("Phone No Already Registered with us");
                      setTimeout(function(){  
                        $('#danger_message').fadeOut("Slow"); 
                    }, 2000); 
                     }
                     else{
                        // Android.loginUser(Username,uid);
                        $('#success_message').css('display','block').html("OTP Sent On Your Mobile No...!");
                      setTimeout(function(){  
                       window.location.href = 'login-otp-verify.php?phone='+Username+'&value=reg'; 
                      
                    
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