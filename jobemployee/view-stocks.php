<?php include 'header.php' ?> 
  
        <!-- main page content -->
        <div class="main-container container top-20">
            <!-- Chat list   -->
        <div class="col" style="width: 40%;float: right;">
                    <a href="add-stock.php" class="btn btn-default btn-lg shadow-sm w-100" style="padding: 5px;">Add Stock</a>
                </div><br><br>
           
<div class="row mb-3 gap-0">
                <div class="col">
                    <h6 class="title">Product Stocks</h6>
                </div>
            </div>
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush bg-none">
                                <?php 
                                    $sql = "SELECT tps.*,tp.Photo,tp.Name FROM tbl_product_stocks tps INNER JOIN tbl_products tp ON tps.ProdId=tp.id WHERE tps.CompId='$userid' AND tps.Main=0";
                                    $row = getList($sql);
                                    foreach($row as $result){
                                        if($result['Status'] == 'Cr'){
                                            $Status = "<span style='color:#58f558;'>Credit</span>";
                                        }
                                        else{
                                            $Status = "<span style='color:red;'>Debit</span>";
                                        }
                                ?>
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-44 shadow-sm border card rounded-15">
                                              <?php if($result['Photo']==''){?>
                                        <img src="no-image.jpeg" alt="" class="">
                                        <?php } else {?>
                                         <img src="../uploads/<?php echo $result['Photo'];?>" alt="" class="">   
                                        <?php } ?>
                                            </div>
                                        </div>
                                        <div class="col align-self-center ps-0">
                                         
                                            <p style="margin-bottom: 0px;"><?php echo $result['Name'];?></p>
                                           
                                            <p class="text-secondary size-10 mb-0"><span style="font-size: 15px;"><?php echo $result['Qty'];?> - <?php echo $Status;?></span> <br><br> Date : <?php echo date("d/m/Y", strtotime(str_replace('-', '/',$result['CreatedDate']))); ?> <br> <?php echo $result['Narration'];?></p>
                                        </div>
                                        <div class="col align-self-center text-end">
                                             <a href="add-stock.php?id=<?php echo $result['id'];?>"> <i class="bi bi-pencil"></i></a>&nbsp;&nbsp;
                                    <a href="#"> <i class="bi bi-trash"></i></a>
                                          
                                        </div>
                                    </div>
                                </li>
                            <?php } ?>
                               
                            </ul>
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

</body>

</html>