<?php include 'header.php' ?> 


        <!-- main page content -->
        <div class="main-container container top-20 maha-page maha-page--form">
          <?php 
$id = $_GET['id'];
$sql7 = "SELECT * FROM tbl_users WHERE id='$id'";
$row7 = getRecord($sql7);
?>
            <div class="maha-page-header maha-page-header--solo">
                <div>
                    <h1 class="maha-page-title"><?php echo $id ? 'Edit franchise' : 'Add franchise'; ?></h1>
                    <p class="maha-page-sub">Business &amp; contact info</p>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-md-6 col-lg-5 mx-auto">
                    <div class="card maha-form-card mb-4">
                        <div class="card-body">
                          <form id="validation-form" method="post" autocomplete="off" action="" enctype="multipart/form-data">

 <div class="form-floating mb-3">
                                     <select class="form-select form-control" id="CompId" name="CompId" required>
                                              

 <?php 
      echo $q = "select id,CompName from tbl_users WHERE Status=1 AND Roll='3' AND id='$CompUserId'";
      $r = getList($q);
      foreach($r as $rw)
      {
    ?>
      <option <?php if($row7['CompId']==$rw['id']) { ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['CompName']; ?></option>
    <?php } ?>
                                            </select>
                                    
                                    <label for="select">Company Name <span class="text-danger">*</span></label>
                                </div>

                          
                                 <div class="form-floating mb-3">
                                    <input type="text" name="CompName" id="CompName" class="form-control"
                                                placeholder="" value="<?php echo $row7["CompName"]; ?>" required>
                                    <label for="pincode">Franchise Name <span class="text-danger">*</span></label>
                                </div>

                                <div class="form-floating mb-3">
                                    <input type="text" name="Phone" id="Phone" class="form-control"
                                                placeholder="" value="<?php echo $row7["Phone"]; ?>" required>
                                    <label for="pincode">Mobile No <span class="text-danger">*</span></label>
                                </div>

                                <div class="form-floating mb-3">
                                    <input type="email" name="EmailId" id="EmailId" class="form-control"
                                                placeholder="" value="<?php echo $row7["EmailId"]; ?>">
                                    <label for="pincode">Email Id</label>
                                </div>

                                <div class="form-floating mb-3">
    <select class="form-select form-control" name="CountryId" id="CountryId">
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
 <label for="select">Country</label>
  </div>

  <div class="form-floating mb-3">
<select class="form-select form-control" id="StateId" name="StateId">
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
 <label for="select">State</label>
  </div>
<div class="form-floating mb-3">
<select class="form-select form-control" id="CityId" name="CityId">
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
 <label for="select">City/District</label>
  </div>

  <div class="form-floating mb-3">
<input type="text" name="Pincode" class="form-control" placeholder="Pincode No" value="<?php echo $row7["Pincode"]; ?>" autocomplete="off">
  <label for="pincode">Pincode No</label>
</div>

                                <div class="form-floating mb-3">
                                    <textarea class="form-control" name="Address" id="Address" placeholder=""><?php echo $row7["Address"]; ?></textarea>
                                    <label for="pincode">Address</label>
                                </div>

                                <div class="form-floating mb-3">
                                    <input type="text" name="Website" class="form-control"
                                                placeholder="" value="<?php echo $row7["Website"]; ?>" >
                                    <label for="pincode">Website </label>
                                </div>

                                <div class="form-floating mb-3">
                                    <textarea class="form-control" name="ShortDetails" id="ShortDetails" placeholder=""><?php echo $row7["ShortDetails"]; ?></textarea>
                                    <label for="pincode">Short Details</label>
                                </div>

                                
                                <div class="form-floating mb-3">
                                     <select class="form-select form-control" id="Status" name="Status" required>
                                                <option selected="" disabled="" value="">Select Status</option>
                                                <option value="1" <?php if($row7["Status"]=='1') {?> selected
                                                    <?php } ?>>Active</option>
                                                <option value="0" <?php if($row7["Status"]=='0') {?> selected
                                                    <?php } ?>>Inctive</option>
                                            </select>
                                    
                                    <label for="select2">Status <span class="text-danger">*</span></label>
                                </div>

                                 <input type="hidden" name="action" id="action" value="Register">
                                 <input type="hidden" name="id" id="id" value="<?php echo $_GET['id'];?>"/> 
                           
                            <div class="d-grid">
                                <button type="submit" id="submit" class="btn btn-lg btn-default shadow-sm">Save</button></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!-- main page content ends -->

    </main>
    <!-- Page ends-->
  <?php include 'footer.php';?>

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

    <script>
        $(document).ready(function() {
         $('#validation-form').on('submit', function(e){
      e.preventDefault();    
         $.ajax({  
                url :"ajax_files/ajax_franchise.php",  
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
                      
                      toastr.success('Franchise Record Saved Successfully', 'Success', {timeOut: 1000});
                       setTimeout(function(){  
                        window.location.href="franchise.php";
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


         $(document).on("change", "#CountryId", function(event){
  var val = this.value;
   var action = "getState";
    $.ajax({
    url:"ajax_files/ajax_dropdowns.php",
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
});
    </script>
</body>

</html>