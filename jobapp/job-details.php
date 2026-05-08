<?php include 'header.php' ?> 
    
    <main class="h-100 maha-main">

       <!-- Header -->
        <header class="header position-fixed">
            <div class="row">
                <div class="col-auto">
                    <button type="button" class="btn btn-light btn-44 back-btn">
                        <i class="bi bi-arrow-left"></i>
                    </button>
                </div>
                <div class="col text-center">
                    <div class="">
                        <img src="logo.jpg" width="120px" alt="" />
                        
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
    <?php 
        $id = $_GET['id'];
        $sql = "SELECT tp.*,td.Name As Category,tu.CompName,tcm.Name As JobTypeName,tu.Photo AS CompLogo,tu.Photo2 AS CompBanner,tu.Address As CompAddress FROM tbl_post_jobs tp 
                    LEFT JOIN tbl_category td ON td.id=tp.CatId 
                    LEFT JOIN tbl_users tu ON tu.id=tp.CompId 
                    LEFT JOIN tbl_common_master tcm ON tcm.id=tp.JobType WHERE tp.id='$id'";
        $result = getRecord($sql);

        $sql2 = "SELECT * FROM tbl_applied_jobs WHERE UserId='$userid' AND JobId='".$result['id']."'";
        $rncnt2 = getRow($sql2);

        $sql3 = "SELECT * FROM tbl_favourite_jobs WHERE UserId='$userid' AND JobId='".$result['id']."'";
        $rncnt3 = getRow($sql3);
        if($rncnt3 > 0){
            $savedid = 0;
        }
        else{
            $savedid = 1;
        }
    ?>
     <!-- main page content -->
        <div class="main-container container top-20 maha-page maha-page--job-detail pb-5">
            <!-- Blog/News Details banner -->
            <div class="row">
                <div class="col-12 px-0">
                    <div class="card mb-4 overflow-hidden shadow-sm card-theme text-white rounded-0">
                        <div class="overlay"></div>
                        <div class="coverimg h-100 w-100 position-absolute opacity-3">
                             <?php if($result['CompBanner'] == ''){?>
                            <img src="assets/img/news1.jpg" alt="">
                            <?php } else {?>
                                <img src="../uploads/<?php echo $result['CompBanner'];?>" alt="">
                            <?php } ?>
                        </div>
                        <div class="card-body">
                            <div class="row mb-5">
                                <div class="col">
                                    <span class="tag bg-theme">1 Position Available</span>
                                </div>
                                <div class="col-auto">
                                    <button
                                        class="btn btn-info text-white avatar avatar-40 p-0 rounded-circle shadow-sm"><i
                                            class="bi bi-share"></i></button>
                                      <?php if($rncnt3 > 0){?>       
                                    <button type="button" onclick="saveJob(<?php echo $result['id']; ?>)" 
                                        class="btn btn-success text-white avatar avatar-40 p-0 rounded-circle shadow-sm" id="savebtn2<?php echo $result['id']; ?>"><i
                                            class="bi bi-heart-fill"></i></button>
                                    <?php } else{?>
                                         <button type="button" onclick="saveJob(<?php echo $result['id']; ?>)" 
                                        class="btn btn-success text-white avatar avatar-40 p-0 rounded-circle shadow-sm" id="savebtn2<?php echo $result['id']; ?>"><i
                                            class="bi bi-heart"></i></button>
                                    <?php } ?>
                                </div>
                            </div>
                            <br>
                            
                            
                            <a href="javascript:void(0)" class="h4 mb-1 text-normal d-block text-white"> <?php echo $result['Title']; ?></a>
                            <p class="mb-3"><?php echo $result['CompName']; ?></p>
                            <div class="d-flex">
                                <figure class="avatar avatar-40 rounded-15">
                                    <?php if($result['CompLogo'] == ''){?>
                                    <img src="comp_logo.jpg" alt="" class="rounded-15" style="width:40px;height: 40px;">
                                    <?php } else {?>
  <img src="../uploads/<?php echo $result['CompLogo'];?>" alt="" class="rounded-15" style="width:40px;height: 40px;">
                                         <?php } ?>
                                </figure>
                                <p class="mx-2 lh-small align-self-center"><?php echo $result['JobTypeName'];?> <br /><span
                                        class="small"><?php echo $result['JobLocation']; ?></span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    <!-- Begin page content -->
     <!-- categories tags -->
            <div class="row mb-3">
                <div class="col">
                    <h6 class="mb-0">Skills required </h6>
                </div>
            </div>
            <div class="row">
                <div class="col-12 mb-2">
                     <?php 
                            
                            $SkillId = $result['SkillId'];
                            $query = "SELECT * FROM tbl_other_skills WHERE Status='1' AND id IN ($SkillId)";
                            if($MySkillId!=''){
                            $query.= " AND id NOT IN ($MySkillId)";
                            }
                            $row2 = getList($query);
                            foreach($row2 as $result2){
                            ?>
                            <div class="tag tag-large border me-2 mb-3 shadow-sm"><?php echo $result2['Name'];?></div>
                            <?php } 

                            $query = "SELECT * FROM tbl_other_skills WHERE Status='1' AND id IN ($SkillId)";
                            if($MySkillId!=''){
                            $query.= " AND id IN ($MySkillId)";
                            }
                            $row2 = getList($query);
                            foreach($row2 as $result2){
                            ?>
                            <div class="tag tag-large border active me-2 mb-3 shadow-sm"><?php echo $result2['Name'];?></div>
                            <?php } ?>
                         
                    
                     
                  
                </div>
            </div>
            
            <!-- pricing -->
            <div class="row mb-4">
                <div class="col align-self-center">
                    <h6 class="title">Quick Info</h6>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col">
                    <p>Salary</p>
                </div>
                <div class="col-auto text-secondary size-12 mb-0">&#8377;<?php echo $result['MinSalary'];?> - &#8377;<?php echo $result['MaxSalary'];?> / month</div>
            </div>
            <div class="row mb-3">
                <div class="col">
                    <p>Experience</p>
                </div>
                <div class="col-auto text-secondary size-12 mb-0"><?php echo $result['Experience'];?> experience</div>
            </div>

            <div class="row mb-3 ">
                <div class="col">
                    <p>Education</p>
                </div>
                <div class="col-auto text-secondary size-12 mb-0"><?php echo $result['Education'];?></div>
            </div>
            
             <div class="row mb-3 ">
                <div class="col">
                    <p>Strengths</p>
                </div>
                <div class="col-auto text-secondary size-12 mb-0" width="300px">Attention to Detail, Dependability, Presentation Skills, Punctual, Reliable</div>
            </div>
            
             <div class="row mb-3 ">
                <div class="col">
                    <p>Address</p>
                </div>
                <div class="col-auto text-secondary size-12 mb-0"><?php echo $result['CompAddress'];?></div>
            </div>

        <!-- main page content ends -->
        
            <!-- buttons -->
            <div class="row mb-4">
                <div class="col">
                    <?php if($rncnt2 > 0){?>
                    <button type="button" class="btn btn-default btn-lg shadow-sm w-100" disabled>Applied</button>
                     <?php } else {?>
                        <button type="button" class="btn btn-default btn-lg shadow-sm w-100" onclick="applyJob(<?php echo $result['id']; ?>)" id="applybtn<?php echo $result['id']; ?>">Apply Now</button>
                     <?php } ?>
                </div>
                <input type="hidden" id="savedid<?php echo $result['id']; ?>" value="<?php echo $savedid;?>">
                <div class="col">
                    <?php if($rncnt3 > 0){?>
                        <button type="button" onclick="saveJob(<?php echo $result['id']; ?>)" class="btn btn-success btn-lg shadow-sm w-100 text-white" id="savebtn<?php echo $result['id']; ?>"><i class="nav-icon bi bi-heart-fill"></i> Saved</button>
                    <?php } else {?>
                    <button type="button" onclick="saveJob(<?php echo $result['id']; ?>)" class="btn btn-success btn-lg shadow-sm w-100 text-white" id="savebtn<?php echo $result['id']; ?>"><i class="nav-icon bi bi-heart"></i> Save</button>
                <?php } ?>
                </div>
            </div>

            <h5 class="mb-3">Job Description</h5>
            <p class="text-secondary"><?php echo $result['Details'];?></p>
            <br />

            
            
            
        </div>
    </main>

    <?php include 'footer.php'; ?>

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
    <script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    <script type="text/javascript">
       function applyJob(jobid){
        var action = 'applyJob';
      $.ajax({
  type: "POST",
  url: "ajax_files/ajax_jobs.php",
   data:{action:action,jobid:jobid},  
     beforeSend:function(){
     $('#applybtn'+jobid).attr('disabled','disabled');
     $('#applybtn'+jobid).text('Please Wait...');
    },
  success: function(data){
    console.log(data);
    if(data == 0){
        $('#danger_message'+jobid).css('display','block').html("Already Applied");
                      setTimeout(function(){  
        $('#danger_message'+jobid).fadeOut("Slow"); 
                    }, 2000); 
        $('#applybtn'+jobid).text('Apply Now');               
    }
    else{
        $('#success_message'+jobid).css('display','block').html("Applied Job");
                      setTimeout(function(){  
        $('#success_message'+jobid).fadeOut("Slow"); 
                    }, 2000); 
        $('#applybtn'+jobid).attr('disabled',true);
        $('#applybtn'+jobid).text('Applied');              
    }
     //toastr.success('Applied Job', 'Success', {timeOut: 1000});
        
  }
  });
    }


     function saveJob(jobid){
        var action = 'saveJob';
        var savedid = $('#savedid'+jobid).val();
      $.ajax({
  type: "POST",
  url: "ajax_files/ajax_jobs.php",
   data:{action:action,jobid:jobid,savedid:savedid},  
     beforeSend:function(){
     $('#savebtn'+jobid).attr('disabled','disabled');
     $('#savebtn'+jobid).text('Please Wait...');
    },
  success: function(data){
    console.log(data);
    if(data == 0){
        /*$('#danger_message'+jobid).css('display','block').html("Already Saved");
                      setTimeout(function(){  
        $('#danger_message'+jobid).fadeOut("Slow"); 
                    }, 2000); */
        //toastr.info('Already Saved', 'Error', {timeOut: 1000});
        $('#savedid'+jobid).val(1);
        $('#savebtn'+jobid).html('<i class="nav-icon bi bi-heart"></i> Save');   
        $('#savebtn2'+jobid).html('<i class="nav-icon bi bi-heart"></i>');            
    }
    else{
        /*$('#success_message'+jobid).css('display','block').html('Saved');
                      setTimeout(function(){  
        $('#success_message'+jobid).fadeOut("Slow"); 
                    }, 2000); */
        $('#savedid'+jobid).val(0);
        toastr.success('Saved', 'Success', {timeOut: 1000});
        $('#savebtn'+jobid).html('<i class="nav-icon bi bi-heart-fill"></i> Saved');   
        $('#savebtn2'+jobid).html('<i class="nav-icon bi bi-heart-fill"></i>');              
    }
     $('#savebtn'+jobid).attr('disabled',false);
     
        
  }
  });
    }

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