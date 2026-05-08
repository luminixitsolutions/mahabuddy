<?php include 'header.php' ?> 
  
        <!-- main page content -->
        <div class="main-container container top-20 maha-page">
            <div class="maha-page-header maha-page-header--solo">
                <div>
                    <h1 class="maha-page-title">Leave management</h1>
                    <p class="maha-page-sub">Requests &amp; approvals</p>
                </div>
            </div>
            <div class="row g-3 maha-list-stack">
                <?php 
                    $sql = "SELECT tl.*,tu.Fname FROM tbl_leaves tl 
                            INNER JOIN tbl_users tu ON tl.UserId=tu.id WHERE tl.CompId='$CompUserId'";
                    $row = getList($sql);
                    foreach($row as $result){
                        if($result['Status'] == 0){
                            $Status = '<span class="maha-status maha-status--pending">Pending</span>';
                        }
                        else if($result['Status'] == 1){
                            $Status = '<span class="maha-status maha-status--ok">Approved</span>';
                        }
                        else{
                            $Status = '<span class="maha-status maha-status--bad">Rejected</span>';
                        }
                ?>
                <div class="col-12 col-md-6 ">
                    <div class="card mb-0 maha-list-card">
                        <div class="card-body">
                            <div class="row">
                                <!-- <div class="col-auto">
                                    <figure class="avatar avatar-60 rounded-15 border">
                                        <?php if($result['Photo']==''){?>
                                        <img src="user_icon.jpeg" alt="" class="w-100">
                                        <?php } else {?>
                                         <img src="../uploads/<?php echo $result['Photo'];?>" alt="" class="w-100">   
                                        <?php } ?>
                                    </figure>
                                </div> -->
                                <div class="col align-self-center">
                                    <a href="add-leave.php?id=<?php echo $result['id'];?>">
                                    <h6><?php echo $result['Fname'];?></h6>
                                    <p class="mb-0">
                                    <small class="text-secondary"><?php echo $result['Subjects'];?></small><br>
                                    <small class="text-secondary"><?php echo date("d/m/Y", strtotime(str_replace('-', '/',$result['StartDate']))); ?> To <?php echo date("d/m/Y", strtotime(str_replace('-', '/',$result['EndDate']))); ?></small>
                                    </p>
                                    </a>
                                </div>
                                <div class="col-auto align-self-center ps-0">
                                    <?php echo $Status;?>
                                 <!--   <a href="add-leave.php?id=<?php echo $result['id'];?>"> Edit</a>&nbsp;&nbsp;
                                    <a href="#"> Delete</a> -->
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