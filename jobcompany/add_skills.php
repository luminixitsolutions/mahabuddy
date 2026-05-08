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
                    
                </div>
            </div>
        </header>
        <!-- Header ends -->
        
    <!-- Begin page content -->
    <div class="">
        <div class="">
            <div class="col-11 col-sm-11 col-md-6 col-lg-5 col-xl-3 mx-auto align-self-center py-4">        
                <h1 class="mb-4"><span class="text-secondary fw-light">Skills</span><br/> You Know</h1>
                <p class="text-secondary size-14 mb-0">Add proficiency to your skills to increase your chances of getting the best job matches</p>
                   <div class="alert alert-danger " role="alert" id="danger_message" style="display: none;"></div>
                           <div class="alert alert-success" role="alert" id="success_message" style="display: none;"></div>
                   <div class="form-floating is-valid mb-3 ">
                        <input type="text" class="form-control filter-btn2" value="" placeholder="Username"
                            id="JobRoll" name="JobRoll" readonly>
                        <label for="username">Search your skills</label> 
                        <button type="button" class="btn btn-link tooltip-btn d-block ">
                            <i class="bi bi-hand-thumbs-up"></i>
                        </button>
                    </div>
                  <!--  <span style="font-weight:600;">Suggested Skills</span><br><br> -->
                    <input type="hidden" id="CatId" name="CatId" value="<?php echo $row['CatId'];?>">
                    <input type="hidden" id="SkillId" name="SkillId" value="">
                    <input type="hidden" value="<?php echo $userid;?>" id="UserId" name="UserId" >
                     <?php $sql = "SELECT * FROM tbl_other_skills WHERE Status='1' AND CatId='".$row['CatId']."'";
                    $row = getList($sql);
                    foreach($row as $result){?>
                   <!--  <div  style="padding:3px;">
 <div class="form-check form-switch mb-2 ">
                        <input type="checkbox" name="SkillId[]" class="form-check-input common" id="SkillId<?php echo $result['id'];?>" onclick="chooseJobRoll('<?php echo $result['Name'];?>')">
                        <label class="form-check-label" for="SkillId<?php echo $result['id'];?>"><?php echo $result['Name'];?></label>
                    </div></div> -->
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
                        <button style="border-radius: 50%;" class="btn btn-default btn-44 filter-btn2">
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
       
function getJobTypeId(id){
    $('#JobType').val(id);
    //$('#changeColor'+id).css({"background-color":"#f06721 !important", "color":"white"});
}

function jobRollList(){
     var action = 'viewSkills';
     var CatId = $('#CatId').val();
      $.ajax({
  type: "POST",
  url: "ajax_files/ajax_dropdowns.php",
   data:{action:action,CatId:CatId},  
  success: function(data){
      $('.jobrolllist').html(data);
  }
  });
}

function load_data(query)
 {
 var action = 'viewSkills';
 var CatId = $('#CatId').val();
 var SkillId = $('#SkillId').val();
  $.ajax({
   url:"ajax_files/ajax_dropdowns.php",
   method:"POST",
   data:{action:action,CatId:CatId,query:query,SkillId:SkillId},
   success:function(data)
   {
   $('.jobrolllist').html(data);
    
   }
  });
 }

 function chooseJobRoll(name){
    /* var selectedValues = [];
            for(var option of document.getElementById('common').options){
                if(option.checked){
                    selectedValues.push(name)
                }
            }
            console.log(selectedValues);*/
    $('#JobRoll').val(name);
    $('#CatId').val(id);
    $('body').removeClass('filter-open');
 }


 function get_filter(class_name)
    {
        var filter = [];
        $('.'+class_name+':checked').each(function(){
            filter.push($(this).val());
        });
        $('#SkillId').val(filter);
        return filter;

    }

function getval(){
     var skillid = get_filter('skillid');
       console.log(skillid);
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
         
                 var action = "JobSkills";
                var SkillId = $('#SkillId').val();
               var UserId = $('#UserId').val();
                
                 if(SkillId.trim() == ''){
                    $('#danger_message').css('display','block').html("Please Select Your Skills");
                    $('#SkillId').focus();
                      setTimeout(function(){  
                        $('#danger_message').fadeOut("Slow"); 
                    }, 2000); 
                }
                
                else{
                     $.ajax({  
                url :"ajax_files/ajax_users.php",  
                method:"POST",  
                data:{action:action,SkillId:SkillId,UserId:UserId},
                 beforeSend:function(){
     $('#login').attr('disabled','disabled');
     $('#login').text('Please Wait...');
    },
                success:function(data){ 
                    //alert(data);
                    //console.log(data);exit();
                    var res = JSON.parse(data);
                    var status = res.Status;
                    var roll = res.roll;
                    var Username = res.Username;
                    var uid = res.uid;
                      if(data == 1){
                        window.location.href = 'location.php'; 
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