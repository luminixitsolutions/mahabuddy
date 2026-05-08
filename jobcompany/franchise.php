<?php include 'header.php' ?> 
    



        <!-- main page content -->
        <div class="main-container container top-20 maha-page">
            <div class="maha-page-header">
                <div>
                    <h1 class="maha-page-title">Franchise</h1>
                    <p class="maha-page-sub">Partner outlets</p>
                </div>
                <a href="add-franchise.php" class="btn btn-default maha-btn-add shadow-sm"><i class="bi bi-plus-lg"></i> Add</a>
            </div>
            <div class="row g-3 maha-list-stack">
                <?php 
                    $sql = "SELECT * FROM tbl_users WHERE CompId='$CompUserId' AND Roll=4";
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
                                    
                                    <h6><?php echo $result['CompName'];?></h6>
                                    <p class="mb-0">
                                    
                                    <small class="text-secondary"><?php echo $result['Phone'];?></small><br>
                                    <small class="text-secondary"><?php echo $result['Address'];?></small>
                                    </p>
                                    
                                </div>
                                <div class="col-auto align-self-center ps-0 maha-actions">
                                   <a href="add-franchise.php?id=<?php echo $result['id'];?>" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <a href="#" title="Delete"><i class="bi bi-trash"></i></a>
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