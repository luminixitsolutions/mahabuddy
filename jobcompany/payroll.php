<?php include 'header.php' ?> 
  
        <!-- main page content -->
        <div class="main-container container top-20 maha-page maha-page--form">
            <div class="maha-page-header maha-page-header--solo">
                <div>
                    <h1 class="maha-page-title">Payroll</h1>
                    <p class="maha-page-sub">Filter by employee &amp; date range</p>
                </div>
            </div>

 <form id="validation-form" method="post" enctype="multipart/form-data" action="">
             <div class="row">
<div class="col-12 col-md-6 col-lg-4 mx-auto">
                          <div class="form-floating mb-3">
                                     <select class="form-select form-control" id="UserId" name="UserId" >
                                               <option selected="" value="">All</option>
    <?php 
      $sql = "SELECT * FROM tbl_users WHERE CompId='$CompUserId' AND Roll=6";
                    $row = getList($sql);
                    foreach($row as $result){
    ?>
      <option <?php if($_REQUEST['UserId']==$result['id']){ ?> selected <?php } ?> value="<?php echo $result['id']; ?>"><?php echo $result['Fname']; ?></option>
    <?php } ?>
</select>
                                    
                                    <label for="select">Employee <span class="text-danger">*</span></label>
                                </div>
                                </div>

<div class="col-6 col-md-6 col-lg-4 mx-auto">
                                <div class="form-floating mb-3">
                                    <input type="date" name="FromDate" class="form-control"
                                                placeholder="" value="<?php echo $_REQUEST["FromDate"]; ?>">
                                    <label for="pincode">From Date</label>
                                </div>
</div>

<div class="col-6 col-md-6 col-lg-4 mx-auto">
                                <div class="form-floating mb-3">
                                    <input type="date" name="ToDate" class="form-control"
                                                placeholder="" value="<?php echo $_REQUEST["ToDate"]; ?>">
                                    <label for="pincode">To Date</label>
                                </div>
                                </div>


                                <div class="col-6 col-md-6 col-lg-4 mx-auto">
                                     <div class="form-floating mb-3">
 <button type="submit" class="btn btn-default btn-lg shadow-sm w-100" id="submit">Search</button>
</div>
</div>
                                       
                                </div>
                            </form>
            <div class="row">
             
                <div class="card-datatable table-responsive" style="overflow-x: auto;">
<table id="example" class="table table-striped table-bordered" style="width:100%">
         <thead>
            <tr>
               <th nowrap="">Executive Name</th>
               <?php 
               $sql = "SELECT DISTINCT(CreatedDate) AS CreatedDate FROM tbl_attendance WHERE Status IN (1,0) AND Type=2";
               if($_POST['UserId']){
                $UserId = $_POST['UserId'];
                if($UserId == 'all'){
                    $sql.= " ";
                }
                else{
                $sql.= " AND UserId='$UserId'";
                }
            }
               if($_POST['FromDate']){
                $FromDate = $_POST['FromDate'];
                $sql.= " AND CreatedDate>='$FromDate'";
                }
                if($_POST['ToDate']){
                    $ToDate = $_POST['ToDate'];
                    $sql.= " AND CreatedDate<='$ToDate'";
                }

                $sql.= " ORDER BY CreatedDate";
                //echo $sql;
               $row = getList($sql);
               foreach($row as $result){
               ?>
                <th><?php echo date("d/m", strtotime(str_replace('-', '/',$result['CreatedDate']))); ?></th> 
               <?php } ?>
             
                <th>Total</th>
                <th>Sundays</th>
              <!--   <th>Late Marks</th> -->
              <th nowrap="">Net Days</th>
              <th>Salary</th>
               
            </tr>
        </thead>
        <tbody>
            <?php 
           
            $i=1;
            $sql = "SELECT tu.id,tu.Fname,tu.PerDaySalary FROM tbl_attendance ta INNER JOIN tbl_users tu ON tu.id=ta.UserId WHERE tu.Status=1 AND tu.Roll IN(6) AND tu.CompId='$CompUserId'
                    ";
            if($_POST['UserId']){
                $UserId = $_POST['UserId'];
                if($UserId == 'all'){
                    $sql.= " ";
                }
                else{
                $sql.= " AND ta.UserId='$UserId'";
                }
            }
               if($_POST['FromDate']){
                $FromDate = $_POST['FromDate'];
                $sql.= " AND ta.CreatedDate>='$FromDate'";
                }
                if($_POST['ToDate']){
                    $ToDate = $_POST['ToDate'];
                    $sql.= " AND ta.CreatedDate<='$ToDate'";
                }        
            $sql.=" GROUP BY ta.UserId ORDER BY tu.Fname";    
            //echo $sql;
            $res = $conn->query($sql);
            while($row = $res->fetch_assoc())
            {
                
               
            $sql3 = "SELECT SUM(Status) As TotPresent,SUM(Latemark) AS Latemark FROM tbl_attendance WHERE UserId='".$row['id']."' AND Status=1 AND Type=2";
                if($_POST['UserId']){
                $UserId = $_POST['UserId'];
                if($UserId == 'all'){
                    $sql3.= " ";
                }
                else{
                $sql3.= " AND UserId='$UserId'";
                }
            }
                if($_POST['FromDate']){
                $FromDate = $_POST['FromDate'];
                $sql3.= " AND CreatedDate>='$FromDate'";
                }
                if($_POST['ToDate']){
                    $ToDate = $_POST['ToDate'];
                    $sql3.= " AND CreatedDate<='$ToDate'";
                }
                $sql3.=" ";
                //echo $sql3;
                $row33 = getRecord($sql3);
                if($row33['TotPresent']>0){
                    $TotPresent = $row33['TotPresent'];
                }
                else{
                    $TotPresent = 0;
                }
                if($row33['Latemark']>0){
                    $Latemark = $row33['Latemark'];
                }
                else{
                    $Latemark = 0;
                }
           
                

                $sql4 = "SELECT MIN(CreatedDate) AS StartDate,MAX(CreatedDate) AS EndDate FROM tbl_attendance WHERE UserId='".$row['id']."' AND Type=2";
                if($_POST['FromDate']){
                $FromDate = $_POST['FromDate'];
                $sql4.= " AND CreatedDate>='$FromDate'";
                }
                if($_POST['ToDate']){
                    $ToDate = $_POST['ToDate'];
                    $sql4.= " AND CreatedDate<='$ToDate'";
                }
                $row4 = getRecord($sql4);
                $StartDate = $row4['StartDate'];
                $EndDate = $row4['EndDate'];
 $sundays=0; /*for($i2=$StartDate;$i2<=$EndDate;$i2++) { $day=date("N",strtotime($i2)); if($day==7) { $sundays++; } } */
               
             ?>
            <tr>
              
               <td><?php echo $row['Fname']; ?></td> 
                <?php 
                 $sql2 = "SELECT DISTINCT(CreatedDate) AS CreatedDate FROM tbl_attendance WHERE Status IN (1,0) AND Type=2";
                 if($_POST['UserId']){
                $UserId = $_POST['UserId'];
                if($UserId == 'all'){
                    $sql2.= " ";
                }
                else{
                $sql2.= " AND UserId='$UserId'";
                }
            }
               if($_POST['FromDate']){
                $FromDate = $_POST['FromDate'];
                $sql2.= " AND CreatedDate>='$FromDate'";
                }
                if($_POST['ToDate']){
                    $ToDate = $_POST['ToDate'];
                    $sql2.= " AND CreatedDate<='$ToDate'";
                }

                $sql2.= " ORDER BY CreatedDate";
                 $row2 = getList($sql2);
               foreach($row2 as $result){
                $sql33 = "SELECT * FROM tbl_attendance WHERE UserId='".$row['id']."' AND CreatedDate='".$result['CreatedDate']."' AND Type=2";
                if($_POST['FromDate']){
                $FromDate = $_POST['FromDate'];
                $sql33.= " AND CreatedDate>='$FromDate'";
                }
                if($_POST['ToDate']){
                    $ToDate = $_POST['ToDate'];
                    $sql33.= " AND CreatedDate<='$ToDate'";
                }
               $rncnt3 = getRow($sql33);
               if($rncnt3 > 0){ 
                $row3 = getRecord($sql33);
               ?>
                 <td><?php echo $row3['Status'];?></td>
              <?php }  else{ ?>
                <td>0</td>
              <?php } } ?>
            <td><?php echo $TotPresent;?></td>
            <td><?php echo $sundays;?></td>
           <!--    <td><?php echo $Latemark;?></td> -->
            <td><?php echo $sundays+$TotPresent;?></td>
             <td><?php echo $row['PerDaySalary']*($sundays+$TotPresent);?></td>
            </tr>
           <?php $i++;} ?>

          
        </tbody>
    </table>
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