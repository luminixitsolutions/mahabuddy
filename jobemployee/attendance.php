<?php include 'header.php' ?> 
    <link rel="stylesheet" href="example/css/slim.min.css">
   
        <!-- Header ends -->
 <?php 
$id = $_GET['id'];
$CurrDate = date('Y-m-d');

$sql8 = "SELECT ta.*,tu.Fname FROM tbl_attendance ta INNER JOIN tbl_users tu ON ta.UserId=tu.id WHERE ta.UserId='$UserId' AND ta.CreatedDate='$CurrDate' AND Type=1";
$rncnt8 = getRow($sql8);
$row8 = getRecord($sql8);

$sql9 = "SELECT ta.*,tu.Fname FROM tbl_attendance ta INNER JOIN tbl_users tu ON ta.UserId=tu.id WHERE ta.UserId='$UserId' AND ta.CreatedDate='$CurrDate' AND Type=2";
$rncnt9 = getRow($sql9);
$row9 = getRecord($sql9);
     
$sql7 = "SELECT ta.*,tu.Fname FROM tbl_attendance ta INNER JOIN tbl_users tu ON ta.UserId=tu.id WHERE ta.UserId='$UserId' AND ta.CreatedDate='$CurrDate'  GROUP BY ta.CreatedDate ORDER BY ta.CreatedDate DESC LIMIT 1";
$rncnt7 = getRow($sql7);
$row7 = getRecord($sql7);
?>
     <!-- main page content -->
        <div class="main-container container top-20 maha-page">
            <div class="maha-page-header maha-page-header--solo">
                <div>
                    <h1 class="maha-page-title">Attendance</h1>
                    <p class="maha-page-sub">Start / end &amp; today&apos;s log</p>
                </div>
            </div>
            <!-- buttons -->
            <div class="row mb-4">
                
                
                <div class="col">
                    
                    <button type="button" class="btn btn-success btn-lg shadow-sm w-100 text-white" data-bs-toggle="modal" data-bs-target="#menumodal2" id="centermenubtn" <?php if($rncnt8 > 0){?> disabled <?php } ?>> Start</button>
               
                </div>

                <div class="col">
                  
                    <button type="button" class="btn btn-default btn-lg shadow-sm w-100" data-bs-toggle="modal" data-bs-target="#menumodal3" id="centermenubtn" <?php if($rncnt9 > 0){?> disabled <?php } else if($rncnt8 > 0) {} else {?> disabled <?php } ?>>End</button>
                  
                </div>
            </div>


  <div class="row mb-3">
                <div class="col">
                    <h6 class="title">Today Attendance</h6>
                </div>
                <div class="col-auto">
                    <a href="view-attendance.php" class="small">View All</a>
                </div>
            </div>
            <?php 
            $i=1;
            $row77 = getList($sql7);
            foreach($row77 as $result){

                    if($result['Type'] == 1){
                        $Name = "Start";
                    }
                    else{
                        $Name = "End";
                    }

                    $sql33 = "SELECT * FROM tbl_attendance WHERE CreatedDate='".$result['CreatedDate']."' AND Type=1";
                    $rncnt33 = getRow($sql33);
                    $row33 = getRecord($sql33);

                    $sql34 = "SELECT * FROM tbl_attendance WHERE CreatedDate='".$result['CreatedDate']."' AND Type=2";
                    $rncnt34 = getRow($sql34);
                    $row34 = getRecord($sql34);

                    if($rncnt33 > 0){
                        $bgcolor = "background-color: #acf3ac;";
                        $st_time = date("h:i a", strtotime(str_replace('-', '/',$row33['CreatedTime'])));
                    }
                    else{
                        $bgcolor = "background-color: #f55d5d;";
                        $st_time = "";
                    }

                    if($rncnt34 > 0){
                        $bgcolor2 = "background-color: #acf3ac;";
                        $ed_time = date("h:i a", strtotime(str_replace('-', '/',$row34['CreatedTime'])));
                    }
                    else{
                        $bgcolor2 = "background-color: #f55d5d;";
                        $ed_time = "";
                    }

            ?>
            <div class="row mb-1">
                <div class="col-12 col-md-6 col-lg-6">
                    <div class="card mb-3 maha-list-card">
                        <div class="card-body">
                            <div class="row">
                                <span class="text-color-theme fw-medium" style="text-align:center;"><?php echo date("d/m/Y", strtotime(str_replace('-', '/',$result['CreatedDate']))); ?></span>
                                <div class="col-auto">
                                    <?php if($row33['Photo']!=''){?>
                                    <div class="avatar avatar-44 shadow-sm rounded-10">
                                        <img src="../uploads/<?php echo $row33['Photo'];?>" alt="">
                                    </div>
                                     <?php } ?>
                                </div>
                                <div class="col align-self-center ps-0">
                                    <p class="mb-0 size-12">Start Time
                                        
                                    </p>
                                    <p><span class="size-12 text-muted"><?php echo $st_time;?></span></p>
                                </div>
                                <div class="col-auto">
                                    <?php if($row34['Photo']!=''){?>
                                    <div class="avatar avatar-44 shadow-sm rounded-10">
                                        <img src="../uploads/<?php echo $row34['Photo'];?>" alt="">
                                    </div>
                                    <?php } ?>
                                </div>
                                <div class="col align-self-center ps-0">
                                    <p class="mb-0 size-12">End Time
                                        
                                    </p>
                                    <p><span class="size-12 text-muted"><?php echo $ed_time;?></span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                

                
            </div>
            <?php $i++;} ?>
          
            <input type="hidden" id="srno" value="<?php echo $i;?>">
<input type="hidden" id="CurrDate" value="<?php echo date('Y-m-d');?>">
<input type="hidden" id="userid" value="<?php echo $UserId;?>">

<input type="hidden" id="SourceLat" name="SourceLat" value="<?php echo $Latitude;?>">
        <input type="hidden" id="SourceLong" name="SourceLong" value="<?php echo $Longitude;?>">
        <input type="hidden" id="SourceAddress" name="SourceAddress" value="">
            
            
        </div>
    </main>
<?php include 'footer.php';include 'incstartattendance.php';include 'incendattendance.php';?>

    <!-- Required jquery and libraries -->
    <script src="assets/js/jquery-3.3.1.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/vendor/bootstrap-5/js/bootstrap.bundle.min.js"></script>

    <!-- Customized jquery file  -->
    <script src="assets/js/main.js"></script>
    <script src="assets/js/color-scheme.js"></script>

    <!-- PWA app service registration and works -->
    <script src="assets/js/pwa-services.js"></script>

    <!-- page level custom script -->
    <script src="assets/js/app.js"></script>
    <script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
     <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyADZAncocVsQMiK8ebIDhli29nk5GWWydk&amp;callback=initMap"></script>
<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyADZAncocVsQMiK8ebIDhli29nk5GWWydk&callback=init&libraries=places&v=weekly&channel=2"></script> 
<script>
 $(document).ready(function() {
     $('#validation-form').on('submit', function(e){
      e.preventDefault();    
     $.ajax({  
                url :"ajax_files/ajax_attendance.php",  
                method:"POST",  
                data:new FormData(this),  
                contentType:false,  
                processData:false,  
                 beforeSend:function(){
     $('#submit').attr('disabled','disabled');
     $('#submit').text('Please Wait...');
    },
                success:function(data){ 
                  //console.log(data);exit();
                     
                    toastr.success('Attendance Successfully!', 'Success', {timeOut: 5000}); 
                    setTimeout(function(){ 
                                        window.location.href="attendance.php";
                                        }, 2000);
                    
                     
                      $('#submit').attr('disabled',false);
                    $('#submit').text('Update');
                }  
           })
      });

     $('#validation-form2').on('submit', function(e){
      e.preventDefault();    
     $.ajax({  
                url :"ajax_files/ajax_attendance.php",  
                method:"POST",  
                data:new FormData(this),  
                contentType:false,  
                processData:false,  
                 beforeSend:function(){
     $('#submit2').attr('disabled','disabled');
     $('#submit2').text('Please Wait...');
    },
                success:function(data){ 
                  //console.log(data);exit();
                     
                    toastr.success('Attendance Successfully!', 'Success', {timeOut: 5000}); 
                    setTimeout(function(){ 
                                        window.location.href="attendance.php";
                                        }, 2000);
                    
                     
                      $('#submit2').attr('disabled',false);
                    $('#submit2').text('Update');
                }  
           })
      });
 });
function checkToday(){
    var CurrDate = $('#CurrDate').val();
    var srno = $('#srno').val();
    var userid = $('#userid').val();
    var action = "checkToday";
            $.ajax({
                url: "ajax_files/ajax_attendance.php",
                method: "POST",
                data: {
                    action: action,
                    date: CurrDate,
                    userid:userid
                },
                success: function(data) {
                    //alert(data);
                    if(data == 1){
                    $('#Attendance'+srno).prop("checked",true);
                    $('#Attendance'+srno).attr("disabled",true);
                    }
                    else{
                     $('#Attendance'+srno).prop("checked",false);   
                     $('#Attendance'+srno).attr("disabled",false);
                    }
                    
                }
            });
}
    function takeAttendance(date,userid,id){
         if($('#Attendance'+id).prop('checked') == true) {
            $('#Attendance'+id).val(1);
        }
        else{
           $('#Attendance'+id).val(0);
            }
            var status = $('#Attendance'+id).val();
            var SourceLat = $('#SourceLat').val();
            var SourceLong = $('#SourceLong').val();
            var SourceAddress = $('#SourceAddress').val();
        var action = "takeAttendance";
            $.ajax({
                url: "ajax_files/ajax_attendance.php",
                method: "POST",
                data: {
                    action: action,
                    date: date,
                    userid:userid,
                    status:status,
                    SourceLat:SourceLat,
                    SourceLong:SourceLong,
                    SourceAddress:SourceAddress
                },
                success: function(data) {
                    //console.log(data);exit();
                    if(status == 1){
                    $('#Attendance'+id).prop("checked",true);
                    $('#Attendance'+id).attr("disabled",true);
                    }
                    else{
                     $('#Attendance'+id).prop("checked",false);   
                     $('#Attendance'+id).attr("disabled",false);
                    }
                    
                }
            });

       
    }
    
    
    
    var map;
var directionsDisplay;
var geocoder = new google.maps.Geocoder();
var infowindow = new google.maps.InfoWindow();
var marker;
var marker2;
function initMap() {
currentLocation();
}
    
    function init() {
initMap();
}
    
    function currentLocation(){
     var SourceLat = $('#SourceLat').val();
    var SourceLong = $('#SourceLong').val();

    var latlng = new google.maps.LatLng(SourceLat, SourceLong);
    // This is making the Geocode request
    var geocoder = new google.maps.Geocoder();
    geocoder.geocode({ 'latLng': latlng },  (results, status) =>{
        if (status !== google.maps.GeocoderStatus.OK) {
           // alert(status);
        }
        // This is checking to see if the Geoeode Status is OK before proceeding
        if (status == google.maps.GeocoderStatus.OK) {
            console.log(results);
            var address = (results[0].formatted_address);
            $('#SourceAddress').val(address);
        }
    });

     if (marker)
        marker.setMap(null);
var myLatlng = new google.maps.LatLng(SourceLat,SourceLong);
var mapOptions = {
zoom: 18,
center: myLatlng,
mapTypeId: google.maps.MapTypeId.ROADMAP,
disableDefaultUI: true,
};

 map = new google.maps.Map(document.getElementById("map"), mapOptions);

var iconBase = 'icons/Webp.net-gifmaker(14).gif';
marker = new google.maps.Marker({
map: map,
 icon: {
   url: iconBase,
   size: new google.maps.Size(20, 80),
   scaledSize: new google.maps.Size(20, 80),
   anchor: new google.maps.Point(0, 50)
  },
position: myLatlng,
animation: google.maps.Animation.DROP,
draggable: true 
}); 


google.maps.event.addListener(marker, 'dragend', function (event) {
    var lat = this.getPosition().lat();
     var lang = this.getPosition().lng();

     var latlng = new google.maps.LatLng(lat, lang);
    // This is making the Geocode request
    var geocoder = new google.maps.Geocoder();
    geocoder.geocode({ 'latLng': latlng },  (results, status) =>{
        if (status !== google.maps.GeocoderStatus.OK) {
            //alert(status);
        }
        // This is checking to see if the Geoeode Status is OK before proceeding
        if (status == google.maps.GeocoderStatus.OK) {
            //console.log(results);
            var address = (results[0].formatted_address);
             //alert(address);
             $('#origin-input2').val(address);
        }
    });
    
     $('#SourceLat').val(parseFloat(lat).toFixed(7));
        $('#SourceLong').val(parseFloat(lang).toFixed(7));
});
 marker.addListener("click", toggleBounce);
}
</script>
<script>
    // load this code when the document has loaded

    document.addEventListener('DOMContentLoaded', function() {

        // get a reference to the remove button

        var button = document.querySelector('#remove-button');

        // listen to clicks on the remove button

        button.addEventListener('click', function() {

            // get the element with id 'my-cropper'

            var element = document.querySelector('#my-cropper');

            // find the cropper attached to the element

            var cropper = Slim.find(element);

            // call the remove method on the cropper

            cropper.remove();

        });

    });

    </script>

  <script>

    function handleImageRemoval(data) {

        // can't continue without server file name

        if (!data.server) { return; }

        // setup request and send

        var name = data.server.file;

        var url = 'example/async-remove.php';

        var xhr = new XMLHttpRequest();

        xhr.open('GET', url + (url.indexOf('?')===-1?'?':':') + 'name=' + name, true);

        xhr.send();

    }

    </script>
<script src="example/js/slim.kickstart.min.js"></script>
</body>

</html>