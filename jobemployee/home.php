<?php include 'headerin.php' ?>

<style>
    select{
        border: 0px;
    }
    /* Home menu: unified icon tiles (same as jobcompany) */
    .maha-grid-link {
        display: block;
        text-decoration: none;
        color: inherit;
        padding: 6px 2px 10px;
    }
    .maha-grid-link:active .maha-home-icon {
        transform: scale(0.96);
    }
    .maha-home-icon {
        width: 56px;
        height: 56px;
        margin: 0 auto;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.45rem;
        color: #fff;
        box-shadow: 0 6px 16px rgba(13, 148, 136, 0.22);
        background: linear-gradient(145deg, #14b8a6 0%, #0d9488 55%, #0f766e 100%);
        transition: transform 0.15s ease;
    }
    .maha-home-icon--slate {
        background: linear-gradient(145deg, #64748b 0%, #475569 100%);
        box-shadow: 0 6px 16px rgba(71, 85, 105, 0.2);
    }
    .maha-home-icon--indigo {
        background: linear-gradient(145deg, #6366f1 0%, #4f46e5 100%);
        box-shadow: 0 6px 16px rgba(79, 70, 229, 0.22);
    }
    .maha-home-icon--blue {
        background: linear-gradient(145deg, #3b82f6 0%, #2563eb 100%);
        box-shadow: 0 6px 16px rgba(37, 99, 235, 0.2);
    }
    .maha-home-icon--cyan {
        background: linear-gradient(145deg, #06b6d4 0%, #0891b2 100%);
        box-shadow: 0 6px 16px rgba(8, 145, 178, 0.2);
    }
    .maha-home-icon--emerald {
        background: linear-gradient(145deg, #10b981 0%, #059669 100%);
        box-shadow: 0 6px 16px rgba(5, 150, 105, 0.2);
    }
    .maha-home-icon--amber {
        background: linear-gradient(145deg, #fbbf24 0%, #d97706 100%);
        box-shadow: 0 6px 16px rgba(217, 119, 6, 0.25);
        color: #fff;
    }
    .maha-home-icon--rose {
        background: linear-gradient(145deg, #fb7185 0%, #e11d48 100%);
        box-shadow: 0 6px 16px rgba(225, 29, 72, 0.2);
    }
    .maha-grid-label {
        text-align: center;
        font-size: 12px;
        font-weight: 600;
        margin: 8px 0 0;
        padding: 0 2px;
        color: #334155;
        line-height: 1.25;
    }
</style>
        <!-- main page content -->
        <div class="main-container container">
            <!-- balance -->
            <!-- search -->

                 <div class="row mb-2 g-0">
                <div class="col-12 col-md-6 ">
                    <div class=" mb-3">
                        <div class="">
                            <div class="row">
                                <div class="col-4 px-1 text-center">
                                    <a href="attendance.php" class="maha-grid-link">
                                        <div class="maha-home-icon maha-home-icon--emerald"><i class="bi bi-calendar-check" aria-hidden="true"></i></div>
                                        <p class="maha-grid-label">Attendance</p>
                                    </a>
                                </div>
                                <div class="col-4 px-1 text-center">
                                    <a href="shift-management.php" class="maha-grid-link">
                                        <div class="maha-home-icon"><i class="bi bi-clock-history" aria-hidden="true"></i></div>
                                        <p class="maha-grid-label">Shift</p>
                                    </a>
                                </div>
                                <div class="col-4 px-1 text-center">
                                    <a href="leave-management.php" class="maha-grid-link">
                                        <div class="maha-home-icon maha-home-icon--rose"><i class="bi bi-calendar-x-fill" aria-hidden="true"></i></div>
                                        <p class="maha-grid-label">Leave</p>
                                    </a>
                                </div>
                                <div class="col-4 px-1 text-center">
                                    <a href="track-employee.php" class="maha-grid-link">
                                        <div class="maha-home-icon maha-home-icon--blue"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i></div>
                                        <p class="maha-grid-label">My Location</p>
                                    </a>
                                </div>
                                <div class="col-4 px-1 text-center">
                                    <a href="payroll.php" class="maha-grid-link">
                                        <div class="maha-home-icon maha-home-icon--amber"><i class="bi bi-wallet2" aria-hidden="true"></i></div>
                                        <p class="maha-grid-label">Payroll</p>
                                    </a>
                                </div>
                                <div class="col-4 px-1 text-center">
                                    <a href="trainings.php" class="maha-grid-link">
                                        <div class="maha-home-icon maha-home-icon--indigo"><i class="bi bi-easel-fill" aria-hidden="true"></i></div>
                                        <p class="maha-grid-label">Training</p>
                                    </a>
                                </div>
                                <div class="col-4 px-1 text-center">
                                    <a href="employee-documents.php" class="maha-grid-link">
                                        <div class="maha-home-icon maha-home-icon--slate"><i class="bi bi-folder2-open" aria-hidden="true"></i></div>
                                        <p class="maha-grid-label">My Documents</p>
                                    </a>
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
