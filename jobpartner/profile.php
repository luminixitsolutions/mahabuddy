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
        <div class="main-container container">
            <div class="row">
                <div class="col-12 profile-page">
                    <div class="clearfix"></div>
                    <div class="circle small one"></div>
                    <div class="circle small two"></div>
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="282.062"
                        height="209.359" viewBox="0 0 282.062 209.359" class="menubg">
                        <defs>
                            <linearGradient id="linear-gradient" x1="0.5" x2="0.5" y2="1"
                                gradientUnits="objectBoundingBox">
                                <stop offset="0" stop-color="#09b2fd" />
                                <stop offset="1" stop-color="#6b00e5" />
                            </linearGradient>
                        </defs>
                        <path id="profilebg"
                            d="M751.177,233.459c-28.511,1.567-38.838,7.246-61.77,27.573s-27.623,71.926-65.15,70.883-27.624-21.369-79.744-40.132-47.13-53.005-23.676-84.8,4.009-57.671,33-75.867,83.269,30.223,127.232,21.5,64.157-41.353,82.329-26,5.953,29.138,8.773,46.369,13.786,23.5,13.786,37.91S779.688,231.893,751.177,233.459Z"
                            transform="translate(-503.892 -122.573)" fill="url(#linear-gradient)" />
                    </svg>


                    <div class="row my-3 py-4">
                        <div class="col-7 align-self-center">
                            <h1 class="mb-2"><span class="fw-light text-secondary">Hello!</span><br /><?php echo $row['Fname'];?></h1>
                            <p class="text-muted size-12"><?php echo $row['CityName'].",<br> ".$row['StateName'];?></p>
                        </div>

                        <div class="col align-self-center">
                            <figure class="avatar avatar-100 rounded-20 p-1 bg-white shadow-sm">
                                 <?php if($row['Photo'] == ''){?>
                                    <img src="user_icon.jpeg" alt="" class="rounded-18">
                                <?php } else {?>
                                    <img src="../uploads/<?php echo $row['Photo'];?>" alt="" class="rounded-18">
                                <?php } ?>
                              
                            </figure>
                        </div>
                    </div>
                </div>
            </div>

            <!-- buttons -->
            <div class="row mb-4">
                <div class="col">
                    <a href="#" class="btn btn-light btn-lg shadow-sm w-100">Log Out</a>
                </div>
                <div class="col">
                    <a href="edit-profile.php" class="btn btn-default btn-lg shadow-sm w-100">Edit Prodile</a>
                </div>
            </div>
            <!-- location map-->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <figure class="w-100">
                              <div id="map" style="width: 100%; height: 200px;"></div>
                            </figure>
                            <div class="row">
                                <div class="col">
                                    <p class="mb-1"><?php echo $row['Fname']." ".$row['Lname'];?></p>
                                    <p class="text-secondary small"><?php echo $row['Address'];?></p>
                                </div>
                                <div class="col-auto align-self-center">
                                    <button class="btn btn-link text-color-theme btn-44">
                                        <i class="bi bi-arrow-up-right-circle fs-2"></i>
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <!-- My Frequent Payments -->
          

          <div class="tabs">
        
        <div class="tabby-tab">
            <input type="radio" id="tab-1" name="tabby-tabs" checked>
            <label for="tab-1">Company</label>
          <div class="tabby-content">
                   <div class="row">
                <?php 
                    $sql = "SELECT * FROM tbl_users WHERE CreatedBy='$userid' AND Roll=3";
                    $row = getList($sql);
                    foreach($row as $result){
                ?>
                <div class="col-12 col-md-6 ">
                    <div class="card mb-3">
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
                                <div class="col-auto align-self-center ps-0">
                                   <a href="add-franchise.php?id=<?php echo $result['id'];?>"> <i class="bi bi-pencil"></i></a>&nbsp;&nbsp;
                                    <a href="#"> <i class="bi bi-trash"></i></a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            <?php } ?>
                

                
            </div>
        
            </div>
        </div>
        
        
        
        <div class="tabby-tab">
            <input type="radio" id="tab-2" name="tabby-tabs">
            <label for="tab-2">Employees</label>
            <div class="tabby-content">
                     <div class="row">
                <?php 
                    $sql = "SELECT * FROM tbl_users WHERE CompId='$userid' AND Roll=4";
                    $row = getList($sql);
                    foreach($row as $result){
                ?>
                <div class="col-12 col-md-6 ">
                    <div class="card mb-3">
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
                                <div class="col-auto align-self-center ps-0">
                                   <a href="add-franchise.php?id=<?php echo $result['id'];?>"> <i class="bi bi-pencil"></i></a>&nbsp;&nbsp;
                                    <a href="#"> <i class="bi bi-trash"></i></a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            <?php } ?>
                

                
            </div>
        
            </div>
        </div>
        
 

       
        
    </div>

            <!-- People -->
          

        </div>
        <!-- main page content ends -->


    </main>
    <!-- Page ends-->

   <?php include 'footer.php' ?>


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
   
      ['<?php echo $MyName;?>', <?php echo $MyLattitude;?>, <?php echo $MyLongitude;?>, <?php echo $userid;?>],
     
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
       
        $(document).ready(function(){
        map(12);
         });
  </script>
</body>

</html>