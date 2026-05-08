<?php include 'header.php'; ?> 
   
        <!-- main page content -->
        <div class="main-container container top-20 maha-page maha-page--form">
          <?php 
$id = $_GET['id'];
$sql7 = "SELECT * FROM tbl_leaves WHERE id='$id'";
$row7 = getRecord($sql7);
?>
            <div class="maha-page-header maha-page-header--solo">
                <div>
                    <h1 class="maha-page-title">Leave request</h1>
                    <p class="maha-page-sub">Review &amp; update status</p>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-md-6 col-lg-5 mx-auto">
                    <div class="card maha-form-card mb-4">
                        <div class="card-body">
                          <form id="validation-form" method="post" autocomplete="off" action="" enctype="multipart/form-data">
                                 <div class="form-floating mb-3">
                                     <select class="form-select form-control" id="UserId" name="UserId" required>
                                              <!--  <option selected="" disabled ="">Select Employee</option> -->
    <?php 
      $sql = "SELECT * FROM tbl_users WHERE CompId='$CompUserId' AND Roll=6 AND id='".$row7['UserId']."'";
                    $row = getList($sql);
                    foreach($row as $result){
    ?>
      <option <?php if($row7['UserId']==$result['id']){ ?> selected <?php } ?> value="<?php echo $result['id']; ?>"><?php echo $result['Fname']; ?></option>
    <?php } ?>
</select>
                                    
                                    <label for="select">Employee <span class="text-danger">*</span></label>
                                </div>

 <div class="form-floating mb-3">
                                    <input type="text" name="Subjects" class="form-control"
                                                placeholder="" value="<?php echo $row7["Subjects"]; ?>" readonly>
                                    <label for="pincode">Subject</label>
                                </div>

                                <div class="form-floating mb-3">
                                    <textarea name="Reason" id="Reason" class="form-control"
                                                placeholder="" readonly><?php echo $row7['Reason'];?></textarea>
                                    <label for="pincode">Leave Reason <span class="text-danger">*</span></label>
                                </div>

                               
                            
                                <div class="form-floating mb-3">
                                    <input type="date" name="StartDate" class="form-control"
                                                placeholder="" value="<?php echo $row7["StartDate"]; ?>" required>
                                    <label for="pincode">From Date</label>
                                </div>

                                <div class="form-floating mb-3">
                                    <input type="date" name="EndDate" class="form-control"
                                                placeholder="" value="<?php echo $row7["EndDate"]; ?>" required>
                                    <label for="pincode">To Date</label>
                                </div>
                               
                                 <div class="form-floating mb-3">
                                     <select class="form-select form-control" id="Status" name="Status" required>
                                                <option selected="" disabled="" value="">Select Status</option>
                                                <option value="0" <?php if($row7["Status"]=='0') {?> selected
                                                    <?php } ?>>Pending</option>
                                                <option value="1" <?php if($row7["Status"]=='1') {?> selected
                                                    <?php } ?>>Approved</option>
                                                <option value="2" <?php if($row7["Status"]=='2') {?> selected
                                                    <?php } ?>>Reject</option>
                                            </select>
                                    
                                    <label for="select">Shift <span class="text-danger">*</span></label>
                                </div>

                                 <input type="hidden" name="action" id="action" value="LeaveReq">
                                 <input type="hidden" name="id" id="id" value="<?php echo $_GET['id'];?>"/> 
                           
                            <div class="d-grid">
                                <button type="submit" id="submit" class="btn btn-lg btn-default shadow-sm">Submit</button></div>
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
                      
                      toastr.success('Leave Request Sent Successfully', 'Success', {timeOut: 1000});
                       setTimeout(function(){  
                        window.location.href="shift-management.php";
                    }, 2000); 
                    }
                    else{
                     toastr.error('Request Not Sent Try Again!!!', 'Error', {timeOut: 1000});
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