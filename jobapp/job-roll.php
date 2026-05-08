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
                <h1 class="mb-4"><span class="text-secondary fw-light">305</span><br/> Jobs Available</h1>            
                   <div class="alert alert-danger" role="alert" id="danger_message" style="display: none;"></div>
                           <div class="alert alert-success" role="alert" id="success_message" style="display: none;"></div>
                   <div class="form-floating is-valid mb-3">
                        <input type="text" class="form-control filter-btn2" value="" placeholder="Username"
                            id="JobRoll" name="JobRoll" readonly>
                        <label for="username">What Job Role are you looking for?</label>
                    </div>
                   <span>What type of job required?</span><br><br>
                    <input type="hidden" value="" id="CatId" name="CatId" >
                    <input type="hidden" value="" id="JobType" name="JobType" >
                    <input type="hidden" value="0" id="PrevJobType" name="PrevJobType" >
                     <input type="hidden" value="<?php echo $userid;?>" id="UserId" name="UserId" >
                    <?php $sql = "SELECT * FROM tbl_common_master WHERE Roll=1 AND Status=1";
                    $row = getList($sql);
                    foreach($row as $result){?>
                    <a href="javascript:void(0)" id="changeColor<?php echo $result['id'];?>" class="btn btn-small shadow-sm " style="font-size: 12px;padding:5px 20px 5px 20px;border-color: #f6f6f6 !important;background-color: #fff !important;color: black;font-weight:600;" onclick="getJobTypeId('<?php echo $result['id'];?>')"><?php echo $result['Name'];?></a>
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
       
function getJobTypeId(id){
    var PrevJobType = $('#PrevJobType').val();
    if(PrevJobType!=0){
    document.getElementById("changeColor"+PrevJobType).style.backgroundColor = "#fff";
    }
    $('#JobType').val(id);
    $('#PrevJobType').val(id);
    document.getElementById("changeColor"+id).style.backgroundColor = "#bcffcb";
    
   // $('#changeColor'+id).css({"background-color":"#bcffcb !important"});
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
         
                 var action = "JobRole";
                var CatId = $('#CatId').val();
                 var JobType = $('#JobType').val();
                 var UserId = $('#UserId').val();
             
                 if(CatId.trim() == ''){
                    $('#danger_message').css('display','block').html("Please Select Job Role");
                    $('#JobRoll').focus();
                      setTimeout(function(){  
                        $('#danger_message').fadeOut("Slow"); 
                    }, 2000); 
                }
                 else if(JobType.trim() == ''){
                     $('#danger_message').css('display','block').html("Please Select Job Type");
                    $('#JobType').focus();
                      setTimeout(function(){  
                        $('#danger_message').fadeOut("Slow"); 
                    }, 2000); 
                }
                
               
                else{
                     $.ajax({  
                url :"ajax_files/ajax_users.php",  
                method:"POST",  
                data:{action:action,CatId:CatId,JobType:JobType,UserId:UserId},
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
                        window.location.href = 'add_skills.php'; 
                    }
                    else{
                        $('#danger_message').css('display','block').html("Record Not Saved...");
                      setTimeout(function(){  
                        $('#danger_message').fadeOut("Slow"); 
                    }, 2000); 
                    }
                    $('#login').attr('disabled',false);
                    $('#login').text('Next');
                }
                });
                }

              }); 
         }); 
          </script>
</body>

</html>