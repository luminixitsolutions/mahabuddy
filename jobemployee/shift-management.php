<?php include 'header.php' ?> 
  
        <!-- main page content -->
        <div class="main-container container top-20 maha-page">
            <div class="maha-page-header maha-page-header--solo">
                <div>
                    <h1 class="maha-page-title">Shift</h1>
                    <p class="maha-page-sub">Your schedule &amp; change requests</p>
                </div>
            </div>
            <div class="row g-3 maha-list-stack">
                <?php 
                    $sql = "SELECT * FROM tbl_users WHERE id='$userid' AND Roll=6";
                    $row = getList($sql);
                    foreach($row as $result){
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
                                    
                                    <h6><?php echo $result['Fname'];?></h6>
                                    <p class="mb-0">
                                    <small class="text-secondary"><?php echo $result['Shift'];?></small><br>
                                    <small class="text-secondary"><?php echo date("h:i a", strtotime(str_replace('-', '/',$result['StartTime']))); ?> To <?php echo date("h:i a", strtotime(str_replace('-', '/',$result['EndTime']))); ?></small>
                                    </p>
                                    
                                </div>
                                <!--<div class="col-auto align-self-center ps-0" style="width: 30%;">
                                   <a href="change-shift.php?id=<?php echo $result['id'];?>" class="btn btn-default btn-sm shadow-sm w-100" style="padding: 5px;">Change Shift</a>
                                </div>-->
                            </div>

                        </div>
                    </div>
                </div>
            <?php } ?>
                
<?php 
 $sql2 = "SELECT * FROM tbl_shift_change_record WHERE UserId='$userid' AND Status=0 LIMIT 1";
  $rncnt2 = getRow($sql2);
  $row2 = getRecord($sql2);
  $Shift = $row2['Shift'];
  $StartTime = $row2['StartTime'];
  $EndTime = $row2['EndTime'];
  
if($_GET['action'] == 'change'){
    $Status = $_GET['status'];
    $id = $_GET['id'];
    $sql = "UPDATE tbl_shift_change_record SET Status='$Status' WHERE id='$id'";
    $conn->query($sql);
    if($Status == 1){
        $sql = "UPDATE tbl_users SET Shift='$Shift',StartTime='$StartTime',EndTime='$EndTime' WHERE id='$userid'";
        $conn->query($sql);
    }
    echo "<script>window.location.href='shift-management.php';</script>";
    
}
if($rncnt2 > 0){

                        ?>
 <div class="col-12 col-md-6 text-center">
                    <div class="card mb-0 maha-list-card">
                        <div class="card-body">
                            <div class="row">
                                
                                <div class="col align-self-center">
                                    
                                    <h6>New Shift Change Request</h6>
                                    <p class="mb-0">
                                    <small class="text-secondary"><?php echo $row2['Shift'];?></small><br>
                                    <small class="text-secondary"><?php echo date("h:i a", strtotime(str_replace('-', '/',$row2['StartTime']))); ?> To <?php echo date("h:i a", strtotime(str_replace('-', '/',$row2['EndTime']))); ?></small>
                                    </p><br>
                                     <div class="row mb-1">
                                        <div class="col-6" >
                                        <a href="shift-management.php?id=<?php echo $row2['id'];?>&status=1&action=change" class="btn btn-success btn-sm shadow-sm w-100" style="padding: 5px;color:white">Accept</a>
                                        </div>

                                        <div class="col-6" style="padding:0px;">
                                        <a href="shift-management.php?id=<?php echo $row2['id'];?>&status=2&action=change" class="btn btn-default btn-sm shadow-sm w-100" style="padding: 5px;">Reject</a>
                                         </div>
                                          </div>
                                   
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