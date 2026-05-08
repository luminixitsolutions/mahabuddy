<div class="card-body overflow-auto">
<?php 
session_start();
include_once '../config.php';
if($_POST['action'] == 'viewJobRolls'){
if(isset($_POST["query"]))
{
	 $search = mysqli_real_escape_string($conn, $_POST["query"]);
	 $query = "SELECT * FROM tbl_category WHERE Status='1' AND (Name LIKE '%".$search."%')"; 
	 }
	 else{
	 	$query = "SELECT * FROM tbl_category WHERE Status='1'"; 
	 }	
	 $row = getList($query);
	 foreach($row as $result){
	?>
	
<div  style="padding:3px;">
 <div class="form-check form-switch mb-2 ">
                        <input type="radio" name="CatId" class="form-check-input" id="CatId<?php echo $result['id'];?>" onclick="chooseJobRoll(<?php echo $result['id'];?>,'<?php echo $result['Name'];?>')">
                        <label class="form-check-label" for="CatId<?php echo $result['id'];?>"><?php echo $result['Name'];?></label>
                    </div></div>
                <?php } ?>
                   
<?php } 

if($_POST['action'] == 'viewSkills'){
	$CatId = $_POST['CatId'];
	$SkillId = $_POST['SkillId'];
if(isset($_POST["query"]))
{
	 $search = mysqli_real_escape_string($conn, $_POST["query"]);
	 $query = "SELECT * FROM tbl_other_skills WHERE Status='1' AND (Name LIKE '%".$search."%') ";
	 /*	if($CatId!=''){
	 		$query.= " AND CatId='$CatId'"; 
	 	}*/
	 	if($SkillId!=''){
	 		$query.= " AND id NOT IN ($SkillId)"; 
	 	}
	 }
	 else{
	 	$query = "SELECT * FROM tbl_other_skills WHERE Status='1' "; 
	 	/*if($CatId!=''){
	 		$query.= " AND CatId='$CatId'"; 
	 	}*/
	 	if($SkillId!=''){
	 		$query.= " AND id NOT IN ($SkillId)"; 
	 	}
	 }	
	 
	 //echo $query;
	 $row = getList($query);
	 foreach($row as $result){
	?>
	
<div  style="padding:3px;">
 <div class="form-check form-switch mb-2 ">
                        <input type="checkbox" value="<?php echo $result['id'];?>" class="form-check-input common_selector skillid" id="SkillId<?php echo $result['id'];?>" onclick="getval()">
                        <label class="form-check-label" for="SkillId<?php echo $result['id'];?>"><?php echo $result['Name'];?></label>
                    </div></div>
                <?php } 

	 if($SkillId!=''){
	$query = "SELECT * FROM tbl_other_skills WHERE Status='1' AND id IN ($SkillId) ";
	if($CatId!=''){
	 		$query.= " AND CatId='$CatId'"; 
	 	}
	//echo $query;
	 $row = getList($query);
	 foreach($row as $result){
	?>
	
<div  style="padding:3px;">
 <div class="form-check form-switch mb-2 ">
                         <input type="checkbox" value="<?php echo $result['id'];?>" class="form-check-input common_selector skillid" id="SkillId<?php echo $result['id'];?>" onclick="getval()" checked>
                        <label class="form-check-label" for="SkillId<?php echo $result['id'];?>"><?php echo $result['Name'];?></label>
                    </div></div>
                <?php } }

                 } 

if($_POST['action'] == 'viewLocations'){
if(isset($_POST["query"]))
{
	 $search = mysqli_real_escape_string($conn, $_POST["query"]);
	 $query = "SELECT * FROM tbl_city WHERE Status='1' AND (Name LIKE '%".$search."%')"; 
	 }
	 else{
	 	$query = "SELECT * FROM tbl_city WHERE Status='1'"; 
	 }	
	 $row = getList($query);
	 foreach($row as $result){
	?>
	
<div  style="padding:3px;">
 <div class="form-check form-switch mb-2 ">
                        <input type="radio" name="CityId" class="form-check-input" id="CityId<?php echo $result['id'];?>" onclick="chooseJobRoll(<?php echo $result['id'];?>,'<?php echo $result['Name'];?>')">
                        <label class="form-check-label" for="CityId<?php echo $result['id'];?>"><?php echo $result['Name'];?></label>
                    </div></div>
                <?php } ?>
                   
<?php } 

if($_POST['action'] == 'viewLocations2'){
 $WillingToRelocate = $_POST['WillingToRelocate'];
if(isset($_POST["query"]))
{
	 $search = mysqli_real_escape_string($conn, $_POST["query"]);
	 $query = "SELECT * FROM tbl_city WHERE Status='1' AND (Name LIKE '%".$search."%') "; 
	 	if($WillingToRelocate!=''){
	 		$query.= " AND id NOT IN ($WillingToRelocate)"; 
	 	}
	 }
	 else{
	 	$query = "SELECT * FROM tbl_city WHERE Status='1' ";
	 	if($WillingToRelocate!=''){
	 		$query.= " AND id NOT IN ($WillingToRelocate)"; 
	 	}
	 }	
	 //echo $query;
	 $row = getList($query);
	 foreach($row as $result){
	?>
	
<div  style="padding:3px;">
 <div class="form-check form-switch mb-2 ">
                        <input type="checkbox" value="<?php echo $result['id'];?>" name="WillingToRelocate" class="form-check-input WillingToRelocate" id="WillingToRelocate<?php echo $result['id'];?>"  onclick="getval()">
                        <label class="form-check-label" for="WillingToRelocate<?php echo $result['id'];?>"><?php echo $result['Name'];?></label>
                    </div></div>
                <?php } 



	 if($WillingToRelocate!=''){
	$query = "SELECT * FROM tbl_city WHERE Status='1' AND id IN ($WillingToRelocate)";
	//echo $query;
	 $row = getList($query);
	 foreach($row as $result){
	?>
	
<div  style="padding:3px;">
 <div class="form-check form-switch mb-2 ">
                        <input type="checkbox" value="<?php echo $result['id'];?>" name="WillingToRelocate" class="form-check-input WillingToRelocate" id="WillingToRelocate<?php echo $result['id'];?>" checked onclick="getval()">
                        <label class="form-check-label" for="WillingToRelocate<?php echo $result['id'];?>"><?php echo $result['Name'];?></label>
                    </div></div>
                <?php } }

   } 


   if($_POST['action'] == 'salaryList'){
 $SalaryRange = $_POST['SalaryRange'];
if(isset($_POST["query"]))
{
	 $search = mysqli_real_escape_string($conn, $_POST["query"]);
	 $query = "SELECT * FROM tbl_salary_range WHERE Status='1' AND (Name LIKE '%".$search."%') "; 
	 	if($SalaryRange!=''){
	 		$query.= " AND id NOT IN ($SalaryRange)"; 
	 	}
	 }
	 else{
	 	$query = "SELECT * FROM tbl_salary_range WHERE Status='1' ";
	 	if($SalaryRange!=''){
	 		$query.= " AND id NOT IN ($SalaryRange)"; 
	 	}
	 }	
	 //echo $query;
	 $row = getList($query);
	 foreach($row as $result){
	?>
	
<div  style="padding:3px;">
 <div class="form-check form-switch mb-2 ">
                        <input type="checkbox" value="<?php echo $result['id'];?>" name="SalaryRange" class="form-check-input salary_range" id="Salary_Range<?php echo $result['id'];?>"  onclick="getval()">
                        <label class="form-check-label" for="Salary_Range<?php echo $result['id'];?>"><?php echo round($result['RangeFrom'])." - ".round($result['RangeTo']);?></label>
                    </div></div>
                <?php } 



	 if($SalaryRange!=''){
	$query = "SELECT * FROM tbl_salary_range WHERE Status='1' AND id IN ($SalaryRange)";
	//echo $query;
	 $row = getList($query);
	 foreach($row as $result){
	?>
	
<div  style="padding:3px;">
 <div class="form-check form-switch mb-2 ">
                        <input type="checkbox" value="<?php echo $result['id'];?>" name="SalaryRange" class="form-check-input salary_range" id="Salary_Range<?php echo $result['id'];?>" checked onclick="getval()">
                        <label class="form-check-label" for="Salary_Range<?php echo $result['id'];?>"><?php echo round($result['RangeFrom'])." - ".round($result['RangeTo']);?></label>
                    </div></div>
                <?php } }

   } 


   if($_POST['action'] == 'recentPostList'){
if(isset($_POST["query"]))
{
	 $search = mysqli_real_escape_string($conn, $_POST["query"]);
	 $query = "SELECT * FROM tbl_common_master WHERE Status='1' AND (Name LIKE '%".$search."%') AND Roll=3"; 
	 }
	 else{
	 	$query = "SELECT * FROM tbl_common_master WHERE Status='1' AND Roll=3"; 
	 }	
	 $row = getList($query);
	 foreach($row as $result){
	?>
	
<div  style="padding:3px;">
 <div class="form-check form-switch mb-2 ">
                        <input type="radio" name="RecentId" class="form-check-input" id="RecentId<?php echo $result['id'];?>" onclick="chooseJobRoll(<?php echo $result['id'];?>,'<?php echo $result['Name'];?>')">
                        <label class="form-check-label" for="RecentId<?php echo $result['id'];?>"><?php echo $result['Name'];?></label>
                    </div></div>
                <?php } ?>
                   
<?php } 

if($_POST['action'] == 'jobTypeList'){
if(isset($_POST["query"]))
{
	 $search = mysqli_real_escape_string($conn, $_POST["query"]);
	 $query = "SELECT * FROM tbl_common_master WHERE Status='1' AND (Name LIKE '%".$search."%') AND Roll=1"; 
	 }
	 else{
	 	$query = "SELECT * FROM tbl_common_master WHERE Status='1' AND Roll=1"; 
	 }	
	 $row = getList($query);
	 foreach($row as $result){
	?>
	
<div  style="padding:3px;">
 <div class="form-check form-switch mb-2 ">
                        <input type="checkbox" value="<?php echo $result['id'];?>" name="JobType" class="form-check-input jobtypeid" id="JobType<?php echo $result['id'];?>" onclick="getval()">
                        <label class="form-check-label" for="JobType<?php echo $result['id'];?>"><?php echo $result['Name'];?></label>
                    </div></div>
                <?php } ?>
                   
<?php } 
?>
</div>

