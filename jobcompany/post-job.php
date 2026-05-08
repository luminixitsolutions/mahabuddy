<?php include 'header.php';include 'admin-css.php'; ?> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">
   
        <!-- main page content -->
        <div class="main-container container top-20 maha-page maha-page--form maha-page--post-job">
          <?php 
$id = isset($_GET['id']) ? trim((string)$_GET['id']) : '';
$row7 = null;
if ($id !== '') {
  $eid = $conn->real_escape_string($id);
  $sql7 = "SELECT * FROM tbl_post_jobs WHERE id='$eid'";
  $res7 = $conn->query($sql7);
  if ($res7 && $res7->num_rows) {
    $row7 = $res7->fetch_assoc();
  }
}

if ($row7) {
    $EndDate = $row7['EndDate'];
    $CompName = $row7['CompName'];
    $CompSize = $row7['CompSize'];
    $FoundedIn = $row7['FoundedIn'];
    $Phone = $row7['Phone'];
    $EmailId = $row7['EmailId'];
    $Website = $row7['Website'];
    $Industry = $row7['Industry'];
} else {
  $EndDate = date('Y-m-d');
  $CompName = isset($row['CompName']) ? $row['CompName'] : '';
  $CompSize = isset($row['CompSize']) ? $row['CompSize'] : '';
  $FoundedIn = isset($row['FoundedIn']) ? $row['FoundedIn'] : '';
  $Phone = isset($row['Phone']) ? $row['Phone'] : '';
  $EmailId = isset($row['EmailId']) ? $row['EmailId'] : '';
  $Website = isset($row['Website']) ? $row['Website'] : '';
  $Industry = isset($row['Industry']) ? $row['Industry'] : '';
  $row7 = array(
    'Title' => '', 'CatId' => '', 'SkillId' => '', 'JobType' => '', 'CountryId' => '1',
    'StateId' => '', 'CityId' => '', 'JobLocation' => '', 'Vaccancy' => '', 'MinSalary' => '', 'MaxSalary' => '',
    'Details' => '', 'JobMap' => '', 'Status' => '1', 'FreshExp' => '', 'Experience' => '', 'Education' => '',
    'Sponsered' => '0', 'DayAmt' => '0', 'MonthAmt' => '0', 'CurrDate' => date('Y-m-d'), 'EndDate' => $EndDate,
    'PkgType' => '0', 'Amount' => '0', 'PayStatus' => '0',
    'CompName' => $CompName, 'CompSize' => $CompSize, 'FoundedIn' => $FoundedIn, 'Phone' => $Phone,
    'EmailId' => $EmailId, 'Website' => $Website, 'Industry' => $Industry,
  );
}

$skillRaw = isset($row7['SkillId']) ? $row7['SkillId'] : '';
if ($skillRaw === '' || $skillRaw === null) {
    $row7['SkillId'] = array();
} elseif (is_array($skillRaw)) {
    $row7['SkillId'] = $skillRaw;
} else {
    $row7['SkillId'] = explode(',', $skillRaw);
}
?>

<?php 
  if(isset($_POST['submit'])){
$CompId = isset($_POST['CompId']) ? $_POST['CompId'] : '';
$CatId = $_POST['CatId'];
$SkillId = implode(",",$_POST['SkillId']);
//$JobType = implode(",",$_POST['JobType']);
$JobType = addslashes(trim($_POST['JobType']));
$MinSalary = $_POST['MinSalary'];
$MaxSalary = $_POST['MaxSalary'];
$Title = addslashes(trim($_POST['Title']));
$Details = addslashes(trim($_POST['Details']));
$FreshExp = addslashes(trim($_POST['FreshExp']));
$JobLocation = addslashes(trim($_POST['JobLocation'])); 
$Skills = addslashes(trim(isset($_POST['Skills']) ? $_POST['Skills'] : ''));
$JobMap = addslashes(trim($_POST['JobMap']));
$Experience = addslashes(trim($_POST['Experience'])); 
$Vaccancy = addslashes(trim($_POST['Vaccancy']));
$Education = addslashes(trim($_POST['Education']));
$StateId = addslashes($_POST['StateId']);
$Sponsered = addslashes(isset($_POST['Sponsered']) ? $_POST['Sponsered'] : '0');
//echo $Sponsered;exit();
if($Sponsered == 0){
$DayAmt = 0;
$MonthAmt = 0;
$CurrDate = addslashes(isset($_POST['CurrDate']) ? $_POST['CurrDate'] : date('Y-m-d'));
$EndDate = '';
$PkgType = 0;
$Amount = 0;
$PayStatus = 0;
}
else{
$DayAmt = addslashes($_POST['DayAmt']);
$MonthAmt = addslashes($_POST['MonthAmt']);
$CurrDate = addslashes($_POST['CurrDate']);
$EndDate = addslashes($_POST['EndDate']);
$PkgType = addslashes($_POST['PkgType']);
$Amount = addslashes($_POST['Amount']);    
$PayStatus = 1;
}

$CityId = addslashes($_POST['CityId']);
$CompName = addslashes($_POST['CompName']);
$CompSize = addslashes($_POST['CompSize']);
$FoundedIn = addslashes($_POST['FoundedIn']);
$Phone = addslashes($_POST['Phone']);
$EmailId = addslashes($_POST['EmailId']);
$Website = addslashes($_POST['Website']);
$Industry = addslashes(trim($_POST['Industry']));
$Status = $_POST['Status'];
$CreatedDate = date('Y-m-d');
$ModifiedDate = date('Y-m-d H:i:s');
 function php_slug($string)  
     {  
          $slug = preg_replace('/[^a-z0-9-]+/', '-', trim(strtolower($string)));  
          return $slug;  
     }

 $url = php_slug($Title);

if($id === ''){
    $qx = "INSERT INTO tbl_post_jobs SET CompId='$CompUserId',Title='$Title',CatId='$CatId',SkillId='$SkillId',FreshExp='$FreshExp',JobMap='$JobMap',MinSalary='$MinSalary',MaxSalary='$MaxSalary',Experience='$Experience',Vaccancy='$Vaccancy',Details='$Details',JobType='$JobType',JobLocation='$JobLocation',StateId='$StateId',CityId='$CityId',Sponsered='$Sponsered',DayAmt='$DayAmt',MonthAmt='$MonthAmt',CurrDate='$CurrDate',EndDate='$EndDate',PkgType='$PkgType',Amount='$Amount',Status='$Status',PayStatus='$PayStatus',Education='$Education',CreatedBy='$userid',CreatedDate='$CreatedDate',url='$url',CompName='$CompName',CompSize='$CompSize',FoundedIn='$FoundedIn',Phone='$Phone',EmailId='$EmailId',Website='$Website',Industry='$Industry'";
  $conn->query($qx);
  $jobid = mysqli_insert_id($conn);
 ?>
  <script type="text/javascript">
        setTimeout(function () { 
swal({
  title: "Thank you",
  text: "Post Job Added Successfully!",
  type: "success",
  confirmButtonText: "OK"
},
function(isConfirm){
  if (isConfirm) {
          window.location.href="jobs.php";
  }
}); });</script>
<?php   
}
else{
     $eid2 = $conn->real_escape_string($id);
     $query2 = "UPDATE tbl_post_jobs SET Title='$Title',CatId='$CatId',SkillId='$SkillId',FreshExp='$FreshExp',JobMap='$JobMap',MinSalary='$MinSalary',MaxSalary='$MaxSalary',Experience='$Experience',Vaccancy='$Vaccancy',Details='$Details',JobType='$JobType',JobLocation='$JobLocation',Education='$Education',StateId='$StateId',CityId='$CityId',Sponsered='$Sponsered',DayAmt='$DayAmt',MonthAmt='$MonthAmt',CurrDate='$CurrDate',EndDate='$EndDate',PkgType='$PkgType',Amount='$Amount',Status='$Status',PayStatus='$PayStatus',ModifiedBy='$userid',ModifiedDate='$ModifiedDate',url='$url',CompName='$CompName',CompSize='$CompSize',FoundedIn='$FoundedIn',Phone='$Phone',EmailId='$EmailId',Website='$Website',Industry='$Industry' WHERE id = '$eid2'";
  $conn->query($query2);
  $jobid = $id;
  ?>
  <script type="text/javascript">
        setTimeout(function () { 
swal({
  title: "Thank you",
  text: "Post Job Updated Successfully!",
  type: "success",
  confirmButtonText: "OK"
},
function(isConfirm){
  if (isConfirm) {
          window.location.href="jobs.php";
  }
}); });</script>
<?php  
  }
 
}

 ?>

            <div class="maha-page-header maha-page-header--solo">
                <div>
                    <h1 class="maha-page-title"><?php echo $id ? 'Edit job' : 'Post job'; ?></h1>
                    <p class="maha-page-sub">Job details, location &amp; requirements</p>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card maha-form-card mb-4">
                        <div class="card-body">
<div id="alert_message"></div>
<form id="post-job-form" method="POST" enctype="multipart/form-data" autocomplete="off" novalidate>

<input type="hidden" name="CompId" value="<?php echo htmlspecialchars($CompUserId); ?>">
<input type="hidden" name="CompName" value="<?php echo htmlspecialchars($CompName); ?>">
<input type="hidden" name="CompSize" value="<?php echo htmlspecialchars($CompSize); ?>">
<input type="hidden" name="FoundedIn" value="<?php echo htmlspecialchars($FoundedIn); ?>">
<input type="hidden" name="Phone" value="<?php echo htmlspecialchars($Phone); ?>">
<input type="hidden" name="EmailId" value="<?php echo htmlspecialchars($EmailId); ?>">
<input type="hidden" name="Website" value="<?php echo htmlspecialchars($Website); ?>">
<input type="hidden" name="Industry" value="<?php echo htmlspecialchars($Industry); ?>">
<input type="hidden" name="Sponsered" value="<?php echo htmlspecialchars(isset($row7['Sponsered']) ? $row7['Sponsered'] : '0'); ?>">
<input type="hidden" name="DayAmt" value="<?php echo htmlspecialchars(isset($row7['DayAmt']) ? $row7['DayAmt'] : '0'); ?>">
<input type="hidden" name="MonthAmt" value="<?php echo htmlspecialchars(isset($row7['MonthAmt']) ? $row7['MonthAmt'] : '0'); ?>">
<input type="hidden" name="CurrDate" value="<?php echo htmlspecialchars(isset($row7['CurrDate']) ? $row7['CurrDate'] : date('Y-m-d')); ?>">
<input type="hidden" name="EndDate" value="<?php echo htmlspecialchars($EndDate); ?>">
<input type="hidden" name="PkgType" value="<?php echo htmlspecialchars(isset($row7['PkgType']) ? $row7['PkgType'] : '0'); ?>">
<input type="hidden" name="Amount" value="<?php echo htmlspecialchars(isset($row7['Amount']) ? $row7['Amount'] : '0'); ?>">
<input type="hidden" name="Skills" value="">

<div class="maha-wizard" id="maha-post-job-wizard">
  <div class="maha-wizard-progress" role="navigation" aria-label="Steps">
    <div class="maha-wizard-progress-step is-active" data-step-indicator="0"><span class="num">1</span><span class="lbl">Job info</span></div>
    <div class="maha-wizard-progress-step" data-step-indicator="1"><span class="num">2</span><span class="lbl">Location &amp; pay</span></div>
    <div class="maha-wizard-progress-step" data-step-indicator="2"><span class="num">3</span><span class="lbl">Requirements</span></div>
  </div>

  <div class="maha-wizard-panels">

<div class="maha-wizard-step is-active" data-step="0">
 <div class="form-floating mb-3">
  <input type="text" name="Title" id="pj_title" class="form-control" value="<?php echo htmlspecialchars($row7['Title']); ?>" placeholder="Job title" required>
   <label for="pj_title">Job title <span class="text-danger">*</span></label>
</div>

<div class="form-floating mb-3">
    <select class="form-select form-control" name="CatId" id="CatId" required>
    <option value="" disabled="" <?php echo $row7['CatId'] === '' || $row7['CatId'] === null ? 'selected' : ''; ?>>Select category</option>
    <?php 
      $q = "select * from tbl_category WHERE Status=1";
      $r = getList($q);
      foreach($r as $rw)
      {
    ?>
      <option <?php if((string)$row7['CatId']===(string)$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo htmlspecialchars($rw['Name']); ?></option>
    <?php } ?>
</select>
    <label for="CatId">Category <span class="text-danger">*</span></label>
</div>

<div class="mb-3">
    <label class="form-label d-block mb-1">Skills <span class="text-danger">*</span></label>
    <select class="select2-demo form-control" name="SkillId[]" id="SkillId" multiple required>
 <?php 
      $q = "select * from tbl_other_skills WHERE Status=1";
      $r = getList($q);
      foreach($r as $rw)
      {
    ?>
      <option <?php if(in_array($rw["id"],$row7['SkillId'])) { ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo htmlspecialchars($rw['Name']); ?></option>
    <?php } ?>
</select>
</div>

<div class="form-floating mb-3">
<select class="form-select form-control" id="exampleFormControlSelect1" name="JobType" required>
<option value="" disabled="" <?php echo $row7['JobType'] === '' || $row7['JobType'] === null ? 'selected' : ''; ?>>Select job type</option>
<?php 
      $q = "select * from tbl_job_types WHERE Status=1";
      $r = getList($q);
      foreach($r as $rw)
      {
    ?>
      <option <?php if((string)$row7['JobType']===(string)$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo htmlspecialchars($rw['Name']); ?></option>
    <?php } ?>  
</select>
<label for="exampleFormControlSelect1">Job type <span class="text-danger">*</span></label>
</div>
</div>

<div class="maha-wizard-step" data-step="1">
<div class="row g-3">
<div class="col-md-6">
<div class="form-floating">
<select class="form-select form-control" id="StateId" name="StateId" required>
<option value="" disabled="" <?php echo $row7['StateId'] === '' || $row7['StateId'] === null ? 'selected' : ''; ?>>Select state</option>
 <?php 
        $CountryId = $row7['CountryId'];
        $q = "select * from tbl_state WHERE CountryId='1' ORDER BY Name ASC";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option <?php if((string)$row7['StateId']===(string)$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo htmlspecialchars($rw['Name']); ?></option>
              <?php } ?>
</select>
<label for="StateId">State <span class="text-danger">*</span></label>
  </div>
  </div>
  <div class="col-md-6">
<div class="form-floating">
<select class="form-select form-control" id="CityId" name="CityId" required>
<option value="" disabled="" <?php echo $row7['CityId'] === '' || $row7['CityId'] === null ? 'selected' : ''; ?>>Select city</option>
  <?php 
 $StateId = $row7['StateId'];
        $q = "select * from tbl_city WHERE StateId='".$conn->real_escape_string((string)$StateId)."' ORDER BY Name ASC";
        $r = $conn->query($q);
        if ($r) {
        while($rw = $r->fetch_assoc())
    {
?>
                <option <?php if((string)$row7['CityId']===(string)$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo htmlspecialchars($rw['Name']); ?></option>
              <?php } } ?>
</select>
<label for="CityId">City / district <span class="text-danger">*</span></label>
  </div>
</div>

 <div class="col-lg-6">
<div class="form-floating">
                                <input type="text" name="JobLocation" id="JobLocation" class="form-control" value="<?php echo htmlspecialchars($row7['JobLocation']); ?>" placeholder="Location" required>
                                <label for="JobLocation">Job location <span class="text-danger">*</span></label>
                            </div>
                            </div>
                            <div class="col-lg-6">
<div class="form-floating">
                                <input type="text" name="Vaccancy" id="Vaccancy" value="<?php echo htmlspecialchars($row7['Vaccancy']); ?>" class="form-control" placeholder="Vacancies" required >
                                <label for="Vaccancy">Vacancies <span class="text-danger">*</span></label>
                            </div>
                            </div>
                             <div class="col-lg-6">
<div class="form-floating">
                                <input type="text" placeholder="e.g. 10000" name="MinSalary" id="MinSalary" value="<?php echo htmlspecialchars($row7["MinSalary"]); ?>"  class="form-control" required>
                                <label for="MinSalary">Min salary <span class="text-danger">*</span></label>
                            </div>
                            </div>
                             <div class="col-lg-6">
<div class="form-floating">
                                <input type="text" placeholder="e.g. 20000" name="MaxSalary" id="MaxSalary" value="<?php echo htmlspecialchars($row7["MaxSalary"]); ?>"  class="form-control">
                                <label for="MaxSalary">Max salary</label>
                            </div>
                            </div>
                             <div class="col-lg-12">
                                <label for="editor1" class="form-label">Job description <span class="text-danger">*</span></label>
                                <textarea id="editor1" name="Details" class="form-control" rows="6" required><?php echo htmlspecialchars($row7['Details']); ?></textarea>
                            </div>

                                <div class="col-lg-12">
                            <label for="JobMap" class="form-label">Map embed code <span class="text-muted small">(optional)</span></label>
                            <textarea class="form-control" id="JobMap" name="JobMap" rows="3"><?php echo htmlspecialchars($row7['JobMap']); ?></textarea>
                        </div>

<div class="col-md-12">
<div class="form-floating">
  <select class="form-select form-control" id="Status" name="Status" >
<option value="1" <?php if($row7["Status"]=='1') {?> selected <?php } ?>>Active</option>
<option value="0" <?php if($row7["Status"]=='0') {?> selected <?php } ?>>Inactive</option>
</select>
<label for="Status">Status <span class="text-danger">*</span></label>
</div>
</div>
</div>
</div>

<div class="maha-wizard-step" data-step="2">
<div class="row g-3">
<div class="col-md-6">
<div class="form-floating">
  <select class="form-select form-control" id="FreshExp" name="FreshExp" required>
<option value="" disabled="" <?php echo $row7['FreshExp'] === '' || $row7['FreshExp'] === null ? 'selected' : ''; ?>>Select</option>
<option value="1" <?php if($row7["FreshExp"]=='1') {?> selected <?php } ?>>Fresher</option>
<option value="2" <?php if($row7["FreshExp"]=='2') {?> selected <?php } ?>>Experience</option>
</select>
<label for="FreshExp">Fresher / experience <span class="text-danger">*</span></label>
</div>
</div>

<div class="col-md-6">
<div class="form-floating">
  <input type="text" name="Experience" id="Experience" class="form-control" value="<?php echo htmlspecialchars($row7['Experience']); ?>" placeholder="e.g. 2–5 yrs" required>
<label for="Experience">Experience <span class="text-danger">*</span></label>
</div>
</div>

<div class="col-md-12">
<div class="form-floating">
  <input type="text" name="Education" id="Education" class="form-control" value="<?php echo htmlspecialchars($row7['Education']); ?>" placeholder="e.g. B.E." required>
<label for="Education">Education <span class="text-danger">*</span></label>
</div>
</div>
</div>
</div>

  </div>

  <div class="maha-wizard-toolbar d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3 pt-3 border-top">
    <button type="button" class="btn btn-outline-secondary maha-wizard-prev" disabled>Previous</button>
    <div class="d-flex gap-2 ms-auto">
      <button type="button" class="btn btn-primary maha-wizard-next">Next</button>
      <button type="submit" name="submit" class="btn btn-success maha-wizard-save d-none">Save</button>
    </div>
  </div>
</div>

</form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!-- main page content ends -->

    </main>
    <!-- Page ends-->
<br><br>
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
    <?php include 'admin-js.php';?>
    <script>
        $(document).ready(function() {
            $(document).on("change", "#StateId", function(event){
  var val = this.value;
   var action = "getCity";
    $.ajax({
    url:"ajax_files/ajax_dropdowns.php",
    method:"POST",
    data : {action:action,id:val},
    success:function(data)
    {
      $('#CityId').html(data);
    }
    });
 });

  (function () {
    var $wiz = $('#maha-post-job-wizard');
    if (!$wiz.length) return;
    var total = $wiz.find('.maha-wizard-step').length;
    var step = 0;

    function setStep(n) {
      step = Math.max(0, Math.min(n, total - 1));
      $wiz.find('.maha-wizard-step').removeClass('is-active').filter('[data-step="' + step + '"]').addClass('is-active');
      $wiz.find('.maha-wizard-progress-step').each(function () {
        var ind = parseInt($(this).attr('data-step-indicator'), 10);
        $(this).toggleClass('is-active', ind === step);
        $(this).toggleClass('is-done', ind < step);
      });
      $wiz.find('.maha-wizard-prev').prop('disabled', step === 0);
      var last = step === total - 1;
      $wiz.find('.maha-wizard-next').toggleClass('d-none', last);
      $wiz.find('.maha-wizard-save').toggleClass('d-none', !last);
    }

    function fieldInvalid($el) {
      if (!$el.length) return false;
      if ($el.is(':disabled')) return false;
      var el = $el[0];
      if (typeof el.checkValidity === 'function' && !el.checkValidity()) return true;
      return false;
    }

    function validateStep(n) {
      var $panel = $wiz.find('.maha-wizard-step[data-step="' + n + '"]');
      var $fields = $panel.find('input, select, textarea').filter('[required]');
      var bad = null;
      $fields.each(function () {
        var $f = $(this);
        if ($f.is(':hidden')) return;
        if ($f.attr('type') === 'hidden') return;
        if (fieldInvalid($f)) { bad = $f; return false; }
      });
      if (n === 0) {
        var $sk = $('#SkillId');
        if ($sk.length && (!$sk.val() || !$sk.val().length)) {
          bad = $sk;
        }
      }
      if (bad && bad.length) {
        if (typeof bad[0].reportValidity === 'function') bad[0].reportValidity();
        else bad.focus();
        return false;
      }
      return true;
    }

    $wiz.on('click', '.maha-wizard-next', function () {
      if (!validateStep(step)) return;
      setStep(step + 1);
    });
    $wiz.on('click', '.maha-wizard-prev', function () {
      setStep(step - 1);
    });

    $('#post-job-form').on('submit', function () {
      if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances && CKEDITOR.instances.editor1) {
        CKEDITOR.instances.editor1.updateElement();
      }
    });

    setStep(0);
  })();
         });
    </script>
</body>

</html>
