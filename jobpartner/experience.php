<?php include 'header.php' ?> 
    
    <main class="h-100">

        <!-- Header -->
        <header class="header position-fixed">
            <div class="row">
                <div class="col-auto">
                    <button class="btn btn-light btn-44 back-btn" onclick="window.location.replace('pages.html');">
                        <i class="bi bi-arrow-left"></i>
                    </button>
                </div>
                <div class="col align-self-center text-center">
                   
                </div>
                <div class="col-auto">
                    <a href="#">
                        Skip for now
                    </a>
                </div>
            </div>
        </header>
        <!-- Header ends -->
        
    <!-- Begin page content -->
    <div class="">
        <div class="">
            
            <div class="col-11 col-sm-11 col-md-6 col-lg-5 col-xl-3 mx-auto align-self-center py-4">        
                <h1 class="mb-4"><span class="text-secondary fw-light">All Good</span></h1>
                
                <p class="">Please select what's relevant as it helps us match you with the right job role</p><br>
                
                   <div class="alert alert-danger " role="alert" id="danger_message" style="display: none;"></div>
                           <div class="alert alert-success" role="alert" id="success_message" style="display: none;"></div>
                  
                   
                     <input type="hidden" value="<?php echo $userid;?>" id="UserId" name="UserId" >
                      <input type="hidden" value="" id="FreshExp" name="FreshExp">
                    <div  style="padding:3px;">
                        <div class="form-check form-switch mb-2 ">
                        <input type="radio" name="CatId" class="form-check-input" id="CatId1" onclick="chooseJobRoll(1)">
                        <label class="form-check-label" for="CatId1">Are you a Fresher</label>
                    </div></div>

                    <div  style="padding:3px;">
                        <div class="form-check form-switch mb-2 ">
                        <input type="radio" name="CatId" class="form-check-input" id="CatId2" onclick="chooseJobRoll(2)">
                        <label class="form-check-label" for="CatId2">Are you a Experience</label>
                    </div></div>
             
                   
                   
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
  function chooseJobRoll(id,name){
    $('#FreshExp').val(id);
 }

         $(document).ready(function(){

         $(document).on("click", "#login", function(event){
         
                 var action = "Experience";
                var FreshExp = $('#FreshExp').val();
                 var UserId = $('#UserId').val();
                
                
                 if(FreshExp.trim() == ''){
                    $('#danger_message').css('display','block').html("Please Select Experience");
                    $('#FreshExp').focus();
                      setTimeout(function(){  
                        $('#danger_message').fadeOut("Slow"); 
                    }, 2000); 
                }
               
               
                else{
                     $.ajax({  
                url :"ajax_files/ajax_users.php",  
                method:"POST",  
                data:{action:action,FreshExp:FreshExp,UserId:UserId},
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
                     if(data == 1){
                        window.location.href = 'congrats.php'; 
                    }
                    else{
                        $('#danger_message').css('display','block').html("Record Not Saved...");
                      setTimeout(function(){  
                        $('#danger_message').fadeOut("Slow"); 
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