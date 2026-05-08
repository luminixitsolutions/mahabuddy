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
                <h1 class="mb-4"><span class="text-secondary fw-light">Where</span><br/>do you want to work?</h1>
                
                   <div class="alert alert-danger " role="alert" id="danger_message" style="display: none;"></div>
                           <div class="alert alert-success" role="alert" id="success_message" style="display: none;"></div>
                   <div class="form-floating is-valid mb-3 ">
                        <input type="text" class="form-control filter-btn2" value="" placeholder="Username"
                            id="JobRoll" name="JobRoll" readonly>
                        <label for="username">Your Current Work Location</label> <button type="button" class="btn btn-link tooltip-btn d-block ">
                            <i class="bi bi-geo-alt"></i>
                        </button>
                    </div>
                    <input type="checkbox" id="yes" name="yes" value="yes"> <span style="font-weight:600;">Willing to relocate</span>
                   
                   <div class="form-floating is-valid mb-3 ">
                        <input type="text" class="form-control filter-btn3" value="" placeholder="Username"
                            id="WillingLoc" name="WillingLoc" readonly>
                        <label for="username">Edit Location</label> 
                        <button type="button" class="btn btn-link tooltip-btn d-block ">
                            <i class="bi bi-geo-alt"></i>
                        </button>
                    </div> 
                    
                    <input type="hidden" value="" id="WorkLocation" name="WorkLocation">
                    <input type="hidden" value="" id="WillingToRelocate" name="WillingToRelocate">
                    <input type="hidden" value="<?php echo $userid;?>" id="UserId" name="UserId" >
                  
                   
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

    
    <!-- filter menu -->
    <div class="filter">
        <div class="card shadow h-100">
            <div class="card-header">
                <div class="row">
                    <div class="col align-self-center">
                        <div class="form-floating">
                            <input type="text" class="form-control" id="search_text" oninput="searchJobRoll()"  placeholder="Search Job Roll">
                            <label for="input-select">Search Work Location</label>
                            
                            
                        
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
                    <h6>Select Work Location</h6>
                </div>
               
            <div class="form-group floating-form-group active mb-4 jobrolllist">
                
                

                
            </div>
           
        </div>
    </div>
    </div>


 <div class="filter2">
        <div class="card shadow h-100">
            <div class="card-header">
                <div class="row">
                    <div class="col align-self-center">
                        <div class="form-floating">
                            <input type="text" class="form-control" id="search_text2" placeholder="">
                            <label for="input-select">Search Willing Location</label>
                            
                            
                        
                        </div>
                    </div>
                    <div class="col-auto px-0">
                        <button style="border-radius: 50%;" class="btn btn-default btn-44 filter-btn3">
                                <i class="bi bi-x-circle size-22"></i>
                            </button>
                    </div>
                </div>
            </div>
            <div class=" overflow-auto">
                
                <div class="mb-1" style="padding-left:15px;">
                    <h6>Select Willing Location</h6>
                </div>
               
            <div class="form-group floating-form-group active mb-4 locationlist">
                
                

                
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
     var action = 'viewLocations';
      $.ajax({
  type: "POST",
  url: "ajax_files/ajax_dropdowns.php",
   data:{action:action},  
  success: function(data){
    //console.log(data);
      $('.jobrolllist').html(data);
  }
  });
}

function load_data(query)
 {
 var action = 'viewLocations';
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

 function jobRollList2(){
     var action = 'viewLocations2';
      $.ajax({
  type: "POST",
  url: "ajax_files/ajax_dropdowns.php",
   data:{action:action},  
  success: function(data){
    //console.log(data);
      $('.locationlist').html(data);
  }
  });
}

function load_data2(query)
 {
 var action = 'viewLocations2';
 var WillingToRelocate = $('#WillingToRelocate').val();
  $.ajax({
   url:"ajax_files/ajax_dropdowns.php",
   method:"POST",
   data:{action:action,query:query,WillingToRelocate:WillingToRelocate},
   success:function(data)
   {
   $('.locationlist').html(data);
    
   }
  });
 }

 function chooseJobRoll(id,name){
    $('#JobRoll').val(name);
    $('#WorkLocation').val(id);
    $('body').removeClass('filter-open');
 }

  function get_filter(class_name)
    {
        //var WillingToRelocate = $('#WillingToRelocate').val();
        var filter = [];
        $('.'+class_name+':checked').each(function(){
            filter.push($(this).val());
        });
        // var WillingToRelocate2 = WillingToRelocate.concat(",", filter);
        // let result = WillingToRelocate2.slice(1);
        $('#WillingToRelocate').val(filter);
        DispLocaName(filter);
        return filter;

    }

function DispLocaName(skillid){
    var action = 'DispLocaName';
        $.ajax({
   url:"ajax_files/ajax_users.php",
   method:"POST",
   data:{action:action,skillid:skillid},
   success:function(data)
   {
       console.log(data);
    $('#WillingLoc').val(data);
    
   }
  });
}

function getval(){
     var WillingToRelocate = get_filter('WillingToRelocate');
      // console.log(WillingToRelocate);
}

         $(document).ready(function(){
jobRollList();
jobRollList2();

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

 $('#search_text2').keyup(function(){

  var search = $(this).val();
  if(search != '')
  {
   load_data2(search);
  }
  else
  {
   load_data2();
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

    $('.filter-btn3').on('click', function () {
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


         $(document).on("click", "#login", function(event){
         
                 var action = "JobLocation";
                var WillingToRelocate = $('#WillingToRelocate').val();
                 var WorkLocation = $('#WorkLocation').val();
                 var UserId = $('#UserId').val();
             
                 if(WorkLocation.trim() == ''){
                    $('#danger_message').css('display','block').html("Please Select Work Location");
                    $('#WorkLocation').focus();
                      setTimeout(function(){  
                        $('#danger_message').fadeOut("Slow"); 
                    }, 2000); 
                }
                
                
               
                else{
                     $.ajax({  
                url :"ajax_files/ajax_users.php",  
                method:"POST",  
                data:{action:action,WorkLocation:WorkLocation,UserId:UserId,WillingToRelocate:WillingToRelocate},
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
                        window.location.href = 'education.php'; 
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