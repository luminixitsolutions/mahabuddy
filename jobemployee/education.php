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
                <h1 class="mb-4"><span class="text-secondary fw-light">Education</span><br/> Matters</h1>
                
                   <div class="alert alert-danger " role="alert" id="danger_message" style="display: none;"></div>
                           <div class="alert alert-success" role="alert" id="success_message" style="display: none;"></div>
                  
                   <span style="font-weight:600;">What is your Education?</span><br><br>
                    <input type="hidden" value="<?php echo $userid;?>" id="UserId" name="UserId" >
                      <input type="hidden" value="" id="Education" name="Education">
                    <?php $sql = "SELECT * FROM tbl_common_master WHERE Roll=2 AND Status=1";
                    $row = getList($sql);
                    foreach($row as $result){?>
                    <div  style="padding:3px;">
 <div class="form-check form-switch mb-2 ">
                        <input type="radio" name="EducationId" class="form-check-input" id="EducationId<?php echo $result['id'];?>" onclick="chooseJobRoll(<?php echo $result['id'];?>,'<?php echo $result['Name'];?>')">
                        <label class="form-check-label" for="EducationId<?php echo $result['id'];?>"><?php echo $result['Name'];?></label>
                    </div></div>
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



 <!--<div class="filter">
        <div class="card shadow h-100">
            <div class="card-header">
                <div class="row">
                    <div class="col align-self-center">
                        
                       <div class="form-floating">
                            <input type="text" class="form-control" id="search_text" oninput="searchJobRoll()">
                            <label for="input-select">Select Job Roll</label>
                        </div><br>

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
    </div>-->
    
    
    <!-- filter menu -->
    <div class="filter">
        <div class="card shadow h-100">
            <div class="card-header">
                <div class="row">
                    <div class="col align-self-center">
                        <div class="form-floating">
                            <input type="text" class="form-control" id="search_text" oninput="searchJobRoll()"  placeholder="Search Job Roll">
                            <label for="input-select">Search Job Roll</label>
                            
                            
                        
                        </div>
                    </div>
                    <div class="col-auto px-0">
                        <button style="border-radius: 50%;" class="btn btn-default btn-44 filter-btn">
                                <i class="bi bi-x-circle size-22"></i>
                            </button>
                    </div>
                </div>
            </div>
            <div class=" overflow-auto">
                
                <div class="mb-1" style="padding-left:15px;">
                    <h6>Select Job Roll</h6>
                </div>
               
            <div class="form-group floating-form-group active mb-4 jobrolllist">
                
                

                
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
  function chooseJobRoll(id,name){
    $('#Education').val(id);
 }

         $(document).ready(function(){

         $(document).on("click", "#login", function(event){
         
                 var action = "Education";
                var Education = $('#Education').val();
                 var UserId = $('#UserId').val();
                
                
                 if(Education.trim() == ''){
                    $('#danger_message').css('display','block').html("Please Select Education");
                    $('#Education').focus();
                      setTimeout(function(){  
                        $('#danger_message').fadeOut("Slow"); 
                    }, 2000); 
                }
               
               
                else{
                     $.ajax({  
                url :"ajax_files/ajax_users.php",  
                method:"POST",  
                data:{action:action,Education:Education,UserId:UserId},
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
                        window.location.href = 'experience.php'; 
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