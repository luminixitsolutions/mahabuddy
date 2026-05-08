<?php include 'header.php' ?> 


        <!-- main page content -->
        <div class="main-container container top-20">
            <!-- Chat list   -->
          <?php 
$id = $_GET['id'];
$sql7 = "SELECT * FROM tbl_users WHERE id='$id'";
$row7 = getRecord($sql7);
?>
            <div class="row">
                <div class="col-12 col-md-6 col-lg-4 mx-auto">
                    <div class="card card-light shadow-sm mb-4">
                        <div class="card-body">
                          <form id="validation-form" method="post" autocomplete="off" action="" enctype="multipart/form-data">
                           

                                <div class="form-floating mb-3" id="showfr">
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
                                    
                                    <label for="select">Company/Franchise Name <span class="text-danger">*</span></label>
                                </div>

                                 <div class="form-floating mb-3">
                                    <input type="text" name="Fname" id="Fname" class="form-control"
                                                placeholder="" value="<?php echo $row7["Fname"]; ?>" required>
                                    <label for="pincode">Employee Name <span class="text-danger">*</span></label>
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
                                    <textarea class="form-control" name="Address" id="Address" placeholder=""><?php echo $row7["Address"]; ?></textarea>
                                    <label for="pincode">Address</label>
                                </div>

                                <div class="form-floating mb-3">
                                    <input type="text" name="Designation" class="form-control"
                                                placeholder="" value="<?php echo $row7["Designation"]; ?>" required>
                                    <label for="pincode">Designation <span class="text-danger">*</span></label>
                                </div>

                                <div class="form-floating mb-3">
                                    <input type="date" name="JoinDate" class="form-control"
                                                placeholder="" value="<?php echo $row7["JoinDate"]; ?>">
                                    <label for="pincode">Date Of Joining</label>
                                </div>

                                <div class="form-floating mb-3">
                                    <input type="text" name="AadharNo" class="form-control"
                                                placeholder="" value="<?php echo $row7["AadharNo"]; ?>">
                                    <label for="pincode">Aadhar Card No</label>
                                </div>

                                <div class="form-floating mb-3">
                                    <input name="PerDaySalary" id="PerDaySalary" class="form-control"
                                                placeholder="" value="<?php echo $row7["PerDaySalary"]; ?>" required>
                                    <label for="pincode">Per Day Salary <span class="text-danger">*</span></label>
                                </div>

                                <div class="form-floating mb-3">
                                     <select class="form-select form-control" id="Shift" name="Shift" required>
                                                <option selected="" disabled="" value="">Select Shift</option>
                                                <option value="Morning" <?php if($row7["Shift"]=='Morning') {?> selected
                                                    <?php } ?>>Morning</option>
                                                <option value="Afternoon" <?php if($row7["Shift"]=='Afternoon') {?> selected
                                                    <?php } ?>>Afternoon</option>
                                                <option value="Night" <?php if($row7["Shift"]=='Night') {?> selected
                                                    <?php } ?>>Night</option>
                                            </select>
                                    
                                    <label for="select">Shift <span class="text-danger">*</span></label>
                                </div>

                                <div class="form-floating mb-3">
                                    <input type="time" name="StartTime" class="form-control"
                                                placeholder="" value="<?php echo $row7["StartTime"]; ?>">
                                    <label for="pincode">Start Time</label>
                                </div>

                                <div class="form-floating mb-3">
                                    <input type="time" name="EndTime" class="form-control"
                                                placeholder="" value="<?php echo $row7["EndTime"]; ?>">
                                    <label for="pincode">End Time</label>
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