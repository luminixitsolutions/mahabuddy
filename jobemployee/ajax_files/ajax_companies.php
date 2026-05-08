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
                                           <?php echo $result['CompName'];?><br>
                                            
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
            <div class="swiper-wrapper">
    <?php 
    $row = getList($sql);
    foreach($row as $result){
         $vedlat = $result['latitude'];
        $vedlong = $result['longitude'];
        $tot_dist = round(distance($MyLattitude, $MyLongitude, $vedlat, $vedlong, "K"),1);   

        $sql2 = "SELECT * FROM tbl_post_jobs WHERE CompId='".$result['id']."' AND DeletStatus=0";
        $rncnt2 = getRow($sql2);
    ?>
<div class="swiper-slide">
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
                                           <?php echo $result['CompName'];?><br>
                                            
                                            <p class="text-secondary  mb-0" style="font-size:12px;"><?php echo $result['Address'];?></p>
                                            <p class="text-secondary size-12 mb-0" style="font-weight: 700;"><?php echo $tot_dist;?> km away</p>
                                    
                                            <a href="jobs.php?compid=<?php echo $result['id'];?>" class="btn btn-default btn-small shadow-sm " style="font-size: 12px;padding:5px 20px 5px 20px;">View <?php echo $rncnt2;?> Jobs <i class="nav-icon bi bi-arrow-right" style="font-size:12px;"></i></a> 
                                          </div>
                                      </div>
                                    </div>
                                </div>
                           </div>


<?php } ?>
 </div>
 <?php } 

 if($_POST['action'] == 'EditProfile'){
    $id = $_POST['id'];
    $CompName = addslashes(trim($_POST['CompName']));
$CompSize = addslashes(trim($_POST['CompSize']));
$FoundedIn = addslashes(trim($_POST['FoundedIn']));
$Phone = $_POST['Phone'];
$EmailId = $_POST['EmailId'];
$Phone2 = $_POST['Phone2'];
$Password = $_POST['Password'];
$Gender = addslashes($_POST['Gender']);
$Day = addslashes($_POST['Day']);
$Month = addslashes($_POST['Month']);
$Year = addslashes($_POST['Year']);
$Subjects = addslashes($_POST['Subjects']);
$CountryId = addslashes($_POST['CountryId']);
$StateId = addslashes($_POST['StateId']);
$CityId = addslashes($_POST['CityId']);
$Address = addslashes(trim($_POST['Address']));
$Pincode = trim($_POST['Pincode']);
$Status = $_POST['Status'];
$Best = $_POST['Best'];
$Website = addslashes(trim($_POST['Website']));
$ShortDetails = addslashes(trim($_POST['ShortDetails']));
$Details = addslashes(trim($_POST['Details']));
$Industry = addslashes(trim($_POST['Industry']));
$VideoLink1 = addslashes(trim($_POST['VideoLink1']));
$VideoLink2 = addslashes(trim($_POST['VideoLink2']));
$VideoLink3 = addslashes(trim($_POST['VideoLink3']));
$VideoLink4 = addslashes(trim($_POST['VideoLink4']));
$CreatedDate = date('Y-m-d');

 function php_slug($string)  
     {  
          $slug = preg_replace('/[^a-z0-9-]+/', '-', trim(strtolower($string)));  
          return $slug;  
     }

 $url = php_slug($CompName);

$randno = rand(1,100);
$src = $_FILES['Photo']['tmp_name'];
$fnm = substr($_FILES["Photo"]["name"], 0,strrpos($_FILES["Photo"]["name"],'.')); 
$fnm = str_replace(" ","_",$fnm);
$ext = substr($_FILES["Photo"]["name"],strpos($_FILES["Photo"]["name"],"."));
$dest = '../../uploads/'. $randno . "_".$fnm . $ext;
$imagepath =  $randno . "_".$fnm . $ext;
if(move_uploaded_file($src, $dest))
{
$Photo = $imagepath ;
} 
else{
    $Photo = $_POST['OldPhoto'];
}

$randno2 = rand(1,100);
  $src2 = $_FILES['Photo2']['tmp_name'];
  $fnm2 = substr($_FILES["Photo2"]["name"], 0,strrpos($_FILES["Photo2"]["name"],'.')); 
  $fnm2 = str_replace(" ","_",$fnm2);
  $ext2 = substr($_FILES["Photo2"]["name"],strpos($_FILES["Photo2"]["name"],"."));
  $dest2 = '../../uploads/'. $randno2 . "_".$fnm2 . $ext2;
  $imagepath2 =  $randno2 . "_".$fnm2 . $ext2;
  if(move_uploaded_file($src2, $dest2))
  {
  $Photo2 = $imagepath2 ;
  } 
  else{
  $Photo2 = $_POST['OldPhoto2'];
  }

  $sql = "UPDATE tbl_users SET CompName='$CompName',CompSize='$CompSize',FoundedIn='$FoundedIn',EmailId='$EmailId',Password='$Password',Phone2='$Phone2',CountryId='$CountryId',StateId='$StateId',CityId='$CityId',Address='$Address',Pincode='$Pincode',Photo='$Photo',Photo2='$Photo2',VideoLink1='$VideoLink1',VideoLink2='$VideoLink2',VideoLink3='$VideoLink3',VideoLink4='$VideoLink4',Website='$Website',ShortDetails='$ShortDetails',Details='$Details',Best='$Best',Industry='$Industry',ModifiedBy='$user_id',ModifiedDate='$CreatedDate' WHERE id='$id'";
$conn->query($sql);
$CustId = $id;
if (isset($_FILES['Files'])) {
    $errors = array();
    foreach ($_FILES['Files']['tmp_name'] as $key => $tmp_name) {
        $file_name = $key . $_FILES['Files']['name'][$key];
        $file_size = $_FILES['Files']['size'][$key];
        $file_tmp = $_FILES['Files']['tmp_name'][$key];
        $file_type = $_FILES['Files']['type'][$key];
        $FileName = $_FILES['Files']['name'][$key];
        
        if ($file_size > 2097152) {
            $errors[] = 'File size must be less than 2 MB';
        }
        if ($file_name == '0' || $file_size == '0') {} else {
             $query = "INSERT into tbl_multiple_images SET UserId='$CustId',Files='$file_name'";
            $desired_dir = "../../uploads/";
            if (empty($errors) == true) {
                if (is_dir($desired_dir) == false) {
                    mkdir("$desired_dir", 0700); // Create directory if it does not exist
                }
                if (is_dir("$desired_dir/" . $file_name) == false) {
                    move_uploaded_file($file_tmp, "../../uploads/" . $file_name);
                } else {
                    // rename the file if another one exist
                    $new_dir = "../../uploads/" . $file_name . time();
                    rename($file_tmp, $new_dir);
                }
                $conn->query($query);
            } else {
                print_r($errors);
            }
        }
        if (empty($error)) {
           
           
        }
    }
}   
echo "<script>window.location.href='../edit-profile.php';</script>";
 }
?>