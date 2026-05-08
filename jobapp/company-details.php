<?php include 'header.php' ?> 
    
    <style>
    /* ------------------- */
/* TEMPLATE        -- */
/* ----------------- */

@import url(https://fonts.googleapis.com/css?family=Lato:400,700,900,300);


p { margin: 0 0 15px; line-height: 24px; color: #000; }
a { color: #000; text-decoration: none; border-bottom: 1px dotted; }
a:hover { color: tomato; }



/* ------------------- */
/* PEN STYLES      -- */
/* ----------------- */

/* MAKE IT CUTE ----- */
.tabs {
    position: relative;
    display: flex;
    min-height: 300px;
    overflow: hidden;
  
}

.tabby-tab {
    flex: 1;
}

.tabby-tab label {
    display: block;
    box-sizing: border-box;
    /* tab content must clear this */
        height: 40px;
    
    padding: 10px;
    text-align: center;
    background: #fff;
    cursor: pointer;
    transition: background 0.5s ease;
    border-bottom: 3px solid #f6f6f6;
    font-size: 14px;
    color: #a6a6a6;
    font-weight: 600;
    
}

.tabby-tab label:hover {
    background: #f06721;
}

.tabby-content {
    position: absolute;
    
    left: 0; bottom: 0; right: 0;
    /* clear the tab labels */
        top: 40px; 
    
    padding: 20px;
    border-radius: 0 0 8px 8px;
    background: #fff;
    
    transition: 
        opacity 0.8s ease,
        transform 0.8s ease     ;
    
    /* show/hide */
        opacity: 0;
        transform: scale(0.1);
        transform-origin: top left;
    
}

.tabby-content img {
    float: left;
    margin-right: 20px;
    border-radius: 8px;
}


/* MAKE IT WORK ----- */

.tabby-tab [type=radio] { display: none; }
[type=radio]:checked ~ label {
    background: #fff;
    z-index: 2;
    border-bottom: 3px solid #f06721;
    font-size: 14px;
    color: #000;

}

[type=radio]:checked ~ label ~ .tabby-content {
    z-index: 1;
    
    /* show/hide */
        opacity: 1;
        transform: scale(1);
}

/* BREAKPOINTS ----- */
@media screen and (max-width: 767px) {
    .tabs { min-height: 400px;}
}

@media screen and (max-width: 480px) {
    .tabs { min-height: 580px; }
    .tabby-tab label { 
        height: 55px;
    }
    .tabby-content { top: 60px; }
    .tabby-content img {
        float: none;
        margin-right: 0;
        margin-bottom: 20px;
    }
}

a {
    color: #000;
    text-decoration: none;
    border-bottom: 0px dotted;
}
</style>

    <main class="h-100">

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
                    <a href="profile.html" target="_self" class="btn btn-light btn-44">
                        <i class="bi bi-person-circle"></i>
                        <span class="count-indicator"></span>
                    </a>
                </div>
            </div>
        </header>
        <!-- Header ends -->
    <?php 
        $id = $_GET['id'];
        $sql = "SELECT tu.* FROM tbl_users tu WHERE tu.Roll=3 AND tu.id='$id'";
        $result = getRecord($sql);

        $sql3 = "SELECT * FROM tbl_favourite_company WHERE UserId='$userid' AND JobId='".$result['id']."'";
        $rncnt3 = getRow($sql3);
        if($rncnt3 > 0){
            $savedid = 0;
        }
        else{
            $savedid = 1;
        }
        
        $sql4 = "SELECT * FROM tbl_follow_comp WHERE UserId='$userid' AND CompId='$id'";
    $rncnt4 = getRow($sql4);
    ?>
     <!-- main page content -->
        <div class="main-container container top-20 maha-page">
            <!-- Blog/News Details banner -->
            <div class="row">
                <div class="col-12 px-0">
                    <div class="card mb-4 overflow-hidden shadow-sm card-theme text-white rounded-0">
                        <div class="overlay"></div>
                        <div class="coverimg h-100 w-100 position-absolute opacity-3">
                             <?php if($result['Photo2'] == ''){?>
                            <img src="assets/img/news1.jpg" alt="">
                            <?php } else {?>
                                <img src="../uploads/<?php echo $result['Photo2'];?>" alt="">
                            <?php } ?>
                        </div>
                        <div class="card-body">
                            <div class="row mb-5">
                                <div class="col">
                                    <?php if($rncnt4 > 0){?>
                                    <a href="javascript:void(0)" onclick="followComp(<?php echo $_GET['id'];?>)" class="tag bg-theme" id="FollowBtn">Followed</a>
                                    <?php } else { ?>
                                    <a href="javascript:void(0)" onclick="followComp(<?php echo $_GET['id'];?>)" class="tag bg-theme" id="FollowBtn">Follow</a>
                                    <?php } ?>
                                </div>
                                <div class="col-auto">
                                    <button
                                        class="btn btn-info text-white avatar avatar-40 p-0 rounded-circle shadow-sm"><i
                                            class="bi bi-share"></i></button>
                                      <?php if($rncnt3 > 0){?>       
                                    <button type="button" onclick="saveCompany(<?php echo $result['id']; ?>)" 
                                        class="btn btn-success text-white avatar avatar-40 p-0 rounded-circle shadow-sm" id="savebtn2<?php echo $result['id']; ?>"><i
                                            class="bi bi-heart-fill"></i></button>
                                    <?php } else{?>
                                         <button type="button" onclick="saveCompany(<?php echo $result['id']; ?>)" 
                                        class="btn btn-success text-white avatar avatar-40 p-0 rounded-circle shadow-sm" id="savebtn2<?php echo $result['id']; ?>"><i
                                            class="bi bi-heart"></i></button>
                                    <?php } ?>
                                </div>
                            </div>
                            <br>
                            
                            
                           
                            <div class="d-flex">
                                <figure class="avatar avatar-40 rounded-15">
                                    <?php if($result['Photo'] == ''){?>
                                    <img src="comp_logo.jpg" alt="" class="rounded-15" style="width:40px;height: 40px;">
                                    <?php } else {?>
  <img src="../uploads/<?php echo $result['Photo'];?>" alt="" class="rounded-15" style="width:40px;height: 40px;">
                                         <?php } ?>
                                </figure>
                                <p class="mx-2 lh-small align-self-center" style="color:#fff;font-size:18px;">Persist solution <br /><span
                                        class="small" style="font-size:11px;"><?php echo $result['Address']; ?></span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    <!-- Begin page content -->
     <!-- categories tags -->
     
      <div class="row">
                <div class="col-12 px-0">
                    <div class="">
    

    <div class="tabs">
        
        <div class="tabby-tab">
            <input type="radio" id="tab-1" name="tabby-tabs" checked>
            <label for="tab-1">JOBS</label>
            <div class="tabby-content">
                    <?php 
            $sql = "SELECT tp.*,td.Name As Category,tu.CompName,tcm.Name As JobTypeName,tu.Photo AS CompLogo FROM tbl_post_jobs tp 
                    LEFT JOIN tbl_category td ON td.id=tp.CatId 
                    LEFT JOIN tbl_users tu ON tu.id=tp.CompId 
                    LEFT JOIN tbl_common_master tcm ON tcm.id=tp.JobType WHERE tp.DeletStatus=0 AND tp.CompId='$id'";
            if($_REQUEST['compid']!=''){
                $sql.=" AND tp.CompId='".$_REQUEST['compid']."'";
            }
                    
            $sql.=" ORDER BY tp.CreatedDate DESC"; 
            $rncnt = getRow($sql);
                     ?>
            <div class="row mb-2">
                <div class="col">
                    <h6 class="title"><?php echo $rncnt;?> Jobs available!</h6>
                </div>
                <!-- <div class="col-auto">
                    <a href="jobs.php" class="small">View all</a>
                </div> -->
            </div>
 <?php 
                                 
                     $row = getList($sql);
                     foreach($row as $result){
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
            <div class="row mb-2">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush bg-none">
                               
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-2" style="padding:0px 0px 0px 5px;">
                                            <a href="job-details.php?id=<?php echo $result['id']; ?>">
                                            <div class="avatar avatar-60 shadow-sm card rounded-15 p-1">
                                                <?php if($result['CompLogo'] == ''){?>
                                                <img src="comp_logo.jpg" alt="" class="rounded-15" style="width:52px;height: 52px;">
                                            <?php } else {?>
                                                <img src="../uploads/<?php echo $result['CompLogo'];?>" alt="" class="rounded-15" style="width:52px;height: 52px;">
                                            <?php } ?>
                                            </div></a>
                                        </div>
                                        <div class="col-8 align-self-center" style="padding-left: 15px;">
                                           <a href="job-details.php?id=<?php echo $result['id']; ?>" style="color:black;"><?php echo $result['Title']; ?></a><br>
                                            <p class="text-secondary size-12 mb-0" style="font-weight: 700;"><?php echo $result['CompName']; ?></p>
                                            <p class="text-secondary  mb-0" style="font-size:12px;"><?php echo $result['JobLocation']; ?></p>
                                            <p class="text-secondary size-12 mb-0" style="font-weight: 700;">&#8377;<?php echo $result['MinSalary'];?> - &#8377;<?php echo $result['MaxSalary'];?> / month</p>
                                    <div class="row mb-1">
                                        <div class="col-5" >
                                            <p class="text-secondary size-12 mb-0" style="font-weight: 700;"><?php echo $result['JobTypeName'];?>  </p>
                                        </div>

                                        <div class="col-7" style="padding:0px;">
                                            <p class="text-secondary size-12 mb-0" style="font-weight: 700;"><?php echo $result['Experience'];?> experience</p>
                                        </div>
                                    </div>
                                       
                                         <div class="swiper-container connectionwiper" style="padding-top:5px;">
                        <div class="swiper-wrapper">
                            <?php 

                            $SkillId = $result['SkillId'];
                            $query = "SELECT * FROM tbl_other_skills WHERE Status='1' AND id IN ($SkillId)";
                            if($MySkillId!=''){
                                $query.=" AND id NOT IN ($MySkillId)"; 
                            }
                            $row2 = getList($query);
                            foreach($row2 as $result2){
                            ?>
                            <div class="swiper-slide">
                                 <a href="javascript:void(0)" class="btn btn-default btn-small shadow-sm " style="font-size: 12px;padding:5px 20px 5px 20px;border-color: #f6f6f6 !important;background-color: #f6f6f6 !important;color: black;"><?php echo $result2['Name'];?></a> 
                            </div>
                        <?php } 
                            $query = "SELECT * FROM tbl_other_skills WHERE Status='1' AND id IN ($SkillId)";
                            if($MySkillId!=''){
                                $query.=" AND id IN ($MySkillId)"; 
                            }
                            $row2 = getList($query);
                            foreach($row2 as $result2){
                            ?>
                            <div class="swiper-slide">
                                 <a href="javascript:void(0)" class="btn btn-default active btn-small shadow-sm " style="font-size: 12px;padding:5px 20px 5px 20px;border-color: #d1d1d1 !important;background-color: #d1d1d1 !important;color: black;"><?php echo $result2['Name'];?></a> 
                            </div>
                           <!--  <div class="tag tag-large border active me-2 mb-3 shadow-sm"><?php echo $result2['Name'];?></div> -->
                            <?php } ?>
                          


                        </div>
                    </div>
                                    <?php if($rncnt2 > 0){?>
                                        <button type="button" class="btn btn-default btn-small shadow-sm " style="font-size: 12px;padding:5px 20px 5px 20px;" disabled>Applied</button> 
                                    <?php } else {?>
                                            <button type="button" onclick="applyJob(<?php echo $result['id']; ?>)" id="applybtn<?php echo $result['id']; ?>" class="btn btn-default btn-small shadow-sm " style="font-size: 12px;padding:5px 20px 5px 20px;">Apply Now</button> 
                                        <?php } ?>

                                         <input type="hidden" id="savedid<?php echo $result['id']; ?>" value="<?php echo $savedid;?>">

                                         <?php if($rncnt3 > 0){?>
                                            <a href="javascript:void(0)" class="btn btn-success btn-small shadow-sm  text-white" style="font-size: 12px;padding:5px 20px 5px 20px;" onclick="saveJob(<?php echo $result['id']; ?>)" id="savebtn<?php echo $result['id']; ?>"><i class="nav-icon bi bi-heart-fill" style="font-size:12px;"></i> Save</a>
                                      <?php } else {?>
                                        <a href="javascript:void(0)" class="btn btn-success btn-small shadow-sm  text-white" style="font-size: 12px;padding:5px 20px 5px 20px;" onclick="saveJob(<?php echo $result['id']; ?>)" id="savebtn<?php echo $result['id']; ?>"><i class="nav-icon bi bi-heart" style="font-size:12px;"></i> Save</a>
                                        <?php } ?>

                                        </div>
                                       
                                        <!-- swiper categories -->
                                        <div style="padding-top: 10px;">
 <div class="alert alert-danger" role="alert" id="danger_message<?php echo $result['id']; ?>" style="display: none;padding: 12px 12px;"></div>
                           <div class="alert alert-success" role="alert" id="success_message<?php echo $result['id']; ?>" style="display: none;padding: 12px 12px;"></div>
                       </div>


                                    </div>
                                </li>
                                
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
<?php } ?>
        
            </div>
        </div>
        
        <div class="tabby-tab">
            <input type="radio" id="tab-2" name="tabby-tabs" >
            <label for="tab-2">ABOUT</label>
            <div class="tabby-content">
                    <p style="text-align:justify;"><?php echo $result['Details'];?></p>
            </div>
        </div>
        
    </div>
    </div>
    </div>
    </div>
          
         
    </main>

<?php include 'footer.php';include 'inc-home-filter.php'; ?>
    <!-- Required jquery and libraries -->
   <script src="assets/js/jquery-3.3.1.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/vendor/bootstrap-5/js/bootstrap.bundle.min.js"></script>

    <!-- Customized jquery file  -->
    <script src="assets/js/main.js"></script>
    <script src="assets/js/color-scheme.js"></script>

    <!-- PWA app service registration and works -->
    <script src="assets/js/pwa-services.js"></script>

    <!-- Chart js script -->
    <script src="assets/vendor/chart-js-3.3.1/chart.min.js"></script>

    <!-- Progress circle js script -->
    <script src="assets/vendor/progressbar-js/progressbar.min.js"></script>

    <!-- swiper js script -->
    <script src="assets/vendor/swiperjs-6.6.2/swiper-bundle.min.js"></script>
     <script src="assets/js/app.js"></script>
    <script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    <script type="text/javascript">
    function followComp(compid){
         var action = 'followComp';
      $.ajax({
  type: "POST",
  url: "ajax_files/ajax_jobs.php",
   data:{action:action,compid:compid},  
     beforeSend:function(){
     $('#FollowBtn').attr('disabled','disabled');
     $('#FollowBtn').text('Please Wait...');
    },
  success: function(data){
      $('#FollowBtn').attr('disabled',true);
      if(data == 1){
        $('#FollowBtn').text('Followed');    
      }
      else{
         $('#FollowBtn').text('Follow');     
      }
  }
      });
    }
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
        if (body.hasClass('filter-open2') === true) {
            body.removeClass('filter-open2');
        } else {
            body.addClass('filter-open2');
        }

        return false;
    });
    $('.filter-close').on('click', function () {
        if (body.hasClass('filter-open2') === true) {
            body.removeClass('filter-open2');
        }
    });

    $('.filter-btn3').on('click', function () {
        if (body.hasClass('filter-open3') === true) {
            body.removeClass('filter-open3');
        } else {
            body.addClass('filter-open3');
        }

        return false;
    });
    $('.filter-close').on('click', function () {
        if (body.hasClass('filter-open3') === true) {
            body.removeClass('filter-open3');
        }
    });

    $('.filter-btn4').on('click', function () {
        if (body.hasClass('filter-open4') === true) {
            body.removeClass('filter-open4');
        } else {
            body.addClass('filter-open4');
        }

        return false;
    });
    $('.filter-close').on('click', function () {
        if (body.hasClass('filter-open4') === true) {
            body.removeClass('filter-open4');
        }
    });

    $('.filter-btn5').on('click', function () {
        if (body.hasClass('filter-open5') === true) {
            body.removeClass('filter-open5');
        } else {
            body.addClass('filter-open5');
        }

        return false;
    });
    $('.filter-close').on('click', function () {
        if (body.hasClass('filter-open5') === true) {
            body.removeClass('filter-open5');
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