<?php include 'headerin.php' ?>

<style>
    select{
        border: 0px;
    }
</style>
        <!-- main page content -->
        <div class="main-container container">
            <!-- balance -->
            <!-- search -->
            


                 <div class="row mb-2">
                <div class="col-12 col-md-6 ">
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="row">
                                
                                <div class="col-auto" style="padding-right: 0px;">
                                    <a href="products.php">
                                    <figure class="avatar avatar-80 rounded-15 border">
                                        <img src="assets/img/categories4.png" alt="" class="w-100">
                                    </figure>
                                    <p style="text-align:center;">Products</p>
                                    </a>
                                </div>

                                <div class="col-auto" style="padding-right: 0px;">
                                    <a href="add-product.php">
                                    <figure class="avatar avatar-80 rounded-15 border">
                                        <img src="assets/img/categories4.png" alt="" class="w-100">
                                    </figure>
                                    <p style="text-align:center;">Add Product</p>
                                    </a>
                                </div>

                                <!-- <div class="col-auto" style="padding-right: 0px;">
                                    <a href="sell-product.php">
                                    <figure class="avatar avatar-80 rounded-15 border">
                                        <img src="assets/img/categories4.png" alt="" class="w-100">
                                    </figure>
                                    <p style="text-align:center;">Sell Product</p>
                                    </a>
                                </div> -->

                                <div class="col-auto" style="padding-right: 0px;">
                                    <a href="view-stocks.php">
                                    <figure class="avatar avatar-80 rounded-15 border">
                                        <img src="assets/img/categories4.png" alt="" class="w-100">
                                    </figure>
                                    <p style="text-align:center;">View Stock</p>
                                </a>
                                </div>

                                
                             </div>
<br>
                            <div class="row">
                                <div class="col-auto" style="padding-right: 0px;">
                                    <a href="add-stock.php">
                                    <figure class="avatar avatar-80 rounded-15 border">
                                        <img src="assets/img/categories4.png" alt="" class="w-100">
                                    </figure>
                                    <p style="text-align:center;">Add Stock</p>
                                    </a>
                                </div>
                                <div class="col-auto" style="padding-right: 0px;">
                                    <a href="stock-report.php">
                                    <figure class="avatar avatar-80 rounded-15 border">
                                        <img src="assets/img/categories4.png" alt="" class="w-100">
                                    </figure>
                                    <p style="text-align:center;">Stock Report</p>
                                    </a>
                                </div>

                               

                                
                                </div>

 





                               
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        
            
            
            <div class="row" style="display:none;">
                <div class="col-12 col-md-6 col-lg-4 mb-3">
                    <div class="card text-center overflow-hidden">
                        <figure class="m-0 p-0 position-absolute top-0 start-0 w-100 h-100 coverimg">
                            <img src="assets/img/image1.png" alt="">
                        </figure>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="card text-center shadow-sm">
                                        <div class="card-body">
                                            <div
                                                class="avatar avatar-110 rounded-circle shadow-danger shadow-sm p-1 mb-3">
                                                <div id="circlesaving"></div>
                                            </div>
                                            <p class="text-secondary size-10 mb-0">Dream Car</p>
                                            <p>15402k<span class="text-secondary size-10"> Saving</span></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-4">
                    <div class="card text-center overflow-hidden">
                        <figure class="m-0 p-0 position-absolute top-0 start-0 w-100 h-100 coverimg">
                            <img src="assets/img/image4.jpg" alt="">
                        </figure>
                        <div class="card-body">
                            <div class="row justify-content-end">
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="card text-center shadow-sm">
                                        <div class="card-body">
                                            <div
                                                class="avatar avatar-110 rounded-circle shadow-warning shadow-sm p-1 mb-3">
                                                <div id="circlesaving2"></div>
                                            </div>
                                            <p class="text-secondary size-10 mb-0">Dream Home</p>
                                            <p>55402k<span class="text-secondary size-10"> Saving</span></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            

            


    </main>
    <!-- Page ends-->

    <!-- Footer -->
    <?php include 'footer.php';?>
    <!-- Footer ends-->

    <!-- filter menu -->
   <?php include 'inc-home-filter.php';?>

    <!-- filter menu ends-->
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

</body>

</html>