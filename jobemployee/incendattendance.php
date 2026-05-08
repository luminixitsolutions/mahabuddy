<div class="modal fade" id="menumodal3" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content shadow">
                <div class="modal-body">
                    <h3 class="mb-4"><span class="text-secondary fw-light">End</span> Attendance!</h3>
                    
                    <div class="row justify-content-center mb-4">
                              <form id="validation-form2" method="post" autocomplete="off" enctype="multipart/form-data">

        <input type="hidden" name="date" id="CreatedDate" value="<?php echo date('Y-m-d');?>">
      <div class="form-group float-label active">
      <label class="form-control-label">Upload Selfi</label>                     
        <div class="slim" data-service="example/async.php?Roll=2" data-did-remove="handleImageRemoval">
        <input type="file" name="slim[]" id="Photo" name="car3_logo" class="input_css"/>
    </div>


                                                        
                        </div>
                        <br>
                        <div class="row">
                                        
                        <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 col-6 ">
                            <div class="form-floating mb-3">
                                    <input type="date" class="form-control"
                                                placeholder="" value="<?php echo date('Y-m-d');?>" readonly>
                                    <label for="pincode">Date <span class="text-danger">*</span></label>
                                </div>
                        
                    </div>
                    
                    <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 col-6 ">
                        <div class="form-floating mb-3">
                                    <input type="text" class="form-control"
                                                placeholder="" value="<?php echo date('h:i a');?>" readonly>
                                    <label for="pincode">Time <span class="text-danger">*</span></label>
                                </div>
                       
                    </div>
                    
                    <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 col-6 ">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" placeholder="" value="<?php echo $MyLattitude;?>" readonly>
                            <label for="pincode">Latitude <span class="text-danger">*</span></label>
                        </div>
                      
                    </div>
                    
                    <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 col-6 ">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" placeholder="" value="<?php echo $MyLongitude;?>" readonly>
                            <label for="pincode">Longitude <span class="text-danger">*</span></label>
                        </div>
                        
                    </div>
                    </div>
<input type="hidden" name="userid" value="<?php echo $_SESSION['User']['id']; ?>" id="userid">  
                      <input type="hidden" name="action" value="takeAttendance2" id="action">  
                    
                        <button class="btn btn-default btn-sm shadow-sm w-50" type="submit" id="submit2">Submit</button>
                   
                </form>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>