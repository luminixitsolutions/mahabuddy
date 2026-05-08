<?php include 'header.php' ?> 
    <link rel="stylesheet" href="example/css/slim.min.css">
  

     <!-- main page content -->
        <div class="main-container container top-20 maha-page">
            <div class="maha-page-header maha-page-header--solo">
                <div>
                    <h1 class="maha-page-title">Attendance</h1>
                    <p class="maha-page-sub">Filter by employee</p>
                </div>
            </div>

             <div class="row">
<div class="col-12 col-md-6 col-lg-5 mx-auto">
                          <div class="card maha-filter-card mb-3"><div class="card-body p-3">
                          <div class="form-floating mb-0">
                                     <select class="form-select form-control" id="EmpId" name="EmpId" required onchange="getEmpAttendance(this.value)">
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
            <?php 
            $i=1;
            $sql7 = "SELECT ta.*,tu.Fname FROM tbl_attendance ta INNER JOIN tbl_users tu ON ta.UserId=tu.id WHERE tu.CompId='$CompUserId'";
            if($_REQUEST['EmpId'] != ''){
                $sql7.=" AND ta.UserId='".$_REQUEST['EmpId']."'";
            }
            $sql7.="  GROUP BY ta.CreatedDate ORDER BY ta.CreatedDate DESC";
$rncnt7 = getRow($sql7);
$row7 = getRecord($sql7);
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
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="row">
                                 <span class="text-color-theme fw-medium" style="text-align:center;"><?php echo $result['Fname'];?></span>
                                <span class="text-color-theme fw-medium" style="text-align:center;font-size: 12px;"><?php echo date("d/m/Y", strtotime(str_replace('-', '/',$result['CreatedDate']))); ?></span>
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
    <script type="text/javascript">
        function getEmpAttendance(empid){
                window.location.href='view-attendance.php?EmpId='+empid;    
        }
    </script>
</body>

</html>