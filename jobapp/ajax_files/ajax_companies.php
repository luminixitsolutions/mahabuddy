<?php 
session_start();
include_once '../config.php';
$userid = $_SESSION['User']['id'];
$sql = "SELECT * FROM tbl_users WHERE id='$userid'";
$row = getRecord($sql);
$MySkillId = $row['SkillId'];
$MyLattitude = $row['latitude'];
$MyLongitude = $row['longitude'];

 function distance($lat1, $lon1, $lat2, $lon2, $unit) {
  if (($lat1 == $lat2) && ($lon1 == $lon2)) {
    return 0;
  }
  else {
    $theta = $lon1 - $lon2;
    $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +  cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
    $dist = acos($dist);
    $dist = rad2deg($dist);
    $miles = $dist * 60 * 1.1515;
    $unit = strtoupper($unit);

    if ($unit == "K") {
      return ($miles * 1.609344);
    } else if ($unit == "N") {
      return ($miles * 0.8684);
    } else {
      return $miles;
    }
  }
}

if($_POST['action'] == 'companyList'){
    $dist = $_POST['km'];
    $sql = "SELECT *, ( 3959 * acos( cos( radians($MyLattitude) ) * cos( radians( latitude ) ) * cos( radians( longitude ) - radians($MyLongitude) ) + sin( radians($MyLattitude) ) * sin(radians(latitude)) ) ) AS distance FROM tbl_users HAVING Roll=3 ORDER BY distance";
    $rncnt = getRow($sql);?>
     <div class="row mb-2">
                <div class="col">
                    <h6 class="title"><?php echo $rncnt;?> Companies found!</h6>
                </div>
                <div class="col-auto">
                    <a href="#" class="small">View all</a>
                </div>
            </div>
            <?php 
    $row = getList($sql);
    foreach($row as $result){
        $vedlat = $result['latitude'];
        $vedlong = $result['longitude'];
        $tot_dist = round(distance($MyLattitude, $MyLongitude, $vedlat, $vedlong, "K"),1);   

         $sql2 = "SELECT * FROM tbl_post_jobs WHERE CompId='".$result['id']."' AND DeletStatus=0";
        $rncnt2 = getRow($sql2);
    ?>
 <div class="row mb-2">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush bg-none">
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-2" style="padding:0px 0px 0px 5px;">
                                            <div class="avatar avatar-60 shadow-sm card rounded-15 p-1">
                                                <?php if($result['Photo'] == ''){?>
                                                <img src="comp_logo.jpg" alt="" class="rounded-15" style="width:52px;height: 52px;">
                                            <?php } else {?>
                                                <img src="../uploads/<?php echo $result['Photo'];?>" alt="" class="rounded-15" style="width:52px;height: 52px;">
                                            <?php } ?>
                                                
                                            </div>
                                        </div>
                                        <div class="col-10 align-self-center" style="padding-left: 15px;">
                                           <a href="company-details.php?id=<?php echo $result['id'];?>"><?php echo $result['CompName'];?></a><br>
                                            
                                            <p class="text-secondary  mb-0" style="font-size:12px;"><?php echo $result['Address'];?></p>
                                            <p class="text-secondary size-12 mb-0" style="font-weight: 700;"><?php echo $tot_dist;?> km away</p>
                                    
                                            <a href="jobs.php?compid=<?php echo $result['id'];?>" class="btn btn-default btn-small shadow-sm " style="font-size: 12px;padding:5px 20px 5px 20px;">View <?php echo $rncnt2;?> Jobs <i class="nav-icon bi bi-arrow-right" style="font-size:12px;"></i></a> 
                                          </div>
                                      </div>
                                </li>
                                
                            </ul>
                        </div>
                    </div>
                </div>
            </div>       
<?php } } 

if($_POST['action'] == 'sliderCompanyList'){
    $dist = $_POST['km'];
    $sql = "SELECT *, ( 3959 * acos( cos( radians($MyLattitude) ) * cos( radians( latitude ) ) * cos( radians( longitude ) - radians($MyLongitude) ) + sin( radians($MyLattitude) ) * sin(radians(latitude)) ) ) AS distance FROM tbl_users HAVING distance < $dist AND Roll=3 ORDER BY distance";
    $rncnt = getRow($sql);?>
     <div class="row mb-2">
                <div class="col">
                    <h6 class="title"><?php echo $rncnt;?> Companies found!</h6>
                </div>
              
            </div>
          
    <?php 
    $row = getList($sql);
    foreach($row as $result){
         $vedlat = $result['latitude'];
        $vedlong = $result['longitude'];
        $tot_dist = round(distance($MyLattitude, $MyLongitude, $vedlat, $vedlong, "K"),1);   

        $sql2 = "SELECT * FROM tbl_post_jobs WHERE CompId='".$result['id']."' AND DeletStatus=0";
        $rncnt2 = getRow($sql2);
    ?>
    
    <div class="row mb-2">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush bg-none">
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-2" style="padding:0px 0px 0px 5px;">
                                            <div class="avatar avatar-60 shadow-sm card rounded-15 p-1">
                                                <?php if($result['Photo'] == ''){?>
                                                <img src="comp_logo.jpg" alt="" class="rounded-15" style="width:52px;height: 52px;">
                                            <?php } else {?>
                                                <img src="../uploads/<?php echo $result['Photo'];?>" alt="" class="rounded-15" style="width:52px;height: 52px;">
                                            <?php } ?>
                                                
                                            </div>
                                        </div>
                                        <div class="col-10 align-self-center" style="padding-left: 15px;">
                                           <a href="company-details.php?id=<?php echo $result['id'];?>"><?php echo $result['CompName'];?></a><br>
                                            
                                            <p class="text-secondary  mb-0" style="font-size:12px;"><?php echo $result['Address'];?></p>
                                            <p class="text-secondary size-12 mb-0" style="font-weight: 700;"><?php echo $tot_dist;?> km away</p>
                                    
                                            <a href="jobs.php?compid=<?php echo $result['id'];?>" class="btn btn-default btn-small shadow-sm " style="font-size: 12px;padding:5px 20px 5px 20px;">View <?php echo $rncnt2;?> Jobs <i class="nav-icon bi bi-arrow-right" style="font-size:12px;"></i></a> 
                                          </div>
                                      </div>
                                </li>
                                
                            </ul>
                        </div>
                    </div>
                </div>
            </div> 
<!--<div class="swiper-slide">
                                <div class="card shadow-sm mb-2">
                                    <div class="card-body">
                                        <div class="row">
                                        <div class="col-2" style="padding:0px 0px 0px 5px;">
                                            <div class="avatar avatar-60 shadow-sm card rounded-15 p-1">
                                              <?php if($result['Photo'] == ''){?>
                                                <img src="comp_logo.jpg" alt="" class="rounded-15" style="width:52px;height: 52px;">
                                            <?php } else {?>
                                                <img src="../uploads/<?php echo $result['Photo'];?>" alt="" class="rounded-15" style="width:52px;height: 52px;">
                                            <?php } ?>
                                            </div>
                                        </div>
                                        <div class="col-10 align-self-center" style="padding-left: 15px;">
                                           <a href="company-details.php?id=<?php echo $result['id'];?>"><?php echo $result['CompName'];?></a><br>
                                            
                                            <p class="text-secondary  mb-0" style="font-size:12px;"><?php echo $result['Address'];?></p>
                                            <p class="text-secondary size-12 mb-0" style="font-weight: 700;"><?php echo $tot_dist;?> km away</p>
                                    
                                            <a href="jobs.php?compid=<?php echo $result['id'];?>" class="btn btn-default btn-small shadow-sm " style="font-size: 12px;padding:5px 20px 5px 20px;">View <?php echo $rncnt2;?> Jobs <i class="nav-icon bi bi-arrow-right" style="font-size:12px;"></i></a> 
                                          </div>
                                      </div>
                                    </div>
                                </div>
                           </div>-->


<?php } ?>

 <?php }  
 
 
 if($_POST['action'] == 'followCompanyList'){
    $dist = $_POST['km'];
    $sql = "SELECT tu.* FROM tbl_follow_comp tfc INNER JOIN tbl_users tu ON tu.id=tfc.CompId WHERE tfc.UserId='$userid'";
    $rncnt = getRow($sql);?>
     <div class="row mb-2">
                <div class="col">
                    <h6 class="title"><?php echo $rncnt;?> Follow Companies</h6>
                </div>
                
            </div>
            <?php 
    $row = getList($sql);
    foreach($row as $result){
     
    ?>
 <div class="row mb-2">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush bg-none">
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-2" style="padding:0px 0px 0px 5px;">
                                            <div class="avatar avatar-60 shadow-sm card rounded-15 p-1">
                                                <?php if($result['Photo'] == ''){?>
                                                <img src="comp_logo.jpg" alt="" class="rounded-15" style="width:52px;height: 52px;">
                                            <?php } else {?>
                                                <img src="../uploads/<?php echo $result['Photo'];?>" alt="" class="rounded-15" style="width:52px;height: 52px;">
                                            <?php } ?>
                                                
                                            </div>
                                        </div>
                                        <div class="col-10 align-self-center" style="padding-left: 15px;">
                                           <a href="company-details.php?id=<?php echo $result['id'];?>"><?php echo $result['CompName'];?></a><br>
                                            
                                            <p class="text-secondary  mb-0" style="font-size:12px;"><?php echo $result['Address'];?></p>
                                            <p class="text-secondary size-12 mb-0" style="font-weight: 700;"><?php echo $tot_dist;?> km away</p>
                                    
                                            <a href="jobs.php?compid=<?php echo $result['id'];?>" class="btn btn-default btn-small shadow-sm " style="font-size: 12px;padding:5px 20px 5px 20px;">View <?php echo $rncnt2;?> Jobs <i class="nav-icon bi bi-arrow-right" style="font-size:12px;"></i></a> 
                                          </div>
                                      </div>
                                </li>
                                
                            </ul>
                        </div>
                    </div>
                </div>
            </div>       
<?php } } 
?>