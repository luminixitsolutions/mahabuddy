<?php include 'headerin.php' ?>

<style>
    select{
        border: 0px;
    }
    /* Home menu: unified icon tiles */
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
    .maha-home-icon--chef {
        background: linear-gradient(145deg, #f97316 0%, #ea580c 50%, #c2410c 100%);
        box-shadow: 0 6px 16px rgba(234, 88, 12, 0.28);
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
    .maha-home-icon--violet {
        background: linear-gradient(145deg, #a78bfa 0%, #7c3aed 100%);
        box-shadow: 0 6px 16px rgba(124, 58, 237, 0.22);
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
            

 <div class="text-center" style="background-color:#fff;">
            
            <script type="text/javascript" src="assets/slider/jquery-1.9.1.min.js"></script>
            <script type="text/javascript" src="assets/slider/jssor.core.js"></script>
    <script type="text/javascript" src="assets/slider/jssor.utils.js"></script>
    <script type="text/javascript" src="assets/slider/jssor.slider.js"></script>
    <script>

        jQuery(document).ready(function ($) {

            var _SlideshowTransitions = [
            //Fade
            { $Duration: 500, $Opacity: 2 }
            ];

            var options = {
                $AutoPlay: true,                                    //[Optional] Whether to auto play, to enable slideshow, this option must be set to true, default value is false
                $AutoPlaySteps: 1,                                  //[Optional] Steps to go for each navigation request (this options applys only when slideshow disabled), the default value is 1
                $AutoPlayInterval: 500,                            //[Optional] Interval (in milliseconds) to go for next slide since the previous stopped if the slider is auto playing, default value is 3000
                $PauseOnHover: 1,                               //[Optional] Whether to pause when mouse over if a slider is auto playing, 0 no pause, 1 pause for desktop, 2 pause for touch device, 3 pause for desktop and touch device, default value is 1

                $ArrowKeyNavigation: true,   			            //[Optional] Allows keyboard (arrow key) navigation or not, default value is false
                $SlideDuration: 100,                                //[Optional] Specifies default duration (swipe) for slide in milliseconds, default value is 500
                $MinDragOffsetToSlide: 20,                          //[Optional] Minimum drag offset to trigger slide , default value is 20
                //$SlideWidth: 600,                                 //[Optional] Width of every slide in pixels, default value is width of 'slides' container
                //$SlideHeight: 300,                                //[Optional] Height of every slide in pixels, default value is height of 'slides' container
                $SlideSpacing: 0, 					                //[Optional] Space between each slide in pixels, default value is 0
                $DisplayPieces: 1,                                  //[Optional] Number of pieces to display (the slideshow would be disabled if the value is set to greater than 1), the default value is 1
                $ParkingPosition: 0,                                //[Optional] The offset position to park slide (this options applys only when slideshow disabled), default value is 0.
                $UISearchMode: 1,                                   //[Optional] The way (0 parellel, 1 recursive, default value is 1) to search UI components (slides container, loading screen, navigator container, arrow navigator container, thumbnail navigator container etc).
                $PlayOrientation: 1,                                //[Optional] Orientation to play slide (for auto play, navigation), 1 horizental, 2 vertical, 5 horizental reverse, 6 vertical reverse, default value is 1
                $DragOrientation: 3,                                //[Optional] Orientation to drag slide, 0 no drag, 1 horizental, 2 vertical, 3 either, default value is 1 (Note that the $DragOrientation should be the same as $PlayOrientation when $DisplayPieces is greater than 1, or parking position is not 0)

                $SlideshowOptions: {                                //[Optional] Options to specify and enable slideshow or not
                    $Class: $JssorSlideshowRunner$,                 //[Required] Class to create instance of slideshow
                    $Transitions: _SlideshowTransitions,            //[Required] An array of slideshow transitions to play slideshow
                    $TransitionsOrder: 1,                           //[Optional] The way to choose transition to play slide, 1 Sequence, 0 Random
                    $ShowLink: true                                    //[Optional] Whether to bring slide link on top of the slider when slideshow is running, default value is false
                },

                $BulletNavigatorOptions: {                                //[Optional] Options to specify and enable navigator or not
                    $Class: $JssorBulletNavigator$,                       //[Required] Class to create navigator instance
                    $ChanceToShow: 2,                               //[Required] 0 Never, 1 Mouse Over, 2 Always
                    $AutoCenter: 1,                                 //[Optional] Auto center navigator in parent container, 0 None, 1 Horizontal, 2 Vertical, 3 Both, default value is 0
                    $Steps: 1,                                      //[Optional] Steps to go for each navigation request, default value is 1
                    $Lanes: 1,                                      //[Optional] Specify lanes to arrange items, default value is 1
                    $SpacingX: 10,                                   //[Optional] Horizontal space between each item in pixel, default value is 0
                    $SpacingY: 10,                                   //[Optional] Vertical space between each item in pixel, default value is 0
                    $Orientation: 1                                 //[Optional] The orientation of the navigator, 1 horizontal, 2 vertical, default value is 1
                },

                $ArrowNavigatorOptions: {
                    $Class: $JssorArrowNavigator$,              //[Requried] Class to create arrow navigator instance
                    $ChanceToShow: 2,                               //[Required] 0 Never, 1 Mouse Over, 2 Always
                    $Steps: 1                                       //[Optional] Steps to go for each navigation request, default value is 1
                }
            };
            var jssor_slider1 = new $JssorSlider$("slider1_container", options);

            //responsive code begin
            //you can remove responsive code if you don't want the slider scales while window resizes
            function ScaleSlider() {
                var parentWidth = jssor_slider1.$Elmt.parentNode.clientWidth;
                if (parentWidth)
                    jssor_slider1.$SetScaleWidth(Math.min(parentWidth, 600));
                else
                    window.setTimeout(ScaleSlider, 20);
            }

            ScaleSlider();

            if (!navigator.userAgent.match(/(iPhone|iPod|iPad|BlackBerry|IEMobile)/)) {
                $(window).bind('resize', ScaleSlider);
            }


            //if (navigator.userAgent.match(/(iPhone|iPod|iPad)/)) {
            //    $(window).bind("orientationchange", ScaleSlider);
            //}
            //responsive code end
        });
    </script>
    <!-- Jssor Slider Begin -->
    <!-- You can move inline styles to css file or css block. -->
    <div id="slider1_container" style="position: relative; top: 0px; left: 0px; width: 600px; height: 300px; overflow: hidden;border-radius: 10px !important; ">

        <!-- Loading Screen -->
        <div u="loading" style="position: absolute; top: 0px; left: 0px;">
            <div style="filter: alpha(opacity=70); opacity:0.7; position: absolute; display: block;
                background-color: #000000; top: 0px; left: 0px;width: 100%;height:100%;">
            </div>
            <div style="position: absolute; display: block; background: url(../img/loading.gif) no-repeat center center;
                top: 0px; left: 0px;width: 100%;height:100%;">
            </div>
        </div>

        <!-- Slides Container -->
        <div u="slides" style="cursor: move; position: absolute; left: 0px; top: 0px; width: 600px; height: 300px; overflow: hidden;">
                        <?php 
                           $sql = "SELECT Photo FROM tbl_home_sliders ORDER BY id ASC";
                           $rx = $conn->query($sql);
                          while($nx = $rx->fetch_assoc()){

                          ?>
            <div>
                <img u="image" src="../uploads/<?php echo $nx["Photo"];?>" />
            </div>
            <?php } ?>
                    </div>

        <!-- Bullet Navigator Skin Begin -->
        <style>
            /* jssor slider bullet navigator skin 05 css */
            /*
            .jssorb05 div           (normal)
            .jssorb05 div:hover     (normal mouseover)
            .jssorb05 .av           (active)
            .jssorb05 .av:hover     (active mouseover)
            .jssorb05 .dn           (mousedown)
            */
            .jssorb05 div, .jssorb05 div:hover, .jssorb05 .av {
                background: url(assets/slider/b05.png) no-repeat;
                overflow: hidden;
                cursor: pointer;
            }

            .jssorb05 div {
                background-position: -7px -7px;
            }

                .jssorb05 div:hover, .jssorb05 .av:hover {
                    background-position: -37px -7px;
                }

            .jssorb05 .av {
                background-position: -67px -7px;
            }

            .jssorb05 .dn, .jssorb05 .dn:hover {
                background-position: -97px -7px;
            }
        </style>
        <!-- bullet navigator container -->
        <div u="navigator" class="jssorb05" style="position: absolute; bottom: 16px; right: 6px;">
            <!-- bullet navigator item prototype -->
            <div u="prototype" style="POSITION: absolute; WIDTH: 16px; HEIGHT: 16px;"></div>
        </div>
        <!-- Bullet Navigator Skin End -->
        <!-- Arrow Navigator Skin Begin -->
        <style>
            /* jssor slider arrow navigator skin 12 css */
            /*
            .jssora12l              (normal)
            .jssora12r              (normal)
            .jssora12l:hover        (normal mouseover)
            .jssora12r:hover        (normal mouseover)
            .jssora12ldn            (mousedown)
            .jssora12rdn            (mousedown)
            */
            .jssora12l, .jssora12r, .jssora12ldn, .jssora12rdn {
                position: absolute;
                cursor: pointer;
                display: block;
                background: url(../img/a12.png) no-repeat;
                overflow: hidden;
            }

            .jssora12l {
                background-position: -16px -37px;
            }

            .jssora12r {
                background-position: -75px -37px;
            }

            .jssora12l:hover {
                background-position: -136px -37px;
            }

            .jssora12r:hover {
                background-position: -195px -37px;
            }

            .jssora12ldn {
                background-position: -256px -37px;
            }

            .jssora12rdn {
                background-position: -315px -37px;
            }
        </style>
        <!-- Arrow Left -->
        <span u="arrowleft" class="jssora12l" style="width: 30px; height: 46px; top: 123px; left: 0px;">
        </span>
        <!-- Arrow Right -->
        <span u="arrowright" class="jssora12r" style="width: 30px; height: 46px; top: 123px; right: 0px">
        </span>
        <!-- Arrow Navigator Skin End -->
        <a style="display: none" href="http://www.jssor.com">jquery content slider</a>
    </div>
    
               
                </div>         
         
<br>
            <div class="row mb-3 px-1">
                <div class="col-12">
                    <a href="chef-auditor-request.php" class="text-decoration-none">
                        <div class="card border-0 shadow-sm maha-quick-card" style="border-radius: 16px; overflow: hidden;">
                            <div class="card-body py-3 px-3 d-flex align-items-center justify-content-between" style="background: linear-gradient(120deg, #0f766e 0%, #14b8a6 50%, #5eead4 100%); color: #fff;">
                                <div>
                                    <p class="mb-1 small opacity-90">Require chef or auditor</p>
                                    <h6 class="mb-0 fw-bold">Book &amp; pay advance online</h6>
                                    <span class="size-10 opacity-85">Rates from master · Razorpay</span>
                                </div>
                                <div class="rounded-circle bg-white d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm" style="width: 56px; height: 56px;" aria-hidden="true">
                                    <i class="bi bi-egg-fried fs-3" style="color: #0f766e;"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

                 <div class="row mb-2 g-0">
                <div class="col-12 col-md-6 ">
                    <div class=" mb-3">
                        <div class="">
                            <div class="row">
                                <div class="col-4 px-1 text-center">
                                    <a href="chef-auditor-request.php" class="maha-grid-link">
                                        <div class="maha-home-icon maha-home-icon--chef"><i class="bi bi-egg-fried" aria-hidden="true"></i></div>
                                        <p class="maha-grid-label">Require chef</p>
                                    </a>
                                </div>
                                <?php if($MyRoll == 3 || $MyRoll == 5 || $MyRoll == 7){?>
                                <div class="col-4 px-1 text-center">
                                    <a href="franchise.php" class="maha-grid-link">
                                        <div class="maha-home-icon maha-home-icon--indigo"><i class="bi bi-shop" aria-hidden="true"></i></div>
                                        <p class="maha-grid-label">Franchise</p>
                                    </a>
                                </div>
                            <?php } ?>
                                <div class="col-4 px-1 text-center">
                                    <a href="employees.php" class="maha-grid-link">
                                        <div class="maha-home-icon"><i class="bi bi-people-fill" aria-hidden="true"></i></div>
                                        <p class="maha-grid-label">Employee</p>
                                    </a>
                                </div>
                                <?php if($MyRoll == 3){?>
                                <div class="col-4 px-1 text-center">
                                    <a href="hr-managers.php" class="maha-grid-link">
                                        <div class="maha-home-icon maha-home-icon--slate"><i class="bi bi-person-badge-fill" aria-hidden="true"></i></div>
                                        <p class="maha-grid-label">HR/Manager</p>
                                    </a>
                                </div>
                            <?php } ?>
                                <div class="col-4 px-1 text-center">
                                    <a href="jobs.php" class="maha-grid-link">
                                        <div class="maha-home-icon maha-home-icon--blue"><i class="bi bi-briefcase-fill" aria-hidden="true"></i></div>
                                        <p class="maha-grid-label">Jobs</p>
                                    </a>
                                </div>

                                <div class="col-4 px-1 text-center">
                                    <a href="post-job.php" class="maha-grid-link">
                                        <div class="maha-home-icon maha-home-icon--cyan"><i class="bi bi-megaphone-fill" aria-hidden="true"></i></div>
                                        <p class="maha-grid-label">Post Job</p>
                                    </a>
                                </div>
                                
                                <div class="col-4 px-1 text-center">
                                    <a href="job-applications.php" class="maha-grid-link">
                                        <div class="maha-home-icon maha-home-icon--violet"><i class="bi bi-inboxes-fill" aria-hidden="true"></i></div>
                                        <p class="maha-grid-label">Job Applications</p>
                                    </a>
                                </div>

                                <div class="col-4 px-1 text-center">
                                    <a href="view-attendance.php" class="maha-grid-link">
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
                                        <p class="maha-grid-label">Track Location</p>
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
                                        <p class="maha-grid-label">Emp Documents</p> </a>
                                </div>
                                <div class="col-4 px-1 text-center">
                                     <a href="inventary-management.php" class="maha-grid-link">
                                        <div class="maha-home-icon maha-home-icon--cyan"><i class="bi bi-box-seam" aria-hidden="true"></i></div>
                                        <p class="maha-grid-label">Inventary</p> 
                                    </a>
                                </div>
                                
                                 <div class="col-4 px-1 text-center">
                                     <a href="subscription-packages.php" class="maha-grid-link">
                                        <div class="maha-home-icon maha-home-icon--amber"><i class="bi bi-star-fill" aria-hidden="true"></i></div>
                                        <p class="maha-grid-label">Maha Pro</p> 
                                    </a>
                                </div>

                                 <div class="col-4 px-1 text-center">
                                     <a href="part-time-employees.php" class="maha-grid-link">
                                        <div class="maha-home-icon maha-home-icon--violet"><i class="bi bi-person-lines-fill" aria-hidden="true"></i></div>
                                        <p class="maha-grid-label">Part Time Emp</p>
                                    </a>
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