<?php include 'header.php'; ?> 
   
        <!-- main page content -->
        <div class="main-container container top-20 maha-page maha-page--form">
          <?php 
$id = $_GET['id'];
$sql7 = "SELECT * FROM tbl_product_stocks WHERE id='$id'";
$row7 = getRecord($sql7);
?>
            <div class="maha-page-header maha-page-header--solo">
                <div>
                    <h1 class="maha-page-title"><?php echo $id ? 'Edit stock' : 'Add stock'; ?></h1>
                    <p class="maha-page-sub">Product quantity</p>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-md-6 col-lg-5 mx-auto">
                    <div class="card maha-form-card mb-4">
                        <div class="card-body">
                          <form id="validation-form" method="post" autocomplete="off" action="" enctype="multipart/form-data">
                                
                                  <div class="form-floating mb-3">
                                     <select class="form-select form-control" id="ProdId" name="ProdId" required onchange="availStock(this.value)">
                                               <option selected="" value ="">Select Product</option>
                                    <?php 
                                      $sql = "SELECT * FROM tbl_products";
                                        $row = getList($sql);
                                        foreach($row as $result){
                                    ?>
                                      <option <?php if($row7['ProdId']==$result['id']){ ?> selected <?php } ?> value="<?php echo $result['id']; ?>"><?php echo $result['Name']; ?></option>
                                    <?php } ?>
                                </select>
                                    
                                    <label for="select">Product Name <span class="text-danger">*</span></label>
                                </div>
                                

                                <div class="form-floating mb-3">
                                    <input type="number" id="AvailQty" class="form-control"
                                                placeholder="" value="" readonly>
                                    <label for="pincode">Avail Qty </label>
                                </div>

                                <div class="form-floating mb-3">
                                    <input type="number" name="Qty" class="form-control"
                                                placeholder="" value="<?php echo $row7["Qty"]; ?>" required>
                                    <label for="pincode">Qty <span class="text-danger">*</span></label>
                                </div>

                                <div class="form-floating mb-3">
                                    <input type="date" name="CreatedDate" class="form-control"
                                                placeholder="" value="<?php echo $row7["CreatedDate"]; ?>" required>
                                    <label for="pincode">Date <span class="text-danger">*</span></label>
                                </div>

                             
                                <div class="form-floating mb-3">
                                     <select class="form-select form-control" id="Status" name="Status" required>
                                                <option selected="" disabled="" value="">Status</option>
                                                <option value="Cr" <?php if($row7["Status"]=='Cr') {?> selected
                                                    <?php } ?>>Credit</option>
                                                <option value="Dr" <?php if($row7["Status"]=='Dr') {?> selected
                                                    <?php } ?>>Debit</option>
                                            </select>
                                    
                                    <label for="select2">Status <span class="text-danger">*</span></label>
                                </div>

                                 <div class="form-floating mb-3">
                                    <textarea name="Narration" id="Narration" class="form-control"
                                                placeholder="" required><?php echo $row7['Narration'];?></textarea>
                                    <label for="pincode">Narration <span class="text-danger">*</span></label>
                                </div>

                                 <input type="hidden" name="action" id="action" value="SaveProductStock">
                                 <input type="hidden" name="id" id="id" value="<?php echo $_GET['id'];?>"/> 
                           <input type="hidden" name="CompId" id="CompId" value="<?php echo $CompUserId;?>"/> 
                            <div class="d-grid">
                                <button type="submit" id="submit" class="btn btn-lg btn-default shadow-sm">Submit</button></div>
                            </form>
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
    <script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script> 

    <script>
        function availStock(pid){
          var action = 'availStock';
          $.ajax({
          type: "POST",
          url: "ajax_files/ajax_products.php",
           data:{action:action,pid:pid},  
          success: function(data){
              $('#AvailQty').val(data);
          }
      });
        }
        $(document).ready(function() {
            var ProdId = $('#ProdId').val();
            availStock(ProdId);
         $('#validation-form').on('submit', function(e){
      e.preventDefault();    
         $.ajax({  
                url :"ajax_files/ajax_products.php",  
                method:"POST",  
                data:new FormData(this),  
                contentType:false,  
                processData:false,  
                 beforeSend:function(){
     $('#submit').attr('disabled','disabled');
     $('#submit').text('Please Wait...');
    },
                success:function(data){ 
                   // alert(data);
                    if(data == 1){
                      
                      toastr.success('Record Saved Successfully', 'Success', {timeOut: 1000});
                       setTimeout(function(){  
                        window.location.href="products.php";
                    }, 2000); 
                    }
                    else{
                     toastr.error('Request Not Sent Try Again!!!', 'Error', {timeOut: 1000});
                    }
                 
                      $('#submit').attr('disabled',false);
                       $('#submit').text('Save');
                       
                }  
           })  


  });
         });
    </script>
</body>

</html>