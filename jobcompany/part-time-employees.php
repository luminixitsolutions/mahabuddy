<?php include 'header.php' ?> 
    



        <!-- main page content -->
        <div class="main-container container top-20 maha-page">
            <div class="maha-page-header maha-page-header--solo">
                <div>
                    <h1 class="maha-page-title">Part-time staff</h1>
                    <p class="maha-page-sub">Confirm daily availability</p>
                </div>
            </div>
            <div class="row g-3 maha-list-stack">
                <?php 
                    $sql = "SELECT tu.*,tc.Name As CatName FROM tbl_users tu LEFT JOIN tbl_category tc ON tc.id=tu.CatId WHERE tu.PartTimeStatus='1' AND tu.Roll=2";
                    $row = getList($sql);
                    foreach($row as $result){

                        $sql2 = "SELECT * FROM tbl_part_time_request WHERE UserId='".$result['id']."' AND CompId='$CompUserId'";
        $rncnt2 = getRow($sql2);
       
                ?>
                <div class="col-12 col-md-6 ">
                    <div class="card mb-0 maha-list-card">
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
                                    
                                    <h6><?php echo $result['Fname'];?></h6>
                                    <p class="mb-0">
                                        <?php if($result['Address']!=''){?>
                                    <small class="text-secondary"><?php echo $result['Address'];?></small><br><?php } if($result['CatName']!=''){?>
                                        <small class="text-secondary"><?php echo $result['CatName'];?></small><br><?php } ?>
                                    <small class="text-secondary"><?php echo $result['Phone'];?></small>
                                    </p>
                                    <?php  if($rncnt2 > 0){?>
                                        <div class="avatar avatar-40 p-1 shadow-sm shadow-success rounded-15" style="width: 160px;">
                                        <div class="icons bg-success text-white rounded-12" id="cngtxt<?php echo $result['id'];?>">
                                            Request Sent!
                                        </div>
                                    </div>
                                    <?php } else { ?>
                                      <a href="javascript:void(0)" onclick="sendPartTimeReq(<?php echo $result['id'];?>)">
                                    <div class="avatar avatar-40 p-1 shadow-sm shadow-success rounded-15" style="width: 160px;">
                                        <div class="icons bg-success text-white rounded-12" id="cngtxt<?php echo $result['id'];?>">
                                            Confirm For Today
                                        </div>
                                    </div></a>
                                <?php } ?>
                                </div>
                                <div class="col-auto align-self-center ps-0">
                                   <div class="avatar avatar-40 p-1 shadow-sm shadow-success rounded-15">
                                        <div class="icons bg-danger text-white rounded-12">
                                            <i class="bi bi-telephone-fill"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            <?php } ?>
                

                
            </div>

        </div>
        <!-- main page content ends -->

    </main>
    <!-- Page ends-->

  <?php include 'footer.php';?>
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
    <script>
        function sendPartTimeReq(uid){
              var action = "sendPartTimeReq";
    $.ajax({
    url:"ajax_files/ajax_users.php",
    method:"POST",
    data : {action:action,uid:uid},
    success:function(data)
    {
        if(data == 1){
        toastr.success('Request Sent!', 'Success', {timeOut: 1000});
        $('#cngtxt'+uid).html('Request Sent!');
        }
        else{
          toastr.error('Request Already Sent!', 'Success', {timeOut: 1000});
        $('#cngtxt'+uid).html('Request Sent!');  
        }
    }
    });
        }
    </script>
</body>

</html>