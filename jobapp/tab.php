<?php include 'headerin.php' ?>
<style>
    /* ------------------- */
/* TEMPLATE        -- */
/* ----------------- */

@import url(https://fonts.googleapis.com/css?family=Lato:400,700,900,300);


p { margin: 0 0 15px; line-height: 24px; color: #000; }
a { color: #000; text-decoration: none; border-bottom: 1px dotted; }
a:hover { color: tomato; }



/* ------------------- */
/* PEN STYLES      -- */
/* ----------------- */

/* MAKE IT CUTE ----- */
.tabs {
    position: relative;
    display: flex;
    min-height: 300px;
    overflow: hidden;
  
}

.tabby-tab {
    flex: 1;
}

.tabby-tab label {
    display: block;
    box-sizing: border-box;
    /* tab content must clear this */
        height: 40px;
    
    padding: 10px;
    text-align: center;
    background: #fff;
    cursor: pointer;
    transition: background 0.5s ease;
    border-bottom: 3px solid #f6f6f6;
    font-size: 14px;
    color: #a6a6a6;
    font-weight: 600;
    
}

.tabby-tab label:hover {
    background: #f06721;
}

.tabby-content {
    position: absolute;
    
    left: 0; bottom: 0; right: 0;
    /* clear the tab labels */
        top: 40px; 
    
    padding: 20px;
    border-radius: 0 0 8px 8px;
    background: #fff;
    
    transition: 
        opacity 0.8s ease,
        transform 0.8s ease     ;
    
    /* show/hide */
        opacity: 0;
        transform: scale(0.1);
        transform-origin: top left;
    
}

.tabby-content img {
    float: left;
    margin-right: 20px;
    border-radius: 8px;
}


/* MAKE IT WORK ----- */

.tabby-tab [type=radio] { display: none; }
[type=radio]:checked ~ label {
    background: #fff;
    z-index: 2;
    border-bottom: 3px solid #f06721;
    font-size: 14px;
    color: #000;

}

[type=radio]:checked ~ label ~ .tabby-content {
    z-index: 1;
    
    /* show/hide */
        opacity: 1;
        transform: scale(1);
}

/* BREAKPOINTS ----- */
@media screen and (max-width: 767px) {
    .tabs { min-height: 400px;}
}

@media screen and (max-width: 480px) {
    .tabs { min-height: 580px; }
    .tabby-tab label { 
        height: 55px;
    }
    .tabby-content { top: 60px; }
    .tabby-content img {
        float: none;
        margin-right: 0;
        margin-bottom: 20px;
    }
}
</style>
    

        <!-- main page content -->
        <div class=" pt-0">
            <!-- notification list -->
            <div class="row">
                <div class="col-12 px-0">
                    <div class="">
    

    <div class="tabs">
        

        <div class="tabby-tab">
            <input type="radio" id="tab-1" name="tabby-tabs" checked>
            <label for="tab-1">HIRING NEAR ME</label>
            <div class="tabby-content">
                <div class="row mb-2">
                <div class="col-12 px-0">
                    <!-- swiper categories -->
                    <div class="swiper-container connectionwiper">
                        <div class="swiper-wrapper">
                             <div class="swiper-slide">
                                <div class="tag border active filter-btn1">
                                    <span class="">10 Km</span>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="tag border active filter-btn">
                                    <span class="">20 Km</span>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="tag border active filter-btn">
                                    <span class="">30 Km</span>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="tag border active filter-btn">
                                    <span class="">40 Km</span>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="tag border active filter-btn">
                                    <span class="">50 Km</span>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="tag border active filter-btn">
                                    <span class="">100 Km</span>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mb-2">
                <div class="col">
                    <h6 class="title">100 Companies found!</h6>
                </div>
                <div class="col-auto">
                    <a href="#" class="small">View all</a>
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush bg-none">
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-2" style="padding:0px 0px 0px 5px;">
                                            <div class="avatar avatar-60 shadow-sm card rounded-15 p-1">
                                                <img src="assets/img/company4.jpg" alt="" class="rounded-15">
                                            </div>
                                        </div>
                                        <div class="col-10 align-self-center" style="padding-left: 15px;">
                                           Oyster, Bar & Kitchen<br>
                                            
                                            <p class="text-secondary  mb-0" style="font-size:12px;">HSR Layout, Bangaluru, Karnataka, India</p>
                                            <p class="text-secondary size-12 mb-0" style="font-weight: 700;">6.5 km away</p>
                                    
                                            <a href="cart.html" class="btn btn-default btn-small shadow-sm " style="font-size: 12px;padding:5px 20px 5px 20px;">View 13 Jobs <i class="nav-icon bi bi-arrow-right" style="font-size:12px;"></i></a> 
                                          </div>
                                      </div>
                                </li>
                                
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush bg-none">
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-2" style="padding:0px 0px 0px 5px;">
                                            <div class="avatar avatar-60 shadow-sm card rounded-15 p-1">
                                                <img src="assets/img/company4.jpg" alt="" class="rounded-15">
                                            </div>
                                        </div>
                                        <div class="col-10 align-self-center" style="padding-left: 15px;">
                                           Oyster, Bar & Kitchen<br>
                                            
                                            <p class="text-secondary  mb-0" style="font-size:12px;">HSR Layout, Bangaluru, Karnataka, India</p>
                                            <p class="text-secondary size-12 mb-0" style="font-weight: 700;">6.5 km away</p>
                                    
                                            <a href="cart.html" class="btn btn-default btn-small shadow-sm " style="font-size: 12px;padding:5px 20px 5px 20px;">View 13 Jobs <i class="nav-icon bi bi-arrow-right" style="font-size:12px;"></i></a> 
                                          </div>
                                      </div>
                                </li>
                                
                            </ul>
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
                                                class="avatar avatar-80 rounded-circle shadow-danger shadow-sm p-1 mb-3">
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
                                                class="avatar avatar-80 rounded-circle shadow-warning shadow-sm p-1 mb-3">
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

            
            

            
            </div>
        </div>

        <div class="tabby-tab">
            <input type="radio" id="tab-3" name="tabby-tabs">
            <label for="tab-3">TRENDING</label>
            <div class="tabby-content">
                    <div class="row">
                <div class="col-12 mb-3">
                    <div class="rounded d-block overlfow-hidden">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d53231.962811927515!2d-117.15726395005734!3d33.5014375970648!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80db6252f51abe23%3A0x68bc0e88a03806a8!2sTemecula%2C%20CA%2C%20USA!5e0!3m2!1sen!2sin!4v1623665123540!5m2!1sen!2sin"
                            class="h-190 w-100 rounded shadow-sm" allowfullscreen="" loading="lazy"></iframe>

                         <div class="swiper-container connectionwiper">
                        <div class="swiper-wrapper">
                             <div class="swiper-slide">
                                <div class="card shadow-sm mb-2">
                                    <div class="card-body">
                                        <div class="row">
                                        <div class="col-3" style="padding:0px 0px 0px 5px;">
                                            <div class="avatar avatar-60 shadow-sm card rounded-15 p-1">
                                                <img src="assets/img/company4.jpg" alt="" class="rounded-15">
                                            </div>
                                        </div>
                                        <div class="col-9 align-self-center" style="padding-left: 15px;">
                                           Oyster, Bar & Kitchen<br>
                                            
                                            <p class="text-secondary  mb-0" style="font-size:12px;">Bangaluru, Karnataka, India</p>
                                            <p class="text-secondary size-12 mb-0" style="font-weight: 700;">6.5 km away</p>
                                    
                                            <a href="cart.html" class="btn btn-default btn-small shadow-sm " style="font-size: 12px;padding:5px 20px 5px 20px;">View 13 Jobs <i class="nav-icon bi bi-arrow-right" style="font-size:12px;"></i></a> 
                                          </div>
                                      </div>
                                    </div>
                                </div>
                           </div>

                           <div class="swiper-slide">
                                <div class="card shadow-sm mb-2">
                                    <div class="card-body">
                                        <div class="row">
                                        <div class="col-3" style="padding:0px 0px 0px 5px;">
                                            <div class="avatar avatar-60 shadow-sm card rounded-15 p-1">
                                                <img src="assets/img/company4.jpg" alt="" class="rounded-15">
                                            </div>
                                        </div>
                                        <div class="col-9 align-self-center" style="padding-left: 15px;">
                                           Oyster, Bar & Kitchen<br>
                                            
                                            <p class="text-secondary  mb-0" style="font-size:12px;">Bangaluru, Karnataka, India</p>
                                            <p class="text-secondary size-12 mb-0" style="font-weight: 700;">6.5 km away</p>
                                    
                                            <a href="cart.html" class="btn btn-default btn-small shadow-sm " style="font-size: 12px;padding:5px 20px 5px 20px;">View 13 Jobs <i class="nav-icon bi bi-arrow-right" style="font-size:12px;"></i></a> 
                                          </div>
                                      </div>
                                    </div>
                                </div>
                           </div>

                           <div class="swiper-slide">
                                <div class="card shadow-sm mb-2">
                                    <div class="card-body">
                                        <div class="row">
                                        <div class="col-3" style="padding:0px 0px 0px 5px;">
                                            <div class="avatar avatar-60 shadow-sm card rounded-15 p-1">
                                                <img src="assets/img/company4.jpg" alt="" class="rounded-15">
                                            </div>
                                        </div>
                                        <div class="col-9 align-self-center" style="padding-left: 15px;">
                                           Oyster, Bar & Kitchen<br>
                                            
                                            <p class="text-secondary  mb-0" style="font-size:12px;">Bangaluru, Karnataka, India</p>
                                            <p class="text-secondary size-12 mb-0" style="font-weight: 700;">6.5 km away</p>
                                    
                                            <a href="cart.html" class="btn btn-default btn-small shadow-sm " style="font-size: 12px;padding:5px 20px 5px 20px;">View 13 Jobs <i class="nav-icon bi bi-arrow-right" style="font-size:12px;"></i></a> 
                                          </div>
                                      </div>
                                    </div>
                                </div>
                           </div>

                           

                            


                        </div>
                    </div>

                    </div>
                </div>
            </div>
            </div>
        </div>

        <div class="tabby-tab">
            <input type="radio" id="tab-4" name="tabby-tabs">
            <label for="tab-4">FOLLOWING</label>
            <div class="tabby-content">
                    <p>Throwup on your pillow wake up human for food at 4am and hide when guests come over, yet inspect anything brought into the house.</p>
            </div>
        </div>

       
        
    </div>
                </div>
            </div>
        </div>
        <!-- main page content ends -->

    </main>
    <!-- Page ends-->


    <footer class="footer">
        <div class="container">
            <ul class="nav nav-pills nav-justified">
                <li class="nav-item">
                    <a class="nav-link active" href="index.html">
                        <span>
                            <i class="nav-icon bi bi-house"></i>
                            <span class="nav-text">Home</span>
                        </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="stats.html">
                        <span>
                            <i class="nav-icon bi bi-binoculars"></i>
                            <span class="nav-text">Statistics</span>
                        </span>
                    </a>
                </li>
                <li class="nav-item centerbutton">
                    <button type="button" class="nav-link" data-bs-toggle="modal" data-bs-target="#menumodal"
                        id="centermenubtn">
                        <span class="theme-radial-gradient">
                            <i class="bi bi-house size-22"></i>
                        </span>
                    </button>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="shop.html">
                        <span>
                            <i class="nav-icon bi bi-bag"></i>
                            <span class="nav-text">Shop</span>
                        </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="wallet.html">
                        <span>
                            <i class="nav-icon bi bi-wallet2"></i>
                            <span class="nav-text">Wallet</span>
                        </span>
                    </a>
                </li>
            </ul>
        </div>
    </footer>
    <!-- Menu Modal -->
    <div class="modal fade" id="menumodal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content shadow">
                <div class="modal-body">
                    <h1 class="mb-4"><span class="text-secondary fw-light">Quick</span><br />Actions!</h1>
                    <div class="text-center">
                        <img src="assets/img/QRCode.png" alt="" class="mb-2" />
                        <p class="small text-secondary mb-4">Ask to scan this QR-Code<br />to accept money</p>
                    </div>
                    <div class="row justify-content-center mb-4">
                        <div class="col-auto text-center">
                            <a href="bills.html" class="avatar avatar-70 p-1 shadow-sm shadow-danger rounded-20 bg-opac mb-2"  data-bs-dismiss="modal">
                                <div class="icons text-danger">
                                    <i class="bi bi-receipt-cutoff size-24"></i>
                                </div>
                            </a>
                            <p class="size-10 text-secondary">Pay Bill</p>
                        </div>

                        <div class="col-auto text-center">
                            <a href="sendmoney.html" class="avatar avatar-70 p-1 shadow-sm shadow-purple rounded-20 bg-opac mb-2"  data-bs-dismiss="modal">
                                <div class="icons text-purple">
                                    <i class="bi bi-arrow-up-right size-24"></i>
                                </div>
                            </a>
                            <p class="size-10 text-secondary">Send Money</p>
                        </div>

                        <div class="col-auto text-center">
                            <a href="receivemoney.html" class="avatar avatar-70 p-1 shadow-sm shadow-success rounded-20 bg-opac mb-2"  data-bs-dismiss="modal">
                                <div class="icons text-success">
                                    <i class="bi bi-arrow-down-left size-24"></i>
                                </div>
                            </a>
                            <p class="size-10 text-secondary">Receive Money</p>
                        </div>
                    </div>
                    <div class="row justify-content-center mb-2">
                        <div class="col-auto text-center">
                            <a href="withdraw.html" class="avatar avatar-70 p-1 shadow-sm shadow-secondary rounded-20 bg-opac mb-2"  data-bs-dismiss="modal">
                                <div class="icons text-secondary">
                                    <i class="bi bi-bank size-24"></i>
                                </div>
                            </a>
                            <p class="size-10 text-secondary">Withdraw</p>
                        </div>

                        <div class="col-auto text-center">
                            <a href="addmoney.html" class="avatar avatar-70 p-1 shadow-sm shadow-warning rounded-20 bg-opac mb-2"  data-bs-dismiss="modal">
                                <div class="icons text-warning">
                                    <i class="bi bi-wallet2 size-24"></i>
                                </div>
                            </a>
                            <p class="size-10 text-secondary">Add Money</p>
                        </div>

                        <div class="col-auto text-center">
                            <div class="avatar avatar-70 p-1 shadow-sm shadow-info rounded-20 bg-opac mb-2"  data-bs-dismiss="modal">
                                <div class="icons text-info">
                                    <i class="bi bi-tv size-24"></i>
                                </div>
                            </div>
                            <p class="size-10 text-secondary">Recharge</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer ends-->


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

</body>

</html>