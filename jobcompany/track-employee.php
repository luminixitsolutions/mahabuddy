<?php include 'header.php' ?> 
    
<style>
    select{
        border: 0px;
    }
</style>
        <!-- main page content -->
        <div class="main-container container top-20 maha-page">
            <div class="maha-page-header maha-page-header--solo">
                <div>
                    <h1 class="maha-page-title">Track location</h1>
                    <p class="maha-page-sub">Live map by employee</p>
                </div>
            </div>
        <div class="row">
<div class="col-12 col-md-10 col-lg-8 mx-auto">
                    <div class="card maha-filter-card mb-3">
                        <div class="card-body p-3">
            <div class="form-floating mb-0">
                                     <select class="form-select form-control" id="EmpId" name="EmpId" required onchange="getEmpLocation(this.value)">
                                               <option selected="" value="">All</option>
    <?php 
      $sql = "SELECT * FROM tbl_users WHERE CompId='$CompUserId' AND Roll=6";
                    $row = getList($sql);
                    foreach($row as $result){
    ?>
      <option <?php if($_REQUEST['EmpId']==$result['id']){ ?> selected <?php } ?> value="<?php echo $result['id']; ?>"><?php echo $result['Fname']; ?></option>
    <?php } ?>
</select>
                                    
                                    <label for="select">Employee <span class="text-danger">*</span></label>
                                </div>
 </div>
 </div>
 </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card maha-list-card overflow-hidden mb-4">
                    <div class="card-body p-0">
 <div id="map" style="width: 100%; height: 420px; min-height: 320px;"></div>
                    </div>
                </div>
            </div>
        </div>
        </div>
            
            

            


    </main>
    <!-- Page ends-->

 <?php include 'footer.php';?>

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
  <script type="text/javascript">
    function getEmpLocation(val){
        window.location.href="track-employee.php?EmpId="+val;
    }
        function map(zoomlvl){
    var locations = [
    <?php $sql11 = "SELECT latitude,longitude,Address,id,Fname FROM tbl_users WHERE latitude!='' AND longitude!='' AND Roll=6 AND CompId='$CompUserId'";
    if($_REQUEST['EmpId']!=''){
        $sql11.=" AND id='".$_REQUEST['EmpId']."'";
    }
    $row22 = getList($sql11);
    foreach($row22 as $result){?>
      ['<?php echo $result['Fname'];?>', <?php echo $result['latitude'];?>, <?php echo $result['longitude'];?>, <?php echo $result['id'];?>],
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
       
       $(document).ready(function(){
        map(12);
         });
  </script>
</body>

</html>