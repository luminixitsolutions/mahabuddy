<?php include 'headerin.php';include 'admin-css.php'; ?>

<style type="text/css">
 <style type="text/css">
    .password-tog-info {
        display: inline-block;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
        position: absolute;
        right: 50px;
        top: 30px;
        text-transform: uppercase;
        z-index: 2;
    }

    fieldset legend {
        background: inherit;
        font-family: "Lato", sans-serif;
        color: #650812;
        font-size: 15px;
        left: 10px;
        padding: 0 10px;
        position: absolute;
        top: -12px;
        font-weight: 400;
        width: auto !important;
        border: none !important;
    }

    fieldset {
        background: #ffffff;
        border: 1px solid #4FAFB8;
        border-radius: 5px;
        margin: 20px 0 1px 0;
        padding: 20px;
        position: relative;
    }

    .h-100 {
    height: 10px !important; 
}

.form-control {
border: 1px solid rgba(24, 28, 33, 0.1);
}
    </style>
 <?php 
$id = $_GET['id'];
$sql7 = "SELECT * FROM tbl_users WHERE id='$userid'";
$row7 = getRecord($sql7);
//$row7['Options'] = explode(',', $row7['Options']);
?>


        <!-- main page content -->
        <div class="main-container container">
            
            <div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
                        <h4 class="font-weight-bold py-3 mb-0">Edit Profile</h4>

                        <div class="card mb-4">
                            <div class="card-body">
                                <div id="alert_message"></div>
                                <form id="validation-form" method="post" autocomplete="off" action="ajax_files/ajax_companies.php" enctype="multipart/form-data">
                                    <input type="hidden" name="id" value="<?php echo $userid; ?>" id="userid">
                                    <input type="hidden" name="action" value="EditProfile" id="action">
                                  
                                    <div class="form-row">
                                       
                                                   
                                       <div class="form-group col-md-12">
<label class="form-label">Company Name <span class="text-danger">*</span></label>
<input type="text" name="CompName" id="CompName" class="form-control" placeholder="Company Name" value="<?php echo $row7["CompName"]; ?>" autocomplete="off" required>
</div>

<div class="form-group col-md-6">
<label class="form-label">Email Id </label>
<input type="email" name="EmailId" id="EmailId" class="form-control" placeholder="Email Id" value="<?php echo $row7["EmailId"]; ?>" autocomplete="off">
<div class="clearfix"></div>
</div>
<div class="form-group col-md-6">
<label class="form-label">Mobile No <span class="text-danger">*</span></label>
<input type="text" name="Phone" id="Phone" class="form-control" placeholder="Mobile No" value="<?php echo $row7["Phone"]; ?>" disabled style="background-color: lightgrey;">
<div class="clearfix"></div>
</div>
<div class="form-group col-md-6">
<label class="form-label">Another Mobile No</label>
<input type="text" name="Phone2" class="form-control" placeholder="Another Mobile No" value="<?php echo $row7["Phone2"]; ?>">
<div class="clearfix"></div>
</div>
<div class="form-group col-md-6">
<label class="form-label">Password</label>
<input type="password" name="Password" id="Password" class="form-control" placeholder="Password" value="<?php echo $row7["Password"]; ?>">
<div class="clearfix"></div>
</div>

<div class="form-group col-md-6">
<label class="form-label">Company size </label>
<input type="text" name="CompSize" list="DataList" id="CompSize" class="form-control" placeholder="" value="<?php echo $row7["CompSize"]; ?>">
 <datalist id="DataList">
  <?php
    $sql = "SELECT DISTINCT(CompSize) As CompSize FROM tbl_users";
    $row = getList($sql);
    foreach($row as $result){?>    
    <option value="<?php echo $result['CompSize']; ?>">
  <?php } ?>
</datalist>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-6">
<label class="form-label">Founded in </label>
<input type="text" name="FoundedIn" list="DataList2" id="FoundedIn" class="form-control" placeholder="e.g. 2015" value="<?php echo $row7["FoundedIn"]; ?>" >
<datalist id="DataList2">
  <?php
    $sql = "SELECT DISTINCT(FoundedIn) As FoundedIn FROM tbl_users";
    $row = getList($sql);
    foreach($row as $result){?>    
    <option value="<?php echo $result['FoundedIn']; ?>">
  <?php } ?>
</datalist>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-12">
<label class="form-label">Industry</label>
<input type="text" name="Industry" id="Industry" class="form-control" placeholder="" value="<?php echo $row7["Industry"]; ?>">

<div class="clearfix"></div>
</div>

<div class="form-group col-md-6">
<label class="form-label">Website </label>
<input type="text" name="Website" id="Website" class="form-control" placeholder="" value="<?php echo $row7["Website"]; ?>">

<div class="clearfix"></div>
</div>

<div class="form-group col-lg-12">
<label class="form-label">Short Details </label>
<textarea name="ShortDetails" class="form-control" placeholder=""><?php echo $row7["ShortDetails"]; ?></textarea>
<div class="clearfix"></div>
</div>

<div class="form-group col-lg-12">
<label class="form-label">Full Details </label>
<textarea name="Details" class="form-control" id="editor1" placeholder=""><?php echo $row7["Details"]; ?></textarea>
<div class="clearfix"></div>
</div>

  <div class="form-group col-md-3">
    <label class="form-label">Country <span class="text-danger">*</span></label>
    <select class="form-control" name="CountryId" id="CountryId" required="">
<option selected="" disabled="">Select Country</option>
    <?php 
      $q = "select * from tbl_country";
      $r = $conn->query($q);
      while($rw = $r->fetch_assoc())
      {
    ?>
      <option <?php if(1==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
    <?php } ?>
</select>
  </div>
  <div class="form-group col-md-3">
    <label class="form-label">State <span class="text-danger">*</span></label>
<select class="form-control" id="StateId" name="StateId" required="">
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
  <div class="form-group col-md-3">
      <label class="form-label">City/District </label>
<select class="form-control" id="CityId" name="CityId">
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

  <div class="form-group col-md-3">
<label class="form-label">Pincode No</label>
<input type="text" name="Pincode" class="form-control" placeholder="Pincode No" value="<?php echo $row7["Pincode"]; ?>" autocomplete="off">
<div class="clearfix"></div>
</div>

<div class="form-group col-lg-12">
<label class="form-label">Address</label>
<textarea name="Address" class="form-control" placeholder=""><?php echo $row7["Address"]; ?></textarea>
<div class="clearfix"></div>
</div>


<div class="form-group col-md-12">
  <label class="form-label"> Profile Photo </label>
<label class="custom-file">
<input type="file" class="custom-file-input" name="Photo" style="opacity: 1;">
<input type="hidden" name="OldPhoto" value="<?php echo $row7['Photo'];?>" id="OldPhoto">
<span class="custom-file-label"></span>
</label>
<?php if($row7['Photo']=='') {} else{?>
  <span id="show_photo">
<div class="ui-feed-icon-container float-left pt-2 mr-3 mb-3"><a href="javascript:void(0)" class="ui-icon ui-feed-icon ion ion-md-close bg-secondary text-white" id="delete_photo"></a><img src="../uploads/<?php echo $row7['Photo'];?>" alt="" class="img-fluid ticket-file-img" style="width: 64px;height: 64px;"></div>
</span>
<?php } ?>
</div>

<div class="form-group col-md-12">
  <label class="form-label"> Banner Photo </label>
<label class="custom-file">
<input type="file" class="custom-file-input" name="Photo2" style="opacity: 1;">
<input type="hidden" name="OldPhoto2" value="<?php echo $row7['Photo2'];?>" id="OldPhoto2">
<span class="custom-file-label"></span>
</label>
<?php if($row7['Photo2']=='') {} else{?>
  <span id="show_photo2">
<div class="ui-feed-icon-container float-left pt-2 mr-3 mb-3"><a href="javascript:void(0)" class="ui-icon ui-feed-icon ion ion-md-close bg-secondary text-white" id="delete_photo2"></a><img src="../uploads/<?php echo $row7['Photo2'];?>" alt="" class="img-fluid ticket-file-img" style="width: 64px;height: 64px;"></div>
</span>
<?php } ?>
</div>


<div class="form-group col-md-12">
  <label class="form-label">Image (Multiple) <span class="text-danger">(File size must be less than 2 MB)</span></label>
<label class="custom-file">
<input type="file" class="custom-file-input" id="Photo3" name="Files[]" style="opacity: 1;" multiple="">
<span class="custom-file-label"></span>
</label>
 <span id="show_photo3">
<?php 
  $id = $_GET['id'];
  $sql2 = "SELECT * FROM tbl_multiple_images WHERE UserId='$id'";
  $res2 = $conn->query($sql2);
  $rncnt = mysqli_num_rows($res2);
  if($rncnt > 0){
    while($row2 = $res2->fetch_assoc()){?>
    <input type="hidden" name="OldMulImage" id="OldMulImage<?php echo $row2["id"]; ?>" value="<?php echo $row2["Files"]; ?>">
<div class="ui-feed-icon-container float-left pt-2 mr-3 mb-3"><a href="javascript:void(0)" class="ui-icon ui-feed-icon ion ion-md-close bg-secondary text-white" onclick="delete_photo2(<?php echo $row2["id"]; ?>,<?php echo $_GET["id"]; ?>)"></a><img src="../uploads/<?php echo $row2['Files'];?>" alt="" class="img-fluid ticket-file-img" style="width: 64px;height: 64px;"></div>
<?php }} ?>
</span>
</div>

<!--   <div class="form-group col-md-3">
<label class="form-label">Youtube Video Link 1 </label>
<input type="text" name="VideoLink1" class="form-control" placeholder="e.g.,0cD4XO9Pj1s" value="<?php echo $row7["VideoLink1"]; ?>" autocomplete="off" >
<div class="clearfix"></div>
</div>

 <div class="form-group col-md-3">
<label class="form-label">Youtube Video Link 2 </label>
<input type="text" name="VideoLink2" class="form-control" placeholder="e.g.,0cD4XO9Pj1s" value="<?php echo $row7["VideoLink2"]; ?>" autocomplete="off" >
<div class="clearfix"></div>
</div>

 <div class="form-group col-md-3">
<label class="form-label">Youtube Video Link 3 </label>
<input type="text" name="VideoLink3" class="form-control" placeholder="e.g.,0cD4XO9Pj1s" value="<?php echo $row7["VideoLink3"]; ?>" autocomplete="off" >
<div class="clearfix"></div>
</div>

 <div class="form-group col-md-3">
<label class="form-label">Youtube Video Link 4 </label>
<input type="text" name="VideoLink4" class="form-control" placeholder="e.g.,0cD4XO9Pj1s" value="<?php echo $row7["VideoLink4"]; ?>" autocomplete="off" >
<div class="clearfix"></div>
</div> -->


                                     <div class="form-group col-md-12">
 <button type="submit" class="btn btn-default btn-lg shadow-sm w-100" id="submit" style="background-color: var(--finwallapp-theme-color);color: var(--finwallapp-theme-text);font-size: 16px;text-transform: capitalize;border-radius: calc(var(--finwallapp-rounded) - 5px);position: relative;">Save</button>
</div>
                                       

                                       
   

</div>

                                   
                                       
<!-- <input type="hidden" name="Roll" id="Roll" value="9"> -->
                                    
                                    <!-- </fieldset>


<fieldset>
 <legend>Bank Account Detail</legend>
<div class="form-row">               
                                    
                                       <div class="form-group col-md-6">
<label class="form-label">Bank Holder Name </label>
<input type="text" name="AccountName" id="AccountName" class="form-control" placeholder="" value="<?php echo $row7["AccountName"]; ?>">
<div class="clearfix"></div>
</div>

<div class="form-group col-md-6">
<label class="form-label">Bank Name </label>
<input type="text" name="BankName" id="BankName" class="form-control" placeholder="" value="<?php echo $row7["BankName"]; ?>">
<div class="clearfix"></div>
</div>

<div class="form-group col-md-4">
<label class="form-label">Account No </label>
<input type="text" name="AccountNo" id="AccountNo" class="form-control" placeholder="" value="<?php echo $row7["AccountNo"]; ?>">
<div class="clearfix"></div>
</div>

<div class="form-group col-md-4">
<label class="form-label">Branch </label>
<input type="text" name="Branch" id="Branch" class="form-control" placeholder="" value="<?php echo $row7["Branch"]; ?>">
<div class="clearfix"></div>
</div>

<div class="form-group col-md-4">
<label class="form-label">IFSC Code </label>
<input type="text" name="IfscCode" id="IfscCode" class="form-control" placeholder="" value="<?php echo $row7["IfscCode"]; ?>">
<div class="clearfix"></div>
</div>

<div class="form-group col-md-6">
<label class="form-label">UPI ID </label>
<input type="text" name="UpiNo" id="UpiNo" class="form-control" placeholder="" value="<?php echo $row7["UpiNo"]; ?>">
<div class="clearfix"></div>
</div>

 


                                    </div> 
                                     </fieldset> -->
                                     <br><br>
                                    <!-- <button id="growl-default" class="btn btn-default">Default</button> -->
                                   
                                </form>
                            </div>
                        </div>






                    </div>

</div>
       
        </div>
     
    </main>
    <!-- Page ends-->

   <?php include 'footer.php' ?>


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
    <?php include 'admin-js.php';?>
 
 <script type="text/javascript">
  function isNumberKey(evt){ 
    var charCode = (evt.which) ? evt.which : evt.keyCode
        if (charCode != 46 && charCode > 31 && (charCode < 48 || charCode > 57))
        return false;
    return true;
}
function myFunction2() {

  var x = document.getElementById("Password");
  if (x.type === "password") {
    x.type = "text";
      $('.show2').html('<i class="fa fa-eye-slash" aria-hidden="true"></i>');
  } else {
    x.type = "password";
      $('.show2').html('<i class="fa fa-eye" aria-hidden="true"></i>');
  }
}
  function error_toast(){
    var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
   $.growl.error({
      title:    'Error',
      message:  'Email Id / Phone No Already Exists',
      location: isRtl ? 'tl' : 'tr'
    });
  }
    function success_toast(){
    var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
   $.growl.success({
      title:    'Success',
      message:  'Saved Successfully...',
      location: isRtl ? 'tl' : 'tr'
    });
  }

  function getBatch(val){
    var action = "getBatch";
    $.ajax({
    url:"ajax_files/ajax_dropdown.php",
    method:"POST",
    data : {action:action,id:val},
    success:function(data)
    {
      $('#BatchId').html(data);
    }
    });
  }
  
    function showProdImages(pid){
  var action = "showProdImages";
    $.ajax({
    url:"ajax_files/ajax_employees.php",
    method:"POST",
    data : {action:action,id:pid},
    success:function(data)
    {
      $('#show_photo3').html(data);
    }
    });
}

function delete_photo2(id,pid){
  if(confirm("Are you sure you want to delete Photo?"))  
           {  
             var action = "deletePhoto3";
            
             var Photo = $('#OldMulImage'+id).val();
             $.ajax({
    url:"ajax_files/ajax_employees.php",
    method:"POST",
    data : {action:action,id:id,pid:pid,Photo:Photo},
    success:function(data)
    {
      
      $('#OldMulImage'+id).val('');
      showProdImages(pid);
      var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
   $.growl.success({
      title:    'Success',
      message:  data,
      location: isRtl ? 'tl' : 'tr'
    });

    }
    });
           }
}
   $(document).ready(function(){
   

$(document).on("click", "#delete_photo", function(event){
event.preventDefault();  
if(confirm("Are you sure you want to delete Profile Photo?"))  
           {  
             var action = "deletePhoto";
             var id = $('#userid').val();
             var Photo = $('#OldPhoto').val();
             $.ajax({
    url:"ajax_files/ajax_employees.php",
    method:"POST",
    data : {action:action,id:id,Photo:Photo},
    success:function(data)
    {

      $('#show_photo').hide();
      var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
   $.growl.success({
      title:    'Success',
      message:  data,
      location: isRtl ? 'tl' : 'tr'
    });

    }
    });
           }

   });

$(document).on("click", "#delete_photo2", function(event){
event.preventDefault();  
if(confirm("Are you sure you want to delete Document?"))  
           {  
             var action = "deleteDoc";
             var id = $('#userid').val();
             var Photo = $('#OldFile').val();
             $.ajax({
    url:"ajax_files/ajax_employees.php",
    method:"POST",
    data : {action:action,id:id,Photo:Photo},
    success:function(data)
    {

      $('#show_photo2').hide();
      var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
   $.growl.success({
      title:    'Success',
      message:  data,
      location: isRtl ? 'tl' : 'tr'
    });

    }
    });
           }

   });

$(document).on("click", "#delete_photo4", function(event){
event.preventDefault();  
if(confirm("Are you sure you want to delete Profile Cover Photo?"))  
           {  
             var action = "deletePhoto4";
             var id = $('#userid').val();
             var Photo = $('#OldPhoto3').val();
             $.ajax({
    url:"ajax_files/ajax_employees.php",
    method:"POST",
    data : {action:action,id:id,Photo:Photo},
    success:function(data)
    {

      $('#show_photo4').hide();
      var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
   $.growl.success({
      title:    'Success',
      message:  data,
      location: isRtl ? 'tl' : 'tr'
    });

    }
    });
           }

   });
   $(document).on("change", "#CountryId", function(event){
  var val = this.value;
   var action = "getState";
    $.ajax({
    url:"ajax_files/ajax_jobs.php",
    method:"POST",
    data : {action:action,id:val},
    success:function(data)
    {
      $('#StateId').html(data);
    }
    });

 });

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

      

         /*$(document).on("change", "#CatId", function(event){
  var val = this.value;
   var action = "getSkills";
    $.ajax({
    url:"ajax_files/ajax_jobs.php",
    method:"POST",
    data : {action:action,id:val}, 
    success:function(data)
    {
      $('#SkillId').html(data);
    }
    });

 });*/


           

});
</script>
</body>

</html>