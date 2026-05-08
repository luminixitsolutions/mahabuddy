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

a {
    color: #000;
    text-decoration: none;
    border-bottom: 0px dotted;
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
                    <div class="row">
                <div class="col-12 mb-3">
                    <div class="rounded d-block overlfow-hidden">
                         <div id="map" style="width: 100%; height: 200px;"></div>
<br>
                         <div class="row mb-2">
                <div class="col-12 px-0">
                    <!-- swiper categories -->
                    <input type="hidden" id="prevkm" value="tenkm">
                     <input type="hidden" id="zoomlevel" value="10">
                    <div class="swiper-container connectionwiper">
                        <div class="swiper-wrapper">
                             <div class="swiper-slide">
                                <div class="tag border active" id="tenkm">
                                    <a href="javascript:void(0)" onclick="getKm(10,'tenkm',12)" class="">10 Km</a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="tag border" id="twentykm">
                                    <a href="javascript:void(0)" onclick="getKm(20,'twentykm',11)" class="">20 Km</a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="tag border" id="thirtykm">
                                    <a href="javascript:void(0)" onclick="getKm(30,'thirtykm',10)" class="">30 Km</a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="tag border" id="fourtykm">
                                    <a href="javascript:void(0)" onclick="getKm(40,'fourtykm',9)" class="">40 Km</a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="tag border" id="fiftykm">
                                    <a href="javascript:void(0)" onclick="getKm(50,'fiftykm',8)" class="">50 Km</a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="tag border" id="sixtykm">
                                    <a href="javascript:void(0)" onclick="getKm(60,'sixtykm',7)" class="">60 Km</a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="tag border" id="hundredkm">
                                    <a href="javascript:void(0)" onclick="getKm(100,'hundredkm',6)" class="">100 Km</a>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            </div>

                         <div class="swiper-container connectionwiper" id="slidercomplists">
                        
                             

                          

                           

                            


                       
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
                
            

           

<div id="companylist">
           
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
     <script type="text/javascript">
        function map(zoomlvl){
             var zoomlevel = $('#zoomlevel').val();
    var locations = [
    <?php $sql11 = "SELECT latitude,longitude,Address,id,CompName FROM tbl_users WHERE latitude!='' AND longitude!='' AND Roll=3";
    $row22 = getList($sql11);
    foreach($row22 as $result){?>
      ['<?php echo $result['CompName'];?>', <?php echo $result['latitude'];?>, <?php echo $result['longitude'];?>, <?php echo $result['id'];?>],
      <?php } ?>
    ];

    var map = new google.maps.Map(document.getElementById('map'), {
      zoom: zoomlvl,
      center: new google.maps.LatLng(<?php echo $MyLattitude;?>, <?php echo $MyLongitude;?>),
      mapTypeId: google.maps.MapTypeId.ROADMAP
    });

    var infowindow = new google.maps.InfoWindow();

    var marker, i;
    var iconBase = '';
    for (i = 0; i < locations.length; i++) {  
      marker = new google.maps.Marker({
        position: new google.maps.LatLng(locations[i][1], locations[i][2]),
        map: map,
        icon: {
   //url: iconBase + 'shopmarker.webp',
   //size: new google.maps.Size(20, 80),
   //scaledSize: new google.maps.Size(20, 80),
   //anchor: new google.maps.Point(0, 50)
  }
      });

      google.maps.event.addListener(marker, 'click', (function(marker, i) {
        return function() {
          infowindow.setContent(locations[i][0]);
          infowindow.open(map, marker);
        }
      })(marker, i));
    }
        }
       
  </script>
<script type="text/javascript">
    function getKm(km,id,zoom){
        $('#zoomlevel').val(zoom);
        var prevkm = $('#prevkm').val();
        $('#'+prevkm).removeClass('active');
        $('#'+id).addClass('active');
        $('#prevkm').val(id);
        companyList();
        sliderCompanyList(km);
        map(zoom);
    }
    function companyList(){
        var action = 'companyList';
      $.ajax({
  type: "POST",
  url: "ajax_files/ajax_companies.php",
   data:{action:action},  
  success: function(data){
    //console.log(data);
      $('#companylist').html(data);
  }
  });
    }

    function sliderCompanyList(km){
        var action = 'sliderCompanyList';
      $.ajax({
  type: "POST",
  url: "ajax_files/ajax_companies.php",
   data:{action:action,km:km},  
  success: function(data){
    //console.log(data);
      $('#slidercomplists').html(data);
  }
  });
    }

    $(document).ready(function(){
        map(12);
companyList(10);
sliderCompanyList(10);
         });
</script>
</body>

</html>