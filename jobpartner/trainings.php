<?php include 'header.php' ?> 
  
        <!-- main page content -->
        <div class="main-container container top-20">
            <!-- Chat list   -->
        <div class="col" style="width: 40%;float: right;">
                    <a href="add-training.php" class="btn btn-default btn-lg shadow-sm w-100" style="padding: 5px;">Add New</a>
                </div><br><br>
            <div class="row">
                <?php 
                    $sql = "SELECT * FROM tbl_training WHERE CompId='$userid'";
                    $row = getList($sql);
                    foreach($row as $result){
                ?>
                <div class="col-lg-12">
                     <?php echo $result['VideoLink'];?>
                    
                </div>
            <?php } ?>
                
                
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

</body>

</html>