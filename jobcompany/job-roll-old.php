<?php include 'header.php' ?>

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
                           <!--  <div class="col-auto align-self-center">
                                <a href="signin.html"></a>
                            </div> -->
                        </div>
                    </header>
                </div>
                <!-- header ends -->
            </div>
            <div class="col-11 col-sm-11 col-md-6 col-lg-5 col-xl-3 mx-auto align-self-center py-4">        
                <h1 class="mb-4"><span class="text-secondary fw-light">305</span><br/> Jobs Available</h1>            
                   <div class="alert alert-danger" role="alert" id="danger_message" style="display: none;"></div>
                           <div class="alert alert-success" role="alert" id="success_message" style="display: none;"></div>
                   <div class="form-floating is-valid mb-3">
                        <input type="text" class="form-control filter-btn2" value="" placeholder="Username"
                            id="JobRoll" name="JobRoll" readonly>
                        <label for="username">What Job Role are you looking for?</label>
                    </div>
                   <span>What type of job required?</span><br><br>
                    <input type="hidden" value="" id="CatId" name="CatId" value="">
                    <input type="hidden" value="" id="JobType" name="JobType" value="">
                    <?php $sql = "SELECT * FROM tbl_common_master WHERE Roll=1 AND Status=1";
                    $row = getList($sql);
                    foreach($row as $result){?>
                    <a href="javascript:void(0)" id="changeColor<?php echo $result['id'];?>" class="btn btn-small shadow-sm " style="font-size: 12px;padding:5px 20px 5px 20px;border-color: #f6f6f6 !important;background-color: #f6f6f6 !important;color: black;" onclick="getJobTypeId('<?php echo $result['id'];?>')"><?php echo $result['Name'];?></a>
                <?php } ?>
                   
                   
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



 <div class="filter">
        <div class="card shadow h-100">
            <div class="card-header">
                <div class="row">
                    <div class="col align-self-center">
                        
                       <div class="form-floating">
                            <input type="text" class="form-control" id="search_text" oninput="searchJobRoll()">
                            <label for="input-select">Select Job Roll</label>
                        </div>

                        <div class="form-group floating-form-group active mb-4 jobrolllist">
                   

                   
                </div>
                    </div>
                    <div class="col-auto px-0">
                        <button style="border-radius: 50%;" class="btn btn-default btn-44 filter-btn2">
                                <i class="bi bi-x-circle size-22"></i>
                            </button>
                    </div>
                </div>
            </div>
            
           
        </div>
    </div>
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
       
function getJobTypeId(id){
    $('#JobType').val(id);
    //$('#changeColor'+id).css({"background-color":"#f06721 !important", "color":"white"});
}

function jobRollList(){
     var action = 'viewJobRolls';
      $.ajax({
  type: "POST",
  url: "ajax_files/ajax_dropdowns.php",
   data:{action:action},  
  success: function(data){
      $('.jobrolllist').html(data);
  }
  });
}

function load_data(query)
 {
 var action = 'viewJobRolls';
  $.ajax({
   url:"ajax_files/ajax_dropdowns.php",
   method:"POST",
   data:{action:action,query:query},
   success:function(data)
   {
   $('.jobrolllist').html(data);
    
   }
  });
 }

 function chooseJobRoll(id,name){
    $('#JobRoll').val(name);
    $('#CatId').val(id);
    $('body').removeClass('filter-open');
 }

         $(document).ready(function(){
jobRollList();


 $('#search_text').keyup(function(){
  var search = $(this).val();
  if(search != '')
  {
   load_data(search);
  }
  else
  {
   load_data();
  }
 });

              var body = $('body');
    var bodyParent = $('html');

    $('.filter-btn2').on('click', function () {
        if (body.hasClass('filter-open') === true) {
            body.removeClass('filter-open');
        } else {
            body.addClass('filter-open');
        }

        return false;
    });
    $('.filter-close').on('click', function () {
        if (body.hasClass('filter-open') === true) {
            body.removeClass('filter-open');
        }
    });

         $(document).on("click", "#login", function(event){
         
                 var action = "Register";
                var Fname = $('#Fname').val();
                 var Lname = $('#Lname').val();
                 var Phone = $('#Phone').val();
                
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
                url :"ajax_files/ajax_users.php",  
                method:"POST",  
                data:{action:action,Fname:Fname,Lname:Lname,Phone:Phone},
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