<?php include 'header.php' ?> 
    



        <!-- main page content -->
        <div class="main-container container top-20 maha-page maha-page--packages">
           <!-- Swiper -->
           
            <div class="row mb-3">
                <div class="col-12 px-0">
                    <div class="maha-page-header maha-page-header--solo text-center justify-content-center mb-4">
                        <div>
                            <h1 class="maha-page-title">Maha Buddy Pro</h1>
                            <p class="maha-page-sub">Upgrade to Prime — pick a plan below</p>
                        </div>
                    </div>
                    <div class="swiper-container cardswiper text-center">
                        <div class="swiper-wrapper">
                             <?php 
        $sql11 = "SELECT * FROM tbl_packages WHERE Status=1";
        $row11 = getList($sql11);
          foreach($row11 as $result){
            if($result['Period'] == '1'){
                  $Period = "Month";
                }
                else{
                  $Period = "Year";
                }
                $PkgId = $result['id'];
           ?> 
                            <div class="swiper-slide">
                                
                               <div class="card mb-3 maha-package-slide" style="min-height: 300px; border-radius: 18px; overflow: hidden; border: none; box-shadow: 0 8px 28px rgba(15,23,42,0.1);">
                                <div class="card-body p-2">
                                    <div style="border-radius: 12px;background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); padding-bottom: 8px; padding-top: 12px;">
                                        <h3 style="color: white;"><?php echo $result['Name'];?></h3>
                                    <!--<img src="../uploads/<?php echo $result['Photo'];?>" width="150px">-->
                                <?php
                                    $Amount = $result['Amount'];
                                   
                                ?>
                                    <h4 style="padding-top: 5px;color: #000; ">&#8377; <?php echo $Amount;?>
                                     </span></h4>
                                    <h5 style="color:#fff;" class="mb-2"><?php echo $result['Duration']." ".$Period; ?> </h5>
                                   
                              
                                    </div>

                                    <div style="padding: 10px;">
                                   
                                    
                                    
                                    <p class="text-secondary"><small><?php echo $result['Detail1']; ?></small></p>
                                
                                    <a href="#" onclick="addMoney('<?php echo $Amount;?>','<?php echo $userid;?>','<?php echo $MyPhone;?>','<?php echo $PkgId;?>')" class="btn btn-sm btn-default px-4 rounded" id="addtohome" >Subscribe Now</a>
                                  
                                    </div>
                                </div>
                            </div>
                            
                              
                            </div>
                             <?php } ?> 
                        </div>
                    </div>
                </div>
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
<script>
    function addMoney(amount,userid,phone,oid){
          
            var flag = 1;
            //alert(flag);
            Android.startPay(''+amount+'',''+userid+'',''+phone+'',''+oid+'',''+flag+'');
       }
</script>
</body>

</html>