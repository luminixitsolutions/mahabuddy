<?php include 'headerin.php' ?>

<style>
    select{
        border: 0px;
    }
</style>
        <!-- main page content -->
        <div class="main-container container top-20 maha-page">
            <div class="maha-page-header maha-page-header--solo">
                <div>
                    <h1 class="maha-page-title">Inventory</h1>
                    <p class="maha-page-sub">Products, stock &amp; reports</p>
                </div>
            </div>
            <div class="maha-inv-wrap">
                <div class="maha-inv-grid">
                    <a href="products.php" class="maha-inv-tile">
                        <span class="maha-inv-ic"><i class="bi bi-grid-3x3-gap-fill" aria-hidden="true"></i></span>
                        <span>Products</span>
                    </a>
                    <a href="add-product.php" class="maha-inv-tile">
                        <span class="maha-inv-ic maha-inv-ic--indigo"><i class="bi bi-plus-square-fill" aria-hidden="true"></i></span>
                        <span>Add product</span>
                    </a>
                    <a href="view-stocks.php" class="maha-inv-tile">
                        <span class="maha-inv-ic maha-inv-ic--slate"><i class="bi bi-box-seam" aria-hidden="true"></i></span>
                        <span>View stock</span>
                    </a>
                    <a href="add-stock.php" class="maha-inv-tile">
                        <span class="maha-inv-ic maha-inv-ic--amber"><i class="bi bi-plus-lg" aria-hidden="true"></i></span>
                        <span>Add stock</span>
                    </a>
                    <a href="stock-report.php" class="maha-inv-tile">
                        <span class="maha-inv-ic maha-inv-ic--indigo"><i class="bi bi-graph-up" aria-hidden="true"></i></span>
                        <span>Stock report</span>
                    </a>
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