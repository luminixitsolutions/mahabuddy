<?php include 'header.php'; ?> 
   
        <!-- main page content -->
        <div class="main-container container top-20 maha-page">
            <div class="maha-page-header maha-page-header--solo">
                <div>
                    <h1 class="maha-page-title">My documents</h1>
                    <p class="maha-page-sub">Aadhaar, PAN &amp; uploads</p>
                </div>
            </div>
          <?php 
$id = $_GET['EmpId'];
$sql7 = "SELECT * FROM tbl_users WHERE id='$userid'";
$row7 = getRecord($sql7);
?>
            <div class="row">
                <div class="col-12 col-md-6 col-lg-4 mx-auto">
                    <div class="card maha-form-card mb-4">
                        <div class="card-body">
                          <form id="validation-form" method="post" autocomplete="off" action="" enctype="multipart/form-data">
                               

                            
                                <div class="form-floating mb-3">
                                   <!-- <input type="file" name="File1" class="form-control">
                <input type="hidden" name="OldFile1" value="<?php echo $row7['File1'];?>" id="OldFile1">-->
                                    <h7>Aadhar Card Front Side</h7>
                                    <?php if($row7['File1']=='') {} else{?>
  <div id="show_photo1" style="padding-top:5px;">
<img src="../uploads/<?php echo $row7['File1'];?>" alt="" class="img-fluid ticket-file-img" style="width: 64px;height: 64px;">&nbsp;&nbsp;
<!--<a href="javascript:void(0)" id="delete_photo" onclick="deletePhoto(<?php echo $_REQUEST['EmpId'];?>,'File1','1')"><i class="bi bi-trash"></i></a>-->
</div>
<?php } ?>
                                </div>

                                <div class="form-floating mb-3">
                                   <!-- <input type="file" name="File2" class="form-control">
                                    <input type="hidden" name="OldFile2" value="<?php echo $row7['File2'];?>" id="OldFile2">-->
                                    <h7>Aadhar Card Back Side</h7>
                                    <?php if($row7['File2']=='') {} else{?>
  <div id="show_photo2" style="padding-top:5px;">
<img src="../uploads/<?php echo $row7['File2'];?>" alt="" class="img-fluid ticket-file-img" style="width: 64px;height: 64px;">&nbsp;&nbsp;
<!--<a href="javascript:void(0)" id="delete_photo2"><i class="bi bi-trash"></i></a>-->
</div>
<?php } ?>
                                </div>

                                <div class="form-floating mb-3">
                                    <!--<input type="file" name="File3" class="form-control">
                                    <input type="hidden" name="OldFile3" value="<?php echo $row7['File3'];?>" id="OldFile3">-->
                                    <h7>Pan Card</h7>
                                    <?php if($row7['File3']=='') {} else{?>
  <div id="show_photo3" style="padding-top:5px;">
<img src="../uploads/<?php echo $row7['File3'];?>" alt="" class="img-fluid ticket-file-img" style="width: 64px;height: 64px;">&nbsp;&nbsp;
<!--<a href="javascript:void(0)" id="delete_photo3"><i class="bi bi-trash"></i></a>-->
</div>
<?php } ?>
                                </div>

                                <div class="form-floating mb-3">
                                    <!--<input type="file" name="File4" class="form-control">
                                    <input type="hidden" name="OldFile4" value="<?php echo $row7['File4'];?>" id="OldFile4">-->
                                    <h7>Passport Size Photo</h7>
                                    <?php if($row7['File4']=='') {} else{?>
  <div id="show_photo4" style="padding-top:5px;">
<img src="../uploads/<?php echo $row7['File4'];?>" alt="" class="img-fluid ticket-file-img" style="width: 64px;height: 64px;">&nbsp;&nbsp;
<!--<a href="javascript:void(0)" id="delete_photo4"><i class="bi bi-trash"></i></a>-->
</div>
<?php } ?>
                                </div>

                                <div class="form-floating mb-3">
                                    <!--<input type="file" name="File5" class="form-control">
                                    <input type="hidden" name="OldFile5" value="<?php echo $row7['File5'];?>" id="OldFile5">-->
                                    <h7>Experience Certificates</h7>
                                    <?php if($row7['File5']=='') {} else{?>
  <div id="show_photo5" style="padding-top:5px;">
<img src="../uploads/<?php echo $row7['File5'];?>" alt="" class="img-fluid ticket-file-img" style="width: 64px;height: 64px;">&nbsp;&nbsp;
<!--<a href="javascript:void(0)" id="delete_photo5"><i class="bi bi-trash"></i></a>-->
</div>
<?php } ?>
                                </div>

                                <div class="form-floating mb-3">
                                    <!--<input type="file" name="File6" class="form-control">
                                    <input type="hidden" name="OldFile6" value="<?php echo $row7['File6'];?>" id="OldFile6">-->
                                    <h7>Bank Statements</h7>
                                    <?php if($row7['File6']=='') {} else{?>
  <div id="show_photo6" style="padding-top:5px;">
<img src="../uploads/<?php echo $row7['File6'];?>" alt="" class="img-fluid ticket-file-img" style="width: 64px;height: 64px;">&nbsp;&nbsp;
<!--<a href="javascript:void(0)" id="delete_photo6"><i class="bi bi-trash"></i></a>-->
</div>
<?php } ?>
                                </div>

                                <div class="form-floating mb-3">
                                    <!--<input type="file" name="File7" class="form-control">
                                    <input type="hidden" name="OldFile7" value="<?php echo $row7['File7'];?>" id="OldFile7">-->
                                    <h7>Highest Qualification Degree</h7>
                                     <?php if($row7['File7']=='') {} else{?>
  <div id="show_photo7" style="padding-top:5px;">
<img src="../uploads/<?php echo $row7['File7'];?>" alt="" class="img-fluid ticket-file-img" style="width: 64px;height: 64px;">&nbsp;&nbsp;
<!--<a href="javascript:void(0)" id="delete_photo7"><i class="bi bi-trash"></i></a>-->
</div>
<?php } ?>
                                </div>

                                    <div class="form-floating mb-3">
                                    <!--<input type="file" name="File8" class="form-control">
                                    <input type="hidden" name="OldFile8" value="<?php echo $row7['File8'];?>" id="OldFile8">-->
                                    <h7>12th/Diploma Marksheet</h7>
                                    <?php if($row7['File8']=='') {} else{?>
  <div id="show_photo8" style="padding-top:5px;">
<img src="../uploads/<?php echo $row7['File8'];?>" alt="" class="img-fluid ticket-file-img" style="width: 64px;height: 64px;">&nbsp;&nbsp;
<!--<a href="javascript:void(0)" id="delete_photo8"><i class="bi bi-trash"></i></a>-->
</div>
<?php } ?>
                                </div>

                                <div class="form-floating mb-3">
                                    <!--<input type="file" name="File9" class="form-control">
                                    <input type="hidden" name="OldFile9" value="<?php echo $row7['File9'];?>" id="OldFile9">-->
                                    <h7>10th Marksheet</h7>
                                    <?php if($row7['File9']=='') {} else{?>
  <div id="show_photo9" style="padding-top:5px;">
<img src="../uploads/<?php echo $row7['File9'];?>" alt="" class="img-fluid ticket-file-img" style="width: 64px;height: 64px;">&nbsp;&nbsp;
<!--<a href="javascript:void(0)" id="delete_photo9"><i class="bi bi-trash"></i></a>-->
</div>
<?php } ?>
                                </div>

                               

                                

                              
                               

                                 <input type="hidden" name="action" id="action" value="EmpDocuments">
                                 <input type="hidden" name="id" id="id" value="<?php echo $userid;?>"/> 
                           
                           <!-- <div class="d-grid">
                                <button type="submit" id="submit" class="btn btn-lg btn-default shadow-sm">Submit</button></div>-->
                                
                            </form><br><br>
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
        function empFiles(id){
            window.location.href="employee-documents.php?EmpId="+id;
        }
        function deletePhoto(empid,file,srno){
             var action = "deletePhoto";
                var Photo = $('#OldFile'+srno).val();
                $.ajax({
                    url: "ajax_files/ajax_employee.php",
                    method: "POST",
                    data: {
                        action: action,
                        id: empid,
                        Photo: Photo,
                        file:file
                    },
                    success: function(data) {
                        toastr.success('Deleted Successfully', 'Success', {timeOut: 1000});
                        $('#show_photo'+srno).hide();
                        $('#OldFile'+srno).val('');
                    }
                });
        }
        $(document).ready(function() {
         $('#validation-form').on('submit', function(e){
      e.preventDefault();    
      var id = $('#id').val();
         $.ajax({  
                url :"ajax_files/ajax_employee.php",  
                method:"POST",  
                data:new FormData(this),  
                contentType:false,  
                processData:false,  
                 beforeSend:function(){
     $('#submit').attr('disabled','disabled');
     $('#submit').text('Please Wait...');
    },
                success:function(data){ 
                   //alert(data);exit();
                    if(data == 1){
                      
                      toastr.success('Documents Uploaded Successfully', 'Success', {timeOut: 1000});
                       setTimeout(function(){  
                        window.location.href="employee-documents.php?EmpId="+id;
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