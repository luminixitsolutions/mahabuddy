<?php include 'header.php' ?> 
  
        <!-- main page content -->
        <div class="main-container container top-20">
            <!-- Chat list   -->
        
            <div class="row">
                <?php 
                    $sql = "SELECT tu.Photo,tu.Fname,tsc.Status,tsc.Shift,tsc.ShiftDate,tsc.StartTime,tsc.EndTime,tsc.ShiftDate FROM tbl_shift_change_record tsc INNER JOIN tbl_users tu ON tu.id=tsc.UserId WHERE tsc.UserId='".$_REQUEST['empid']."'";
                    $row = getList($sql);
                    foreach($row as $result){
                        if($result['Status'] == 0){
                            $status = "<span style='color:red;'>Pending</span>";
                        }
                        else if($result['Status'] == 1){
                            $status = "<span style='color:green;'>Approved</span>";
                        }
                        else{
                            $status = "<span style='color:red;'>Reject</span>";
                        }
                ?>
                <div class="col-12 col-md-6 ">
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-auto">
                                    <figure class="avatar avatar-60 rounded-15 border">
                                        <?php if($result['Photo']==''){?>
                                        <img src="user_icon.jpeg" alt="" class="w-100">
                                        <?php } else {?>
                                         <img src="../uploads/<?php echo $result['Photo'];?>" alt="" class="w-100">   
                                        <?php } ?>
                                    </figure>
                                </div>
                                <div class="col align-self-center">
                                    
                                    <h6><?php echo $result['Fname'];?></h6>
                                    <p class="mb-0">
                                    <small class="text-secondary"><?php echo $result['Shift'];?></small><br>
                                    <small class="text-secondary"><?php echo date("d/m/Y", strtotime(str_replace('-', '/',$result['ShiftDate']))); ?></small><br>
                                    <small class="text-secondary"><?php echo date("h:i a", strtotime(str_replace('-', '/',$result['StartTime']))); ?> To <?php echo date("h:i a", strtotime(str_replace('-', '/',$result['EndTime']))); ?></small>
                                    </p>
                                    
                                </div>
                                <div class="col-auto align-self-center ps-0">
                                    <?php echo $status;?>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            <?php } ?>
                

                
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

</body>

</html>