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
 <div class="form-check form-switch mb-2">
                        <input type="radio" name="CatId" class="form-check-input" id="CatId<?php echo $result['id'];?>" onclick="chooseJobRoll(<?php echo $result['id'];?>,'<?php echo $result['Name'];?>')">
                        <label class="form-check-label" for="CatId<?php echo $result['id'];?>"><?php echo $result['Name'];?></label>
                    </div>
                <?php } ?>
                   
<?php }
?>