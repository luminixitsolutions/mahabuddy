<?php include 'headerin.php' ?>

<style>
    select{
        border: 0px;
    }
</style>
        <!-- main page content -->
        <div class="main-container container maha-page maha-page--jobs">
            <!-- balance -->
            <!-- search -->
            <div class="row mb-3">
                <div class="col-12 overflow-hidden">
                    <!-- input -->
                    <div class="row">
                        <div class="col position-relative align-self-center">
                            <div class="input-group">
                        <input type="text" class="form-control " placeholder="Find your perfect job" style="background-color:#fff;">
                        <button class="btn btn-44 btn-outline-primary" type="button"><i class="bi bi-search"></i></button>
                    </div>
                        </div>
                        <div class="col-auto align-self-center">
                            <button class="btn btn-light btn-44 filter-btn5">
                                <i class="bi bi-filter size-22"></i>
                            </button>
                        </div>
                    </div>

                </div>
            </div>


            <div class="row mb-2">
                <div class="col-12 px-0">
                    <!-- swiper categories -->
                    <div class="swiper-container connectionwiper">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="tag border active filter-btn">
                                    <span class="">Salary</span>
                                    <i class="bi bi-chevron-down" style="font-size:12px;font-weight:bold;"></i>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="tag border active filter-btn2">
                                    <span class="">Skills</span>
                                    <i class="bi bi-chevron-down" style="font-size:12px;font-weight:bold;"></i>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="tag border active filter-btn3">
                               <span class="" id="recent_post_id">Recently Posted</span>
                                    <i class="bi bi-chevron-down" style="font-size:12px;font-weight:bold;"></i>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="tag border active filter-btn4">
                                   <span class="">Job Type</span>
                                    <i class="bi bi-chevron-down" style="font-size:12px;font-weight:bold;"></i>
                                </div>
                            </div>

                        

                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mb-2">
                <div class="col">
                    <h6 class="title">100 Jobs available!</h6>
                </div>
                <div class="col-auto">
                    <a href="jobs.php" class="small">View all</a>
                </div>
            </div>
 <?php 
                                 $sql = "SELECT tp.*,td.Name As Category,tu.CompName,tcm.Name As JobTypeName,tu.Photo AS CompLogo FROM tbl_post_jobs tp 
                    LEFT JOIN tbl_category td ON td.id=tp.CatId 
                    LEFT JOIN tbl_users tu ON tu.id=tp.CompId 
                    LEFT JOIN tbl_common_master tcm ON tcm.id=tp.JobType WHERE tp.DeletStatus=0 
                    
                     ORDER BY tp.CreatedDate DESC"; 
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
                                    <div class="row align-items-start g-2">
                                        <div class="col-auto" style="padding:0px 0px 0px 5px;">
                                            <a href="job-details.php?id=<?php echo $result['id']; ?>">
                                            <div class="avatar avatar-60 shadow-sm card rounded-15 p-1">
                                                <?php if($result['CompLogo'] == ''){?>
                                                <img src="comp_logo.jpg" alt="" class="rounded-15" style="width:52px;height: 52px;">
                                            <?php } else {?>
                                                <img src="../uploads/<?php echo $result['CompLogo'];?>" alt="" class="rounded-15" style="width:52px;height: 52px;">
                                            <?php } ?>
                                            </div></a>
                                        </div>
                                        <div class="col align-self-center min-width-0" style="padding-left: 8px;">
                                           <a href="job-details.php?id=<?php echo $result['id']; ?>" style="color:black;font-weight:600;font-size:14px;"><?php echo $result['Title']; ?></a><br>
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
                           // echo $query;
                            $row2 = getList($query);
                            foreach($row2 as $result2){
                            ?>
                            <div class="swiper-slide">
                                 <a href="javascript:void(0)" class="btn btn-default btn-small shadow-sm " style="font-size: 12px;padding:5px 20px 5px 20px;border-color: #f6f6f6 !important;background-color: #f6f6f6 !important;color: black;"><?php echo $result2['Name'];?></a> 
                            </div>
                        <?php } 
                         $query = "SELECT * FROM tbl_other_skills WHERE Status='1' AND id IN ($SkillId) ";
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
                                        <div class="col-auto text-end flex-shrink-0 ps-0">
                                            <p>...</p>
                                            <p class="text-secondary size-10 mb-0 maha-job-card-date">4d ago</p>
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
        
            
            
            <div class="row" style="display:none;">
                <div class="col-12 col-md-6 col-lg-4 mb-3">
                    <div class="card text-center overflow-hidden">
                        <figure class="m-0 p-0 position-absolute top-0 start-0 w-100 h-100 coverimg">
                            <img src="assets/img/image1.png" alt="">
                        </figure>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="card text-center shadow-sm">
                                        <div class="card-body">
                                            <div
                                                class="avatar avatar-80 rounded-circle shadow-danger shadow-sm p-1 mb-3">
                                                <div id="circlesaving"></div>
                                            </div>
                                            <p class="text-secondary size-10 mb-0">Dream Car</p>
                                            <p>15402k<span class="text-secondary size-10"> Saving</span></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-4">
                    <div class="card text-center overflow-hidden">
                        <figure class="m-0 p-0 position-absolute top-0 start-0 w-100 h-100 coverimg">
                            <img src="assets/img/image4.jpg" alt="">
                        </figure>
                        <div class="card-body">
                            <div class="row justify-content-end">
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="card text-center shadow-sm">
                                        <div class="card-body">
                                            <div
                                                class="avatar avatar-80 rounded-circle shadow-warning shadow-sm p-1 mb-3">
                                                <div id="circlesaving2"></div>
                                            </div>
                                            <p class="text-secondary size-10 mb-0">Dream Home</p>
                                            <p>55402k<span class="text-secondary size-10"> Saving</span></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            

            


    </main>
    <!-- Page ends-->

   <?php include 'footer.php' ?>
   
    <!-- Menu Modal -->

    <!-- Footer ends-->

    <!-- filter menu -->
   <?php include 'inc-home-filter.php';?>

    <!-- filter menu ends-->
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
        $('#savebtn'+jobid).html('<i class="nav-icon bi bi-heart" style="font-size:12px;"></i> Save');   
        //$('#savebtn2'+jobid).html('<i class="nav-icon bi bi-heart"></i>');            
    }
    else{
        /*$('#success_message'+jobid).css('display','block').html('Saved');
                      setTimeout(function(){  
        $('#success_message'+jobid).fadeOut("Slow"); 
                    }, 2000); */
        $('#savedid'+jobid).val(0);
        toastr.success('Saved', 'Success', {timeOut: 1000});
        $('#savebtn'+jobid).html('<i class="nav-icon bi bi-heart-fill" style="font-size:12px;"></i> Saved');   
        //$('#savebtn2'+jobid).html('<i class="nav-icon bi bi-heart-fill"></i>');              
    }
     $('#savebtn'+jobid).attr('disabled',false);
     
        
  }
  });
    }
    function salaryList(){
     var action = 'salaryList';
      $.ajax({
  type: "POST",
  url: "ajax_files/ajax_dropdowns.php",
   data:{action:action},  
  success: function(data){
    //console.log(data);
      $('.salarylist').html(data);
  }
  });
}

function recentPostList(){
     var action = 'recentPostList';
      $.ajax({
  type: "POST",
  url: "ajax_files/ajax_dropdowns.php",
   data:{action:action},  
  success: function(data){
    //console.log(data);
      $('.recentpostlist').html(data);
  }
  });
}

function jobTypeList(){
     var action = 'jobTypeList';
      $.ajax({
  type: "POST",
  url: "ajax_files/ajax_dropdowns.php",
   data:{action:action},  
  success: function(data){
    //console.log(data);
      $('.jobtypelist').html(data);
  }
  });
}

 function skillList(){
     var action = 'viewSkills';
     var CatId = '';
      $.ajax({
  type: "POST",
  url: "ajax_files/ajax_dropdowns.php",
   data:{action:action,CatId:CatId},  
  success: function(data){
      $('.skilllist').html(data);
  }
  });
}

function load_data(query)
 {
 var action = 'viewSkills';
 var CatId = '';
 var SkillId = $('#SkillId').val();
  $.ajax({
   url:"ajax_files/ajax_dropdowns.php",
   method:"POST",
   data:{action:action,CatId:CatId,query:query,SkillId:SkillId},
   success:function(data)
   {
   $('.skilllist').html(data);
    
   }
  });
 }

function get_filter(class_name,id)
    {
        var filter = [];
        $('.'+class_name+':checked').each(function(){
            filter.push($(this).val());
        });
        console.log(filter);
        $('#'+id).val(filter);
        return filter;

    }

function getval(){
     get_filter('salary_range','SalaryRangeId');
     get_filter('skillid','SkillId');
     get_filter('jobtypeid','JobTypeId');
       //console.log(SalaryRange);
}

 function chooseJobRoll(id,name){
    $('#recent_post_id').html(name);
    $('#RecentPostId').val(id);
    $('body').removeClass('filter-open3');
 }

$(document).ready(function(){
salaryList();
skillList();
recentPostList();
jobTypeList();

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

     });
</script>
</body>

</html>