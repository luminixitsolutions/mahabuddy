<?php include 'header.php'; ?> 
   
        <!-- main page content -->
        <div class="main-container container top-20 maha-page maha-page--form">
          <?php 
$id = isset($_GET['id']) ? trim($_GET['id']) : '';
$row7 = array('UserId' => $userid, 'Reason' => '', 'StartDate' => '', 'EndDate' => '');
if ($id !== '') {
    $sql7 = "SELECT * FROM tbl_leaves WHERE id='$id' AND UserId='$userid'";
    $tmp = getRecord($sql7);
    if (!empty($tmp) && isset($tmp['id'])) {
        $row7 = $tmp;
    }
}
$is_edit = ($id !== '' && !empty($row7['id']));
?>
            <div class="maha-page-header maha-page-header--solo">
                <div>
                    <h1 class="maha-page-title">Leave request</h1>
                    <p class="maha-page-sub"><?php echo $is_edit ? 'Update your dates or reason' : 'Pick dates and describe your leave'; ?></p>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-md-6 col-lg-5 mx-auto">
                    <div class="card maha-form-card mb-4">
                        <div class="card-body">
                          <form id="validation-form" method="post" autocomplete="off" action="" enctype="multipart/form-data">
                                 <div class="form-floating mb-3">
                                     <select class="form-select form-control" id="UserId" name="UserId" required>
    <?php 
      $sql = "SELECT * FROM tbl_users WHERE id='$userid' AND Roll=6";
                    $row = getList($sql);
                    foreach($row as $result){
    ?>
      <option <?php if(isset($row7['UserId']) && $row7['UserId']==$result['id']){ ?> selected <?php } ?> value="<?php echo $result['id']; ?>"><?php echo $result['Fname']; ?></option>
    <?php } ?>
</select>
                                    
                                    <label for="UserId">Employee <span class="text-danger">*</span></label>
                                </div>

                                <div class="form-floating mb-3">
                                    <textarea name="Reason" id="Reason" class="form-control"
                                                placeholder="" style="min-height: 7rem;" required><?php echo htmlspecialchars($row7['Reason'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                                    <label for="Reason">Leave Reason <span class="text-danger">*</span></label>
                                </div>

                               
                            
                                <div class="form-floating mb-3">
                                    <input type="date" name="StartDate" id="StartDate" class="form-control"
                                                placeholder="" value="<?php echo htmlspecialchars($row7['StartDate'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                                    <label for="StartDate">From Date</label>
                                </div>

                                <div class="form-floating mb-3">
                                    <input type="date" name="EndDate" id="EndDate" class="form-control"
                                                placeholder="" value="<?php echo htmlspecialchars($row7['EndDate'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                                    <label for="EndDate">To Date</label>
                                </div>
                               

                                 <input type="hidden" name="action" id="action" value="LeaveReq">
                                 <input type="hidden" name="id" id="id" value="<?php echo htmlspecialchars($id, ENT_QUOTES, 'UTF-8'); ?>"/> 
                           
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
                        window.location.href="leave-management.php";
                    }, 2000); 
                    }
                    else{
                     toastr.error('Request Not Sent Try Again!!!', 'Error', {timeOut: 1000});
                    }
                 
                      $('#submit').attr('disabled',false);
                       $('#submit').text('Submit');
                       
                }  
           })  


  });
         });
    </script>
</body>

</html>
