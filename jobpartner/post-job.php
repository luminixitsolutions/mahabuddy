<?php include 'header.php';include 'admin-css.php'; ?> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">
   
        <!-- main page content -->
        <div class="main-container container ">
            <!-- Chat list   -->
            <style type="text/css">
                :not(.input-group) > .form-control:not([class*='px-']):not([class*='pl-']) {
    padding-left: 5px;
}
            </style>
          <?php 
$id = $_GET['id'];
$sql7 = "SELECT * FROM tbl_post_jobs WHERE id='$id'";
$res7 = $conn->query($sql7);
$row7 = $res7->fetch_assoc();
$row7['SkillId'] = explode(",",$row7['SkillId']);
//$row7['JobType'] = explode(",",$row7['JobType']);
if($_GET['id']){
    $EndDate = $row7['EndDate'];
    $CompName = $row7['CompName'];
    $CompSize = $row7['CompSize'];
    $FoundedIn = $row7['FoundedIn'];
    $Phone = $row7['Phone'];
    $EmailId = $row7['EmailId'];
    $Website = $row7['Website'];
    $Industry = $row7['Industry'];
}
else{
  $EndDate = date('Y-m-d');  
  $CompName = $row77['CompName'];
    $CompSize = $row77['CompSize'];
    $FoundedIn = $row77['FoundedIn'];
    $Phone = $row77['Phone'];
    $EmailId = $row77['EmailId'];
    $Website = $row77['Website'];
    $Industry = $row77['Industry'];
}
?>

<?php 
  if(isset($_POST['submit'])){
$CompId = $_POST['CompId'];
$CatId = $_POST['CatId'];
$SkillId = implode(",",$_POST['SkillId']);
//$JobType = implode(",",$_POST['JobType']);
$JobType = addslashes(trim($_POST['JobType']));
$MinSalary = $_POST['MinSalary'];
$MaxSalary = $_POST['MaxSalary'];
$Title = addslashes(trim($_POST['Title']));
$Details = addslashes(trim($_POST['Details']));
$FreshExp = addslashes(trim($_POST['FreshExp']));
$JobLocation = addslashes(trim($_POST['JobLocation'])); 
$Skills = addslashes(trim($_POST['Skills']));
$JobMap = addslashes(trim($_POST['JobMap']));
$Experience = addslashes(trim($_POST['Experience'])); 
$Vaccancy = addslashes(trim($_POST['Vaccancy']));
$Education = addslashes(trim($_POST['Education']));
$StateId = addslashes($_POST['StateId']);
$Sponsered = addslashes($_POST['Sponsered']);
//echo $Sponsered;exit();
if($Sponsered == 0){
$DayAmt = 0;
$MonthAmt = 0;
$CurrDate = addslashes($_POST['CurrDate']);
$EndDate = '';
$PkgType = 0;
$Amount = 0;
$PayStatus = 0;
}
else{
$DayAmt = addslashes($_POST['DayAmt']);
$MonthAmt = addslashes($_POST['MonthAmt']);
$CurrDate = addslashes($_POST['CurrDate']);
$EndDate = addslashes($_POST['EndDate']);
$PkgType = addslashes($_POST['PkgType']);
$Amount = addslashes($_POST['Amount']);    
$PayStatus = 1;
}

$CityId = addslashes($_POST['CityId']);
$CompName = addslashes($_POST['CompName']);
$CompSize = addslashes($_POST['CompSize']);
$FoundedIn = addslashes($_POST['FoundedIn']);
$Phone = addslashes($_POST['Phone']);
$EmailId = addslashes($_POST['EmailId']);
$Website = addslashes($_POST['Website']);
$Industry = addslashes(trim($_POST['Industry']));
$Status = $_POST['Status'];
$CreatedDate = date('Y-m-d');
 function php_slug($string)  
     {  
          $slug = preg_replace('/[^a-z0-9-]+/', '-', trim(strtolower($string)));  
          return $slug;  
     }

 $url = php_slug($Title);

if($_GET['id']==''){
    $qx = "INSERT INTO tbl_post_jobs SET CompId='$CompId',Title='$Title',CatId='$CatId',SkillId='$SkillId',FreshExp='$FreshExp',JobMap='$JobMap',MinSalary='$MinSalary',MaxSalary='$MaxSalary',Experience='$Experience',Vaccancy='$Vaccancy',Details='$Details',JobType='$JobType',JobLocation='$JobLocation',StateId='$StateId',CityId='$CityId',Sponsered='$Sponsered',DayAmt='$DayAmt',MonthAmt='$MonthAmt',CurrDate='$CurrDate',EndDate='$EndDate',PkgType='$PkgType',Amount='$Amount',Status='$Status',PayStatus='$PayStatus',Education='$Education',CreatedBy='$userid',CreatedDate='$CreatedDate',url='$url',CompName='$CompName',CompSize='$CompSize',FoundedIn='$FoundedIn',Phone='$Phone',EmailId='$EmailId',Website='$Website',Industry='$Industry'";
  $conn->query($qx);
  $jobid = mysqli_insert_id($conn);
 ?>
  <script type="text/javascript">
        setTimeout(function () { 
swal({
  title: "Thank you",
  text: "Post Job Added Successfully!",
  type: "success",
  confirmButtonText: "OK"
},
function(isConfirm){
  if (isConfirm) {
          window.location.href="jobs.php";
  }
}); });</script>
<?php   
}
else{
     $query2 = "UPDATE tbl_post_jobs SET Title='$Title',CatId='$CatId',SkillId='$SkillId',FreshExp='$FreshExp',JobMap='$JobMap',MinSalary='$MinSalary',MaxSalary='$MaxSalary',Experience='$Experience',Vaccancy='$Vaccancy',Details='$Details',JobType='$JobType',JobLocation='$JobLocation',Education='$Education',StateId='$StateId',CityId='$CityId',Sponsered='$Sponsered',DayAmt='$DayAmt',MonthAmt='$MonthAmt',CurrDate='$CurrDate',EndDate='$EndDate',PkgType='$PkgType',Amount='$Amount',Status='$Status',PayStatus='$PayStatus',ModifiedBy='$userid',ModifiedDate='$ModifiedDate',url='$url',CompName='$CompName',CompSize='$CompSize',FoundedIn='$FoundedIn',Phone='$Phone',EmailId='$EmailId',Website='$Website',Industry='$Industry' WHERE id = '$id'";
  $conn->query($query2);
  $jobid = $id;
  ?>
  <script type="text/javascript">
        setTimeout(function () { 
swal({
  title: "Thank you",
  text: "Post Job Updated Successfully!",
  type: "success",
  confirmButtonText: "OK"
},
function(isConfirm){
  if (isConfirm) {
          window.location.href="jobs.php";
  }
}); });</script>
<?php  
  }
 
}

 ?>
            <div class="row">
                    <div class="card mb-4">
<div class="card-body">
<div id="alert_message"></div>
<form id="smartwizard-6" novalidate="novalidate" action="" method="POST" enctype="multipart/form-data" autocomplete="off">
<ul class="card px-4 pt-3 mb-3" style="display:none;">
<li style="display:none;">
<a href="#smartwizard-6-step-1" class="mb-3">
<span class="sw-done-icon ion ion-md-checkmark"></span>
<span class="sw-number">1</span>
<div class="text-muted small">FIRST STEP</div>
Job Info
</a>
</li>
<li style="display:none;">
<a href="#smartwizard-6-step-2" class="mb-3">
<span class="sw-done-icon ion ion-md-checkmark"></span>
<span class="sw-number">2</span>
<div class="text-muted small">SECOND STEP</div>
Job Details
</a>
</li>
<li style="display:none;">
<a href="#smartwizard-6-step-3" class="mb-3">
<span class="sw-done-icon ion ion-md-checkmark"></span>
<span class="sw-number">3</span>
<div class="text-muted small">THIRD STEP</div>
Company Details
</a>
</li>
<!-- <li style="display:none;">
<a href="#smartwizard-6-step-4" class="mb-3">
<span class="sw-done-icon ion ion-md-checkmark"></span>
<span class="sw-number">4</span>
<div class="text-muted small">FOURTH STEP</div>
Work Experience 
</a>
</li> -->
<!-- <li>
<a href="#smartwizard-6-step-5" class="mb-3">
<span class="sw-done-icon ion ion-md-checkmark"></span>
<span class="sw-number">5</span>
<div class="text-muted small">FIFTH STEP</div>
Payment
</a>
</li> -->
</ul>
<div class="mb-3">
<div id="smartwizard-6-step-1" class="card animated fadeIn">
<div class="card-body">    
<div class="form-row">
<div class="form-group col-lg-12">
    <label class="form-label">Company/Franchise Name <span class="text-danger">*</span></label>
                                     <select class="form-select form-control" id="CompId" name="CompId" required>
                                              
<option selected="" disabled="">Select Company/Franchise</option>
 <?php 
      $q = "select id,CompName from tbl_users WHERE Status=1 AND Roll IN (3,4)";
      $r = getList($q);
      foreach($r as $rw)
      {
    ?>
      <option <?php if($row7['CompId']==$rw['id']) { ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['CompName']; ?></option>
    <?php } ?>
                                            </select>
                                    
                                  
                                </div>


 <div class="form-floating mb-3 col-lg-12">
  <input type="text" name="Title" class="form-control" value="<?php echo $row7['Title']; ?>" placeholder="Job Title" required>
   <label for="pincode">Job Title <span class="text-danger">*</span></label>
</div>


<div class="form-group col-lg-12">
<label class="form-label">Category <span class="text-danger">*</span></label>
    <select class="form-select form-control" name="CatId" id="CatId" required>
    <option selected="" disabled="">Select Category</option>
    <?php 
      $q = "select * from tbl_category WHERE Status=1";
      $r = getList($q);
      foreach($r as $rw)
      {
    ?>
      <option <?php if($row7['CatId']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
    <?php } ?>
</select>
</div>

<div class="form-group col-lg-12">
    <label class="form-label">Skills <span class="text-danger">*</span></label>
    <select class="select2-demo form-control" name="SkillId[]" id="SkillId" multiple required>

 <?php 
      $q = "select * from tbl_other_skills WHERE Status=1";
      $r = getList($q);
      foreach($r as $rw)
      {
    ?>
      <option <?php if(in_array($rw["id"],$row7['SkillId'])) { ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
    <?php } ?>
</select>
</div>


 <div class="form-group col-lg-12">
<label for="form-label">Job Type</label>
<select class="form-control" id="exampleFormControlSelect1" name="JobType" required>
<?php 
      $q = "select * from tbl_job_types WHERE Status=1";
      $r = getList($q);
      foreach($r as $rw)
      {
    ?>
      <option <?php if($row7['JobType']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
    <?php } ?>  

</select>
</div>       
</div>
</div>
</div>



<div id="smartwizard-6-step-2" class="card animated fadeIn">
<div class="card-body">
 <div class="form-row">   
<div class="form-group col-md-6">
    <label class="form-label">State <span class="text-danger">*</span></label>
<select class="form-select form-control" id="StateId" name="StateId" required>
<option selected="" disabled="">Select State</option>
 <?php 
        $CountryId = $row7['CountryId'];
        $q = "select * from tbl_state WHERE CountryId='1' ORDER BY Name ASC";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option <?php if($row7['StateId']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
              <?php } ?>
</select>
  </div>
  <div class="form-group col-md-6">
      <label class="form-label">City/District </label>
<select class="form-select form-control" id="CityId" name="CityId" required>
<option selected="" disabled="">Select City/District</option>
  <?php 
 $StateId = $row7['StateId'];
        $q = "select * from tbl_city WHERE StateId='$StateId' ORDER BY Name ASC";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option <?php if($row7['CityId']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
              <?php } ?>
</select>
  </div>

 <div class="form-group col-lg-6">
                                <label for="form-label">Job Location <span class="text-danger">*</span></label>
                                <input type="text" name="JobLocation" class="form-control" value="<?php echo $row7['JobLocation']; ?>" placeholder="Job Location" required>
                            </div>
                            <div class="form-group col-lg-6">
                                <label for="form-label">Job Vacancy <span class="text-danger">*</span></label>
                                <input type="text" name="Vaccancy" value="<?php echo $row7['Vaccancy']; ?>" class="form-control" value="" placeholder="Job Vacancy" required >
                            </div>
                             <div class="form-group col-lg-6">
                                <label for="form-label">Min Salary<span class="text-danger">*</span></label>
                                <input type="text" placeholder="e.g. 10000" name="MinSalary" value="<?php echo $row7["MinSalary"]; ?>"  class="form-control" required>
                            </div>
                             <div class="form-group col-lg-6">
                                <label for="form-label">Max Salary</label>
                                <input type="text" type="text" placeholder="e.g. 20000" name="MaxSalary" value="<?php echo $row7["MaxSalary"]; ?>"  class="form-control" required>
                            </div>
                             <div class="form-group col-lg-12">
                                <label for="form-label">Job Description <span class="text-danger">*</span></label>
                                <textarea id="editor1" name="Details" class="form-control" required><?php echo $row7['Details']; ?></textarea>
                            </div>

                          
                                <div class="form-group col-lg-12">
                            <label for="form-label">Jobs Location Embedded Map Code </label>
                            <textarea class="form-control" name="JobMap"><?php echo $row7['JobMap']; ?></textarea>
                        </div>




<div class="form-group col-md-12">
<label class="form-label">Status <span class="text-danger">*</span></label>
  <select class="form-select form-control" id="Status" name="Status" >
<!-- <option selected="" disabled="" value="">Select Status</option> -->
<option value="1" <?php if($row7["Status"]=='1') {?> selected <?php } ?>>Active</option>
<option value="0" <?php if($row7["Status"]=='0') {?> selected <?php } ?>>Inctive</option>
</select>
<div class="clearfix"></div>
</div>
</div>
</div>
</div>



<div id="smartwizard-6-step-3" class="card animated fadeIn">
<div class="card-body">
<div class="form-row">  
<div class="form-group col-md-6">
<label class="form-label">Fresher/Experience <span class="text-danger">*</span></label>
  <select class="form-select form-control" id="FreshExp" name="FreshExp" required>
<option selected="" disabled="" value="">Select </option>
<option value="1" <?php if($row7["FreshExp"]=='1') {?> selected <?php } ?>>Fresher</option>
<option value="2" <?php if($row7["FreshExp"]=='2') {?> selected <?php } ?>>Experience</option>
</select>
<div class="clearfix"></div>
</div>


<div class="form-group col-md-6">
<label class="form-label">Experience <span class="text-danger">*</span></label>
  <input type="text" name="Experience" class="form-control" value="<?php echo $row7['Experience']; ?>" placeholder="e.g., 2-5 Yrs" required>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-12">
<label class="form-label">Education <span class="text-danger">*</span></label>
  <input type="text" name="Education" class="form-control" value="<?php echo $row7['Education']; ?>" placeholder="e.g., B.E." required>
<div class="clearfix"></div>
</div>
    
</div>
</div>
</div>


</div>
<!-- <button type="submit" name="submit" class="btn btn-primary btn-finish">Submit</button>
 --></form>
</div>
</div>
            </div>

        </div>
        <!-- main page content ends -->

    </main>
    <!-- Page ends-->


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
    <?php include 'admin-js.php';?>
    <script>
        $(document).ready(function() {
            $(document).on("change", "#StateId", function(event){
  var val = this.value;
   var action = "getCity";
    $.ajax({
    url:"ajax_files/ajax_dropdowns.php",
    method:"POST",
    data : {action:action,id:val},
    success:function(data)
    {
      $('#CityId').html(data);
    }
    });
 });

         $('#validation-form').on('submit', function(e){
      e.preventDefault();    
         $.ajax({  
                url :"ajax_files/ajax_employee.php",  
                method:"POST",  
                data:new FormData(this),  
                contentType:false,  
                processData:false,  
                 beforeSend:function(){
     $('#submit').attr('disabled','disabled');
     $('#submit').text('Please Wait...');
    },
                success:function(data){ 
                   // alert(data);
                    if(data == 1){
                      
                      toastr.success('Employee Record Saved Successfully', 'Success', {timeOut: 1000});
                       setTimeout(function(){  
                        window.location.href="employees.php";
                    }, 2000); 
                    }
                    else{
                     toastr.error('Mobile No Already Exist', 'Error', {timeOut: 1000});
                    }
                 
                      $('#submit').attr('disabled',false);
                       $('#submit').text('Save');
                       
                }  
           })  


  });
         });
    </script>
</body>

</html>