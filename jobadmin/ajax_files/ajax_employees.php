<?php
session_start();
include_once '../config.php';
$user_id = $_SESSION['Admin']['id'];
if($_POST['action'] == 'Save'){
$id = $_POST['id'];
$Fname = addslashes(trim($_POST['Fname']));
$Mname = addslashes(trim($_POST['Mname']));
$Lname = addslashes(trim($_POST['Lname']));
$Phone = $_POST['Phone'];
$EmailId = $_POST['EmailId'];
$Phone2 = $_POST['Phone2'];
$Password = $_POST['Password'];
$Gender = addslashes($_POST['Gender']);
$Day = addslashes($_POST['Day']);
$Month = addslashes($_POST['Month']);
$Year = addslashes($_POST['Year']);
$CountryId = addslashes($_POST['CountryId']);
$StateId = addslashes($_POST['StateId']);
$CityId = addslashes($_POST['CityId']);
$Address = addslashes(trim($_POST['Address']));
$Pincode = trim($_POST['Pincode']);
$Education = addslashes(trim($_POST['Education']));
$College = addslashes(trim($_POST['College']));
$Occupation = addslashes(trim($_POST['Occupation']));
$MaritalStatus = addslashes(trim($_POST['MaritalStatus']));
$CatId = addslashes(trim($_POST['CatId']));
$BatchId = addslashes(trim($_POST['BatchId']));
$StartDate = addslashes(trim($_POST['StartDate']));
$BatchTime = addslashes(trim($_POST['BatchTime']));
$Duration = addslashes(trim($_POST['Duration']));
$CourseType = addslashes(trim($_POST['CourseType']));
$CourseFees = addslashes(trim($_POST['CourseFees']));
$Seats = addslashes(trim($_POST['Seats']));
$FatherName = addslashes(trim($_POST['FatherName']));
$MotherName = addslashes(trim($_POST['MotherName']));
$ParentOccupation = addslashes(trim($_POST['ParentOccupation']));
$ParentPhoneNo = addslashes(trim($_POST['ParentPhoneNo']));
$ParentEmailId = addslashes(trim($_POST['ParentEmailId']));
$RollNo = addslashes(trim($_POST['RollNo']));
$FreshExp = addslashes(trim($_POST['FreshExp']));

if($_POST['SkillId']!=''){
$SkillId = implode(",",$_POST['SkillId']);
}
if($_POST['OtherSkills']!=''){
$OtherSkills =implode(",",$_POST['OtherSkills']);
}
$Details = addslashes(trim($_POST['Details']));
$CareerLevel = addslashes(trim($_POST['CareerLevel']));
$Experience = addslashes(trim($_POST['Experience']));
$VideoLink1 = addslashes(trim($_POST['VideoLink1']));
$VideoLink2 = addslashes(trim($_POST['VideoLink2']));
$VideoLink3 = addslashes(trim($_POST['VideoLink3']));
$VideoLink4 = addslashes(trim($_POST['VideoLink4']));

$Certifications = addslashes(trim($_POST['Certifications']));
$Accomplishment = addslashes(trim($_POST['Accomplishment']));

$Interests = addslashes(trim($_POST['Interests']));
$Headline = addslashes(trim($_POST['Headline']));

$Status = $_POST['Status'];
$CreatedDate = date('Y-m-d');

$number = count($_POST["WeTitle"]);
$number2 = count($_POST["EtTitle"]);
$number3 = count($_POST["CtTitle"]);

 function php_slug($string)  
     {  
          $slug = preg_replace('/[^a-z0-9-]+/', '-', trim(strtolower($string)));  
          return $slug;  
     }

$Name = $Fname." ".$Lname;
 $url = php_slug($Name);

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
  $src2 = $_FILES['File']['tmp_name'];
  $fnm2 = substr($_FILES["File"]["name"], 0,strrpos($_FILES["File"]["name"],'.')); 
  $fnm2 = str_replace(" ","_",$fnm2);
  $ext2 = substr($_FILES["File"]["name"],strpos($_FILES["File"]["name"],"."));
  $dest2 = '../../uploads/'. $randno2 . "_".$fnm2 . $ext2;
  $imagepath2 =  $randno2 . "_".$fnm2 . $ext2;
  if(move_uploaded_file($src2, $dest2))
  {
  $File = $imagepath2 ;
  } 
  else{
  $File = $_POST['OldFile'];
  }

$randno3 = rand(1,100);
$src3 = $_FILES['Photo3']['tmp_name'];
$fnm3 = substr($_FILES["Photo3"]["name"], 0,strrpos($_FILES["Photo3"]["name"],'.')); 
$fnm3 = str_replace(" ","_",$fnm3);
$ext3 = substr($_FILES["Photo3"]["name"],strpos($_FILES["Photo3"]["name"],"."));
$dest3 = '../../uploads/'. $randno3 . "_".$fnm3 . $ext3;
$imagepath3 =  $randno3 . "_".$fnm3 . $ext3;
if(move_uploaded_file($src3, $dest3))
{
$Photo3 = $imagepath3 ;
} 
else{
    $Photo3 = $_POST['OldPhoto3'];
}

if($id == ''){
$sql2 = "SELECT * FROM tbl_users WHERE EmailId='$EmailId'";
}
else{
$sql2 = "SELECT * FROM tbl_users WHERE EmailId='$EmailId' AND id!='$id'";	
}
$res2 = $conn->query($sql2);
$row2 = mysqli_num_rows($res2);
if($row2 > 0){
	echo "<script>alert('EmailId Already Exists');window.location.href='../add-employee.php';</script>";
}
else{
if($id == ''){
    
$sql = "INSERT INTO tbl_users SET Fname='$Fname',Mname='$Mname',Lname='$Lname',Phone='$Phone',EmailId='$EmailId',Password='$Password',Phone2='$Phone2',CountryId='$CountryId',StateId='$StateId',CityId='$CityId',Address='$Address',Pincode='$Pincode',Gender='$Gender',Day='$Day',Month='$Month',Year='$Year',Photo='$Photo',Education='$Education',College='$College',Occupation='$Occupation',MaritalStatus='$MaritalStatus',CatId='$CatId',SkillId='$SkillId',FreshExp='$FreshExp',Experience='$Experience',CareerLevel='$CareerLevel',WeTitle1='$WeTitle1',WeYear1='$WeYear1',WeDetails1='$WeDetails1',WeTitle2='$WeTitle2',WeYear2='$WeYear2',WeDetails2='$WeDetails2',WeTitle3='$WeTitle3',WeYear3='$WeYear3',WeDetails3='$WeDetails3',WeTitle4='$WeTitle4',WeYear4='$WeYear4',WeDetails4='$WeDetails4',WeTitle5='$WeTitle5',WeYear5='$WeYear5',WeDetails5='$WeDetails5',EtTitle1='$EtTitle1',EtYear1='$EtYear1',EtDetails1='$EtDetails1',EtTitle2='$EtTitle2',EtYear2='$EtYear2',EtDetails2='$EtDetails2',EtTitle3='$EtTitle3',EtYear3='$EtYear3',EtDetails3='$EtDetails3',EtTitle4='$EtTitle4',EtYear4='$EtYear4',EtDetails4='$EtDetails4',EtTitle5='$EtTitle5',EtYear5='$EtYear5',EtDetails5='$EtDetails5',File='$File',Details='$Details',CreatedBy='$user_id',CreatedDate='$CreatedDate',url='$url',VideoLink1='$VideoLink1',VideoLink2='$VideoLink2',VideoLink3='$VideoLink3',VideoLink4='$VideoLink4',Certifications='$Certifications',Accomplishment='$Accomplishment',OtherSkills='$OtherSkills',Interests='$Interests',Headline='$Headline',Photo3='$Photo3',Status='$Status',Roll=2";
$conn->query($sql);
$CustId = mysqli_insert_id($conn);
$CustomerId = "E".$CustId;
$sql3 = "UPDATE tbl_users SET CustomerId='$CustomerId' WHERE id='$CustId'";
     $conn->query($sql3);

      if($number > 0)  
            {  
                for($i=0; $i<$number; $i++)  
                {  
                     if(trim($_POST["WeTitle"][$i] != ''))  
                     {
                        $WeTitle = addslashes($_POST['WeTitle'][$i]);
                        $WeYear = addslashes($_POST['WeYear'][$i]);
                        $WeYear2 = addslashes($_POST['WeYear2'][$i]);
                        $WeDetails = addslashes($_POST['WeDetails'][$i]);
                        $WeCompany = addslashes($_POST['WeCompany'][$i]);
                        $sql = "INSERT INTO tbl_work_experience SET UserId='$CustId',WeTitle='$WeTitle',WeYear='$WeYear',WeYear2='$WeYear2',WeDetails='$WeDetails',WeCompany='$WeCompany'";
                        $conn->query($sql);

                     }
                }
             }

             if($number2 > 0)  
            {  
                for($i=0; $i<$number2; $i++)  
                {  
                     if(trim($_POST["EtTitle"][$i] != ''))  
                     {
                        $EtTitle = addslashes($_POST['EtTitle'][$i]);
                        $EtYear = addslashes($_POST['EtYear'][$i]);
                        $EtYear2 = addslashes($_POST['EtYear2'][$i]);
                        $EtDetails = addslashes($_POST['EtDetails'][$i]);
                        $EtDegree = addslashes($_POST['EtDegree'][$i]);
                        $EtCollege= addslashes($_POST['EtCollege'][$i]);
                        $sql = "INSERT INTO tbl_education_trainings SET UserId='$CustId',EtTitle='$EtTitle',EtYear='$EtYear',EtYear2='$EtYear2',EtDetails='$EtDetails',EtDegree='$EtDegree',EtCollege='$EtCollege'";
                        $conn->query($sql);

                     }
                }
             }

             if($number3 > 0)  
            {  
                for($i=0; $i<$number3; $i++)  
                {  
                     if(trim($_POST["CtTitle"][$i] != ''))  
                     {
                        $CtTitle = addslashes($_POST['CtTitle'][$i]);
                        $CtCollege = addslashes($_POST['CtCollege'][$i]);
                        $CtYear = addslashes($_POST['CtYear'][$i]);
                        $CtYear2 = addslashes($_POST['CtYear2'][$i]);
                        $CtDetails = addslashes($_POST['CtDetails'][$i]);
                        $sql = "INSERT INTO tbl_certifications SET UserId='$CustId',CtTitle='$CtTitle',CtCollege='$CtCollege',CtYear='$CtYear',CtYear2='$CtYear2',CtDetails='$CtDetails'";
                        $conn->query($sql);

                     }
                }
             }
     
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
echo "<script>alert('Employee Account Created Successfully');window.location.href='../view-employees.php';</script>";
}
else{
 $sql = "UPDATE tbl_users SET Fname='$Fname',Mname='$Mname',Lname='$Lname',Phone='$Phone',EmailId='$EmailId',Password='$Password',Phone2='$Phone2',CountryId='$CountryId',StateId='$StateId',CityId='$CityId',Address='$Address',Pincode='$Pincode',Gender='$Gender',Day='$Day',Month='$Month',Year='$Year',Photo='$Photo',Education='$Education',College='$College',Occupation='$Occupation',MaritalStatus='$MaritalStatus',CatId='$CatId',SkillId='$SkillId',FreshExp='$FreshExp',Experience='$Experience',CareerLevel='$CareerLevel',WeTitle1='$WeTitle1',WeYear1='$WeYear1',WeDetails1='$WeDetails1',WeTitle2='$WeTitle2',WeYear2='$WeYear2',WeDetails2='$WeDetails2',WeTitle3='$WeTitle3',WeYear3='$WeYear3',WeDetails3='$WeDetails3',WeTitle4='$WeTitle4',WeYear4='$WeYear4',WeDetails4='$WeDetails4',WeTitle5='$WeTitle5',WeYear5='$WeYear5',WeDetails5='$WeDetails5',EtTitle1='$EtTitle1',EtYear1='$EtYear1',EtDetails1='$EtDetails1',EtTitle2='$EtTitle2',EtYear2='$EtYear2',EtDetails2='$EtDetails2',EtTitle3='$EtTitle3',EtYear3='$EtYear3',EtDetails3='$EtDetails3',EtTitle4='$EtTitle4',EtYear4='$EtYear4',EtDetails4='$EtDetails4',EtTitle5='$EtTitle5',EtYear5='$EtYear5',EtDetails5='$EtDetails5',File='$File',Details='$Details',ModifiedBy='$user_id',ModifiedDate='$CreatedDate',url='$url',VideoLink1='$VideoLink1',VideoLink2='$VideoLink2',VideoLink3='$VideoLink3',VideoLink4='$VideoLink4',Certifications='$Certifications',Accomplishment='$Accomplishment',OtherSkills='$OtherSkills',Interests='$Interests',Headline='$Headline',Photo3='$Photo3',Status='$Status' WHERE id='$id'";
$conn->query($sql);
$CustId = $id;

$sql3 = "DELETE FROM tbl_work_experience WHERE UserId='$CustId'";
$conn->query($sql3);
$sql3 = "DELETE FROM tbl_education_trainings WHERE UserId='$CustId'";
$conn->query($sql3);
$sql3 = "DELETE FROM tbl_certifications WHERE UserId='$CustId'";
$conn->query($sql3);
if($number > 0)  
            {  
                for($i=0; $i<$number; $i++)  
                {  
                     if(trim($_POST["WeTitle"][$i] != ''))  
                     {
                        $WeTitle = addslashes($_POST['WeTitle'][$i]);
                        $WeYear = addslashes($_POST['WeYear'][$i]);
                        $WeYear2 = addslashes($_POST['WeYear2'][$i]);
                        $WeDetails = addslashes($_POST['WeDetails'][$i]);
                        $WeCompany = addslashes($_POST['WeCompany'][$i]);
                        $sql = "INSERT INTO tbl_work_experience SET UserId='$CustId',WeTitle='$WeTitle',WeYear='$WeYear',WeYear2='$WeYear2',WeDetails='$WeDetails',WeCompany='$WeCompany'";
                        $conn->query($sql);

                     }
                }
             }

             if($number2 > 0)  
            {  
                for($i=0; $i<$number2; $i++)  
                {  
                     if(trim($_POST["EtTitle"][$i] != ''))  
                     {
                        $EtTitle = addslashes($_POST['EtTitle'][$i]);
                        $EtYear = addslashes($_POST['EtYear'][$i]);
                        $EtYear2 = addslashes($_POST['EtYear2'][$i]);
                        $EtDetails = addslashes($_POST['EtDetails'][$i]);
                        $EtDegree = addslashes($_POST['EtDegree'][$i]);
                        $EtCollege= addslashes($_POST['EtCollege'][$i]);
                        $sql = "INSERT INTO tbl_education_trainings SET UserId='$CustId',EtTitle='$EtTitle',EtYear='$EtYear',EtYear2='$EtYear2',EtDetails='$EtDetails',EtDegree='$EtDegree',EtCollege='$EtCollege'";
                        $conn->query($sql);

                     }
                }
             }

             if($number3 > 0)  
            {  
                for($i=0; $i<$number3; $i++)  
                {  
                     if(trim($_POST["CtTitle"][$i] != ''))  
                     {
                        $CtTitle = addslashes($_POST['CtTitle'][$i]);
                        $CtCollege = addslashes($_POST['CtCollege'][$i]);
                        $CtYear = addslashes($_POST['CtYear'][$i]);
                        $CtYear2 = addslashes($_POST['CtYear2'][$i]);
                        $CtDetails = addslashes($_POST['CtDetails'][$i]);
                        $sql = "INSERT INTO tbl_certifications SET UserId='$CustId',CtTitle='$CtTitle',CtCollege='$CtCollege',CtYear='$CtYear',CtYear2='$CtYear2',CtDetails='$CtDetails'";
                        $conn->query($sql);

                     }
                }
             }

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
             $query = "INSERT into tbl_multiple_images SET UserId='$id',Files='$file_name'";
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
echo "<script>alert('Employee Account Updated Successfully');window.location.href='../view-employees.php';</script>";
}
}
}

if($_POST['action'] == 'deletePhoto'){
    $id = $_POST['id'];
    $Photo = $_POST['Photo'];
        $q = "UPDATE tbl_users SET Photo='' WHERE id=$id";
        $conn->query($q);
        $src = "../../uploads/$Photo";
        unlink($src);

    echo "Photo Delete Successfully";
} 
if($_POST['action'] == 'deleteDoc'){
    $id = $_POST['id'];
    $Photo = $_POST['Photo'];
        $q = "UPDATE tbl_users SET File='' WHERE id=$id";
        $conn->query($q);
        $src = "../../uploads/$Photo";
        unlink($src);

    echo "Photo Delete Successfully";
} 

if($_POST['action'] == 'deletePhoto3'){
    $id = $_POST['id'];
    $pid = $_POST['pid'];
    $Photo = $_POST['Photo'];
        $q = "DELETE FROM tbl_multiple_images WHERE id=$id AND UserId='$pid'";
        $conn->query($q);
        $src = "../../uploads/$Photo";
        unlink($src);

    echo "Product Photo Delete Successfully";
}

if($_POST['action'] == 'deletePhoto4'){
    $id = $_POST['id'];
    $Photo = $_POST['Photo'];
        $q = "UPDATE tbl_users SET Photo3='' WHERE id=$id";
        $conn->query($q);
        $src = "../../uploads/$Photo";
        unlink($src);

    echo "Photo Delete Successfully";
}

if($_POST['action'] == 'showProdImages'){ 
    $id = $_POST['id'];
  $sql2 = "SELECT * FROM tbl_multiple_images WHERE UserId='$id'";
  $res2 = $conn->query($sql2);
  $rncnt = mysqli_num_rows($res2);
  if($rncnt > 0){
    while($row2 = $res2->fetch_assoc()){?>
    <input type="hidden" name="OldMulImage" id="OldMulImage<?php echo $row2["id"]; ?>" value="<?php echo $row2["Files"]; ?>">
<div class="ui-feed-icon-container float-left pt-2 mr-3 mb-3"><a href="javascript:void(0)" class="ui-icon ui-feed-icon ion ion-md-close bg-secondary text-white" onclick="delete_photo2(<?php echo $row2["id"]; ?>,<?php echo $_POST["id"]; ?>)"></a><img src="../uploads/<?php echo $row2['Files'];?>" alt="" class="img-fluid ticket-file-img" style="width: 64px;height: 64px;"></div>
<?php }} }
?>