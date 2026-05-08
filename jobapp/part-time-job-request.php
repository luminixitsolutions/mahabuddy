<?php include 'headerin.php' ?> 
    



        <!-- main page content -->
        <div class="main-container container top-20 maha-page">
            <!-- Chat list   -->
           <div class="col">
                    <h6 class="title">Today Job Requests  <a href="all-part-time-job-request.php" style="float:right;">View All</a></h6>
                   
                </div><br>
            <div class="row">
                <?php 
                $sql = "SELECT tu.*,tp.id AS ReqId,tp.CreatedDate AS ReqDate,tp.Status AS ReqStatus FROM tbl_part_time_request tp LEFT JOIN tbl_users tu ON tu.id=tp.CompId WHERE tp.UserId='$userid' AND tp.CreatedDate='".date('Y-m-d')."' ORDER BY tp.CreatedDate DESC";
                    $row = getList($sql);
                    foreach($row as $result){

                ?>
                <div class="col-12 col-md-6 ">
                    <div class="card mb-3 maha-list-card">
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
                                        <?php if($result['Address']!=''){?>
                                    <small class="text-secondary"><?php echo $result['Address'];?></small><br><?php } if($result['CatName']!=''){?>
                                        <small class="text-secondary"><?php echo $result['CatName'];?></small><br><?php } ?>
                                    <small class="text-secondary">Work Dt : <?php echo date("d/m/Y", strtotime(str_replace('-', '/',$result['ReqDate'])));?></small>
                                    </p>

                                   <?php if($result['ReqStatus'] == 1){?>
                                    <div class="avatar avatar-40 p-1 shadow-sm shadow-success rounded-15" style="width: 160px;">
                                        <div class="icons bg-success text-white rounded-12">
                                            Accepted
                                        </div>
                                    </div>
                                    <?php } else if($result['ReqStatus'] == 2){?>
                                        <div class="avatar avatar-40 p-1 shadow-sm shadow-success rounded-15" style="width: 160px;">
                                        <div class="icons bg-danger text-white rounded-12">
                                            Rejected
                                        </div>
                                    </div>
                                <?php } ?>

                                <div class="avatar avatar-40 p-1 shadow-sm shadow-success rounded-15" style="width: 160px;display: none;" id="accept<?php echo $result['ReqId'];?>">
                                        <div class="icons bg-success text-white rounded-12">
                                            Accepted
                                        </div>
                                    </div>

                                     <div class="avatar avatar-40 p-1 shadow-sm shadow-success rounded-15" style="width: 160px;display: none;" id="reject<?php echo $result['ReqId'];?>">
                                        <div class="icons bg-danger text-white rounded-12">
                                            Rejected
                                        </div>
                                    </div>

                                </div>
                                <div class="col-auto align-self-center ps-0">
                                   <div class="avatar avatar-40 p-1 shadow-sm shadow-success rounded-15">
                                        <div class="icons bg-info text-white rounded-12">
                                            <i class="bi bi-telephone-fill"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php if($result['ReqStatus'] == 0){?>
                            <div class="row" id="statuszero<?php echo $result['ReqId'];?>">
                                            <div class="col-6">
                                      <a href="javascript:void(0)" onclick="acceptPartTimeReq(<?php echo $result['ReqId'];?>,'1')">
                                    <div class="avatar avatar-40 p-1 shadow-sm shadow-success rounded-15" style="width: 160px;">
                                        <div class="icons bg-success text-white rounded-12" id="cngtxt<?php echo $result['ReqId'];?>">
                                            Accept
                                        </div>
                                    </div></a>
                                </div>
                                    <div class="col-6">
                                    <a href="javascript:void(0)" onclick="acceptPartTimeReq(<?php echo $result['ReqId'];?>,'2')">
                                    <div class="avatar avatar-40 p-1 shadow-sm shadow-success rounded-15" style="width: 160px;">
                                        <div class="icons bg-danger text-white rounded-12" id="cngtxt<?php echo $result['ReqId'];?>">
                                            Reject
                                        </div>
                                    </div></a>
                                    </div>
                                    </div>
                                <?php } ?>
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
        function acceptPartTimeReq(reqid,status){
              var action = "acceptPartTimeReq";
    $.ajax({
    url:"ajax_files/ajax_users.php",
    method:"POST",
    data : {action:action,reqid:reqid,status:status},
    success:function(data)
    {
        if(data == 1){
        toastr.success('Request Accepted! For Further Info contact company', 'Accepted', {timeOut: 2000});
        $('#statuszero'+reqid).hide();
        $('#accept'+reqid).show();
        }
        else{
          toastr.error('Request Rejected!', 'Rejected', {timeOut: 2000});
        $('#statuszero'+reqid).hide();
        $('#reject'+reqid).show();
        }
    }
    });
        }
    </script>
</body>

</html>