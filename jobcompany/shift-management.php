<?php include 'header.php' ?> 
  
        <!-- main page content -->
        <div class="main-container container top-20 maha-page">
            <div class="maha-page-header maha-page-header--solo">
                <div>
                    <h1 class="maha-page-title">Shift management</h1>
                    <p class="maha-page-sub">Schedules &amp; change requests</p>
                </div>
            </div>
            <div class="row g-3 maha-list-stack">
                <?php 
                    $sql = "SELECT * FROM tbl_users WHERE CompId='$CompUserId' AND Roll=6";
                    $row = getList($sql);
                    foreach($row as $result){
                        $sql2 = "SELECT * FROM tbl_shift_change_record WHERE UserId='".$result['id']."' AND Status=0 LIMIT 1";
                        $rncnt2 = getRow($sql2);
                        if($rncnt2 > 0){
                            $status = '<span class="maha-status maha-status--pending">Pending</span>';
                        }
                        else{
                            $status = "";
                        }
                ?>
                <div class="col-12 col-md-6 ">
                    <div class="card mb-0 maha-list-card">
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
                                    
                                    <h6><a href="shift-track-record.php?empid=<?php echo $result['id'];?>"><?php echo $result['Fname'];?></a></h6>
                                    <p class="mb-0">
                                    <small class="text-secondary"><?php echo $result['Shift'];?></small><br>
                                    <small class="text-secondary"><?php echo date("h:i a", strtotime(str_replace('-', '/',$result['StartTime']))); ?> To <?php echo date("h:i a", strtotime(str_replace('-', '/',$result['EndTime']))); ?></small><br>
                                    <small><?php echo $status;?></small>
                                    </p>
                                    
                                </div>
                                <div class="col-auto align-self-center ps-0" style="width: 30%;">
                                   <a href="change-shift.php?id=<?php echo $result['id'];?>" class="btn btn-default btn-sm shadow-sm w-100" style="padding: 5px;">Change Shift</a>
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