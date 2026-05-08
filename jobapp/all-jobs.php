<?php include 'headerin.php' ?>
<style>
    /* ------------------- */
/* TEMPLATE        -- */
/* ----------------- */

@import url(https://fonts.googleapis.com/css?family=Lato:400,700,900,300);


p { margin: 0 0 15px; line-height: 24px; color: #000; }
a { color: #000; text-decoration: none; border-bottom: 1px dotted; }
a:hover { color: tomato; }



/* ------------------- */
/* PEN STYLES      -- */
/* ----------------- */

/* MAKE IT CUTE ----- */
.tabs {
    position: relative;
    display: flex;
    min-height: 300px;
    overflow: hidden;
  
}

.tabby-tab {
    flex: 1;
}

.tabby-tab label {
    display: block;
    box-sizing: border-box;
    /* tab content must clear this */
        height: 40px;
    
    padding: 10px;
    text-align: center;
    background: #fff;
    cursor: pointer;
    transition: background 0.5s ease;
    border-bottom: 1px solid #f6f6f6;
    font-size: 14px;
    color: #000;
    font-weight: 600;
    
}

.tabby-tab label:hover {
    background: #f06721;
}

.tabby-content {
    position: absolute;
    
    left: 0; bottom: 0; right: 0;
    /* clear the tab labels */
        top: 40px; 
    
    padding: 20px;
    border-radius: 0 0 8px 8px;
    background: #fff;
    
    transition: 
        opacity 0.8s ease,
        transform 0.8s ease     ;
    
    /* show/hide */
        opacity: 0;
        transform: scale(0.1);
        transform-origin: top left;
    
}

.tabby-content img {
    float: left;
    margin-right: 20px;
    border-radius: 8px;
}


/* MAKE IT WORK ----- */

.tabby-tab [type=radio] { display: none; }
[type=radio]:checked ~ label {
    background: #fff;
    z-index: 2;
    border-bottom: 3px solid #f06721;
    font-size: 14px;
    color: #f06721;

}

[type=radio]:checked ~ label ~ .tabby-content {
    z-index: 1;
    
    /* show/hide */
        opacity: 1;
        transform: scale(1);
}

/* BREAKPOINTS ----- */
@media screen and (max-width: 767px) {
    .tabs { min-height: 400px;}
}

@media screen and (max-width: 480px) {
    .tabs { min-height: 580px; }
    .tabby-tab label { 
        height: 55px;
    }
    .tabby-content { top: 60px; }
    .tabby-content img {
        float: none;
        margin-right: 0;
        margin-bottom: 20px;
    }
}

a {
    color: #000;
    text-decoration: none;
    border-bottom: 0px dotted;
}
</style>
    

        <!-- main page content -->
        <div class="main-container container maha-page maha-page--jobs pt-0">
            <!-- notification list -->
            <div class="row">
                <div class="col-12 px-0">
                    <div class="">
    

    <div class="tabs">
        
        <div class="tabby-tab">
            <input type="radio" id="tab-1" name="tabby-tabs" checked>
            <label for="tab-1">ALL JOBS</label>
            <div class="tabby-content overflow-auto">
                   <?php 
                                 $sql = "SELECT tp.*,td.Name As Category,tu.CompName,tcm.Name As JobTypeName,tu.Photo AS CompLogo FROM tbl_post_jobs tp 
                    LEFT JOIN tbl_category td ON td.id=tp.CatId 
                    LEFT JOIN tbl_users tu ON tu.id=tp.CompId 
                    LEFT JOIN tbl_common_master tcm ON tcm.id=tp.JobType WHERE tp.DeletStatus=0 AND tp.JobCategory IN (15,16)
                    
                     ORDER BY tp.CreatedDate DESC"; 
                     $row = getList($sql);
                     foreach($row as $result){
                        $sql2 = "SELECT * FROM tbl_applied_jobs WHERE UserId='$userid' AND JobId='".$result['id']."'";
                        $rncnt2 = getRow($sql2);

                        $sql3 = "SELECT * FROM tbl_favourite_jobs WHERE UserId='$userid' AND JobId='".$result['id']."'";
        $rncnt3 = getRow($sql3);
        if($rncnt3 > 0){
            $savedid = 0;
        }
        else{
            $savedid = 1;
        }

                        ?>
            <div class="row mb-2">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush bg-none">
                               
                                <li class="list-group-item">
                                    <div class="row align-items-start g-2">
                                        <div class="col-auto" style="padding:0px 0px 0px 5px;">
                                            <a href="job-details.php?id=<?php echo $result['id']; ?>">
                                            <div class="avatar avatar-60 shadow-sm card rounded-15 p-1">
                                                <?php if($result['CompLogo'] == ''){?>
                                                <img src="comp_logo.jpg" alt="" class="rounded-15" style="width:52px;height: 52px;">
                                            <?php } else {?>
                                                <img src="../uploads/<?php echo $result['CompLogo'];?>" alt="" class="rounded-15" style="width:52px;height: 52px;">
                                            <?php } ?>
                                            </div></a>
                                        </div>
                                        <div class="col align-self-center min-width-0" style="padding-left: 8px;">
                                           <a href="job-details.php?id=<?php echo $result['id']; ?>" style="color:black;font-weight:600;font-size:14px;"><?php echo $result['Title']; ?></a><br>
                                            <p class="text-secondary size-12 mb-0" style="font-weight: 700;"><?php echo $result['CompName']; ?></p>
                                            <p class="text-secondary  mb-0" style="font-size:12px;"><?php echo $result['JobLocation']; ?></p>
                                            <p class="text-secondary size-12 mb-0" style="font-weight: 700;">&#8377;<?php echo $result['MinSalary'];?> - &#8377;<?php echo $result['MaxSalary'];?> / month</p>
                                    <div class="row mb-1">
                                        <div class="col-5" >
                                            <p class="text-secondary size-12 mb-0" style="font-weight: 700;"><?php echo $result['JobTypeName'];?>  </p>
                                        </div>

                                        <div class="col-7" style="padding:0px;">
                                            <p class="text-secondary size-12 mb-0" style="font-weight: 700;"><?php echo $result['Experience'];?> experience</p>
                                        </div>
                                    </div>
                                       
                                         <div class="swiper-container connectionwiper" style="padding-top:5px;">
                        <div class="swiper-wrapper">
                            <?php 

                            $SkillId = $result['SkillId'];
                            $query = "SELECT * FROM tbl_other_skills WHERE Status='1' AND id IN ($SkillId)";
                            if($MySkillId!=''){
                                $query.=" AND id NOT IN ($MySkillId)"; 
                            }
                           // echo $query;
                            $row2 = getList($query);
                            foreach($row2 as $result2){
                            ?>
                            <div class="swiper-slide">
                                 <a href="javascript:void(0)" class="btn btn-default btn-small shadow-sm " style="font-size: 12px;padding:5px 20px 5px 20px;border-color: #f6f6f6 !important;background-color: #f6f6f6 !important;color: black;"><?php echo $result2['Name'];?></a> 
                            </div>
                        <?php } 
                         $query = "SELECT * FROM tbl_other_skills WHERE Status='1' AND id IN ($SkillId) ";
                         if($MySkillId!=''){
                                $query.=" AND id IN ($MySkillId)"; 
                            }
             
                            $row2 = getList($query);
                            foreach($row2 as $result2){
                            ?>
                            <div class="swiper-slide">
                                 <a href="javascript:void(0)" class="btn btn-default active btn-small shadow-sm " style="font-size: 12px;padding:5px 20px 5px 20px;border-color: #d1d1d1 !important;background-color: #d1d1d1 !important;color: black;"><?php echo $result2['Name'];?></a> 
                            </div>
                           <!--  <div class="tag tag-large border active me-2 mb-3 shadow-sm"><?php echo $result2['Name'];?></div> -->
                            <?php } ?>
                          


                        </div>
                    </div>
                                    <?php if($rncnt2 > 0){?>
                                        <button type="button" class="btn btn-default btn-small shadow-sm " style="font-size: 12px;padding:5px 20px 5px 20px;" disabled>Applied</button> 
                                    <?php } else {?>
                                            <button type="button" onclick="applyJob(<?php echo $result['id']; ?>)" id="applybtn<?php echo $result['id']; ?>" class="btn btn-default btn-small shadow-sm " style="font-size: 12px;padding:5px 20px 5px 20px;">Apply Now</button> 
                                        <?php } ?>

                                         <input type="hidden" id="savedid<?php echo $result['id']; ?>" value="<?php echo $savedid;?>">

                                         <?php if($rncnt3 > 0){?>
                                            <a href="javascript:void(0)" class="btn btn-success btn-small shadow-sm  text-white" style="font-size: 12px;padding:5px 20px 5px 20px;" onclick="saveJob(<?php echo $result['id']; ?>)" id="savebtn<?php echo $result['id']; ?>"><i class="nav-icon bi bi-heart-fill" style="font-size:12px;"></i> Save</a>
                                      <?php } else {?>
                                        <a href="javascript:void(0)" class="btn btn-success btn-small shadow-sm  text-white" style="font-size: 12px;padding:5px 20px 5px 20px;" onclick="saveJob(<?php echo $result['id']; ?>)" id="savebtn<?php echo $result['id']; ?>"><i class="nav-icon bi bi-heart" style="font-size:12px;"></i> Save</a>
                                        <?php } ?>

                                        </div>
                                        <div class="col-auto text-end flex-shrink-0 ps-0">
                                            <p>...</p>
                                            <p class="text-secondary size-10 mb-0 maha-job-card-date">4d ago</p>
                                        </div>

                                        <!-- swiper categories -->
                                        <div style="padding-top: 10px;">
 <div class="alert alert-danger" role="alert" id="danger_message<?php echo $result['id']; ?>" style="display: none;padding: 12px 12px;"></div>
                           <div class="alert alert-success" role="alert" id="success_message<?php echo $result['id']; ?>" style="display: none;padding: 12px 12px;"></div>
                       </div>


                                    </div>
                                </li>
                                
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
<?php } ?>
        
            </div>
        </div>
        
        
        
        <div class="tabby-tab">
            <input type="radio" id="tab-2" name="tabby-tabs">
            <label for="tab-2">INTERNSHIP JOBS</label>
            <div class="tabby-content overflow-auto" >
                   <?php 
                                 $sql = "SELECT tp.*,td.Name As Category,tu.CompName,tcm.Name As JobTypeName,tu.Photo AS CompLogo FROM tbl_post_jobs tp 
                    LEFT JOIN tbl_category td ON td.id=tp.CatId 
                    LEFT JOIN tbl_users tu ON tu.id=tp.CompId 
                    LEFT JOIN tbl_common_master tcm ON tcm.id=tp.JobType WHERE tp.DeletStatus=0 AND tp.JobCategory IN (15) 
                    
                     ORDER BY tp.CreatedDate DESC"; 
                     $row = getList($sql);
                     foreach($row as $result){
                        $sql2 = "SELECT * FROM tbl_applied_jobs WHERE UserId='$userid' AND JobId='".$result['id']."'";
                        $rncnt2 = getRow($sql2);

                        $sql3 = "SELECT * FROM tbl_favourite_jobs WHERE UserId='$userid' AND JobId='".$result['id']."'";
        $rncnt3 = getRow($sql3);
        if($rncnt3 > 0){
            $savedid = 0;
        }
        else{
            $savedid = 1;
        }

                        ?>
            <div class="row mb-2">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush bg-none">
                               
                                <li class="list-group-item">
                                    <div class="row align-items-start g-2">
                                        <div class="col-auto" style="padding:0px 0px 0px 5px;">
                                            <a href="job-details.php?id=<?php echo $result['id']; ?>">
                                            <div class="avatar avatar-60 shadow-sm card rounded-15 p-1">
                                                <?php if($result['CompLogo'] == ''){?>
                                                <img src="comp_logo.jpg" alt="" class="rounded-15" style="width:52px;height: 52px;">
                                            <?php } else {?>
                                                <img src="../uploads/<?php echo $result['CompLogo'];?>" alt="" class="rounded-15" style="width:52px;height: 52px;">
                                            <?php } ?>
                                            </div></a>
                                        </div>
                                        <div class="col align-self-center min-width-0" style="padding-left: 8px;">
                                           <a href="job-details.php?id=<?php echo $result['id']; ?>" style="color:black;font-weight:600;font-size:14px;"><?php echo $result['Title']; ?></a><br>
                                            <p class="text-secondary size-12 mb-0" style="font-weight: 700;"><?php echo $result['CompName']; ?></p>
                                            <p class="text-secondary  mb-0" style="font-size:12px;"><?php echo $result['JobLocation']; ?></p>
                                            <p class="text-secondary size-12 mb-0" style="font-weight: 700;">&#8377;<?php echo $result['MinSalary'];?> - &#8377;<?php echo $result['MaxSalary'];?> / month</p>
                                    <div class="row mb-1">
                                        <div class="col-5" >
                                            <p class="text-secondary size-12 mb-0" style="font-weight: 700;"><?php echo $result['JobTypeName'];?>  </p>
                                        </div>

                                        <div class="col-7" style="padding:0px;">
                                            <p class="text-secondary size-12 mb-0" style="font-weight: 700;"><?php echo $result['Experience'];?> experience</p>
                                        </div>
                                    </div>
                                       
                                         <div class="swiper-container connectionwiper" style="padding-top:5px;">
                        <div class="swiper-wrapper">
                            <?php 

                            $SkillId = $result['SkillId'];
                            $query = "SELECT * FROM tbl_other_skills WHERE Status='1' AND id IN ($SkillId)";
                            if($MySkillId!=''){
                                $query.=" AND id NOT IN ($MySkillId)"; 
                            }
                           // echo $query;
                            $row2 = getList($query);
                            foreach($row2 as $result2){
                            ?>
                            <div class="swiper-slide">
                                 <a href="javascript:void(0)" class="btn btn-default btn-small shadow-sm " style="font-size: 12px;padding:5px 20px 5px 20px;border-color: #f6f6f6 !important;background-color: #f6f6f6 !important;color: black;"><?php echo $result2['Name'];?></a> 
                            </div>
                        <?php } 
                         $query = "SELECT * FROM tbl_other_skills WHERE Status='1' AND id IN ($SkillId) ";
                         if($MySkillId!=''){
                                $query.=" AND id IN ($MySkillId)"; 
                            }
             
                            $row2 = getList($query);
                            foreach($row2 as $result2){
                            ?>
                            <div class="swiper-slide">
                                 <a href="javascript:void(0)" class="btn btn-default active btn-small shadow-sm " style="font-size: 12px;padding:5px 20px 5px 20px;border-color: #d1d1d1 !important;background-color: #d1d1d1 !important;color: black;"><?php echo $result2['Name'];?></a> 
                            </div>
                           <!--  <div class="tag tag-large border active me-2 mb-3 shadow-sm"><?php echo $result2['Name'];?></div> -->
                            <?php } ?>
                          


                        </div>
                    </div>
                                    <?php if($rncnt2 > 0){?>
                                        <button type="button" class="btn btn-default btn-small shadow-sm " style="font-size: 12px;padding:5px 20px 5px 20px;" disabled>Applied</button> 
                                    <?php } else {?>
                                            <button type="button" onclick="applyJob(<?php echo $result['id']; ?>)" id="applybtn<?php echo $result['id']; ?>" class="btn btn-default btn-small shadow-sm " style="font-size: 12px;padding:5px 20px 5px 20px;">Apply Now</button> 
                                        <?php } ?>

                                         <input type="hidden" id="savedid<?php echo $result['id']; ?>" value="<?php echo $savedid;?>">

                                         <?php if($rncnt3 > 0){?>
                                            <a href="javascript:void(0)" class="btn btn-success btn-small shadow-sm  text-white" style="font-size: 12px;padding:5px 20px 5px 20px;" onclick="saveJob(<?php echo $result['id']; ?>)" id="savebtn<?php echo $result['id']; ?>"><i class="nav-icon bi bi-heart-fill" style="font-size:12px;"></i> Save</a>
                                      <?php } else {?>
                                        <a href="javascript:void(0)" class="btn btn-success btn-small shadow-sm  text-white" style="font-size: 12px;padding:5px 20px 5px 20px;" onclick="saveJob(<?php echo $result['id']; ?>)" id="savebtn<?php echo $result['id']; ?>"><i class="nav-icon bi bi-heart" style="font-size:12px;"></i> Save</a>
                                        <?php } ?>

                                        </div>
                                        <div class="col-auto text-end flex-shrink-0 ps-0">
                                            <p>...</p>
                                            <p class="text-secondary size-10 mb-0 maha-job-card-date">4d ago</p>
                                        </div>

                                        <!-- swiper categories -->
                                        <div style="padding-top: 10px;">
 <div class="alert alert-danger" role="alert" id="danger_message<?php echo $result['id']; ?>" style="display: none;padding: 12px 12px;"></div>
                           <div class="alert alert-success" role="alert" id="success_message<?php echo $result['id']; ?>" style="display: none;padding: 12px 12px;"></div>
                       </div>


                                    </div>
                                </li>
                                
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
<?php } ?>
        
            </div>
        </div>
        
 <div class="tabby-tab">
            <input type="radio" id="tab-3" name="tabby-tabs">
            <label for="tab-3">CONTRACTUAL JOBS</label>
            <div class="tabby-content overflow-auto" >
                   <?php 
                                 $sql = "SELECT tp.*,td.Name As Category,tu.CompName,tcm.Name As JobTypeName,tu.Photo AS CompLogo FROM tbl_post_jobs tp 
                    LEFT JOIN tbl_category td ON td.id=tp.CatId 
                    LEFT JOIN tbl_users tu ON tu.id=tp.CompId 
                    LEFT JOIN tbl_common_master tcm ON tcm.id=tp.JobType WHERE tp.DeletStatus=0 AND tp.JobCategory IN (16) 
                    
                     ORDER BY tp.CreatedDate DESC"; 
                     $row = getList($sql);
                     foreach($row as $result){
                        $sql2 = "SELECT * FROM tbl_applied_jobs WHERE UserId='$userid' AND JobId='".$result['id']."'";
                        $rncnt2 = getRow($sql2);

                        $sql3 = "SELECT * FROM tbl_favourite_jobs WHERE UserId='$userid' AND JobId='".$result['id']."'";
        $rncnt3 = getRow($sql3);
        if($rncnt3 > 0){
            $savedid = 0;
        }
        else{
            $savedid = 1;
        }

                        ?>
            <div class="row mb-2">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush bg-none">
                               
                                <li class="list-group-item">
                                    <div class="row align-items-start g-2">
                                        <div class="col-auto" style="padding:0px 0px 0px 5px;">
                                            <a href="job-details.php?id=<?php echo $result['id']; ?>">
                                            <div class="avatar avatar-60 shadow-sm card rounded-15 p-1">
                                                <?php if($result['CompLogo'] == ''){?>
                                                <img src="comp_logo.jpg" alt="" class="rounded-15" style="width:52px;height: 52px;">
                                            <?php } else {?>
                                                <img src="../uploads/<?php echo $result['CompLogo'];?>" alt="" class="rounded-15" style="width:52px;height: 52px;">
                                            <?php } ?>
                                            </div></a>
                                        </div>
                                        <div class="col align-self-center min-width-0" style="padding-left: 8px;">
                                           <a href="job-details.php?id=<?php echo $result['id']; ?>" style="color:black;"><?php echo $result['Title']; ?></a><br>
                                            <p class="text-secondary size-12 mb-0" style="font-weight: 700;"><?php echo $result['CompName']; ?></p>
                                            <p class="text-secondary  mb-0" style="font-size:12px;"><?php echo $result['JobLocation']; ?></p>
                                            <p class="text-secondary size-12 mb-0" style="font-weight: 700;">&#8377;<?php echo $result['MinSalary'];?> - &#8377;<?php echo $result['MaxSalary'];?> / month</p>
                                    <div class="row mb-1">
                                        <div class="col-5" >
                                            <p class="text-secondary size-12 mb-0" style="font-weight: 700;"><?php echo $result['JobTypeName'];?>  </p>
                                        </div>

                                        <div class="col-7" style="padding:0px;">
                                            <p class="text-secondary size-12 mb-0" style="font-weight: 700;"><?php echo $result['Experience'];?> experience</p>
                                        </div>
                                    </div>
                                       
                                         <div class="swiper-container connectionwiper" style="padding-top:5px;">
                        <div class="swiper-wrapper">
                            <?php 

                            $SkillId = $result['SkillId'];
                            $query = "SELECT * FROM tbl_other_skills WHERE Status='1' AND id IN ($SkillId)";
                            if($MySkillId!=''){
                                $query.=" AND id NOT IN ($MySkillId)"; 
                            }
                           // echo $query;
                            $row2 = getList($query);
                            foreach($row2 as $result2){
                            ?>
                            <div class="swiper-slide">
                                 <a href="javascript:void(0)" class="btn btn-default btn-small shadow-sm " style="font-size: 12px;padding:5px 20px 5px 20px;border-color: #f6f6f6 !important;background-color: #f6f6f6 !important;color: black;"><?php echo $result2['Name'];?></a> 
                            </div>
                        <?php } 
                         $query = "SELECT * FROM tbl_other_skills WHERE Status='1' AND id IN ($SkillId) ";
                         if($MySkillId!=''){
                                $query.=" AND id IN ($MySkillId)"; 
                            }
             
                            $row2 = getList($query);
                            foreach($row2 as $result2){
                            ?>
                            <div class="swiper-slide">
                                 <a href="javascript:void(0)" class="btn btn-default active btn-small shadow-sm " style="font-size: 12px;padding:5px 20px 5px 20px;border-color: #d1d1d1 !important;background-color: #d1d1d1 !important;color: black;"><?php echo $result2['Name'];?></a> 
                            </div>
                           <!--  <div class="tag tag-large border active me-2 mb-3 shadow-sm"><?php echo $result2['Name'];?></div> -->
                            <?php } ?>
                          


                        </div>
                    </div>
                                    <?php if($rncnt2 > 0){?>
                                        <button type="button" class="btn btn-default btn-small shadow-sm " style="font-size: 12px;padding:5px 20px 5px 20px;" disabled>Applied</button> 
                                    <?php } else {?>
                                            <button type="button" onclick="applyJob(<?php echo $result['id']; ?>)" id="applybtn<?php echo $result['id']; ?>" class="btn btn-default btn-small shadow-sm " style="font-size: 12px;padding:5px 20px 5px 20px;">Apply Now</button> 
                                        <?php } ?>

                                         <input type="hidden" id="savedid<?php echo $result['id']; ?>" value="<?php echo $savedid;?>">

                                         <?php if($rncnt3 > 0){?>
                                            <a href="javascript:void(0)" class="btn btn-success btn-small shadow-sm  text-white" style="font-size: 12px;padding:5px 20px 5px 20px;" onclick="saveJob(<?php echo $result['id']; ?>)" id="savebtn<?php echo $result['id']; ?>"><i class="nav-icon bi bi-heart-fill" style="font-size:12px;"></i> Save</a>
                                      <?php } else {?>
                                        <a href="javascript:void(0)" class="btn btn-success btn-small shadow-sm  text-white" style="font-size: 12px;padding:5px 20px 5px 20px;" onclick="saveJob(<?php echo $result['id']; ?>)" id="savebtn<?php echo $result['id']; ?>"><i class="nav-icon bi bi-heart" style="font-size:12px;"></i> Save</a>
                                        <?php } ?>

                                        </div>
                                        <div class="col-auto text-end flex-shrink-0 ps-0">
                                            <p>...</p>
                                            <p class="text-secondary size-10 mb-0 maha-job-card-date">4d ago</p>
                                        </div>

                                        <!-- swiper categories -->
                                        <div style="padding-top: 10px;">
 <div class="alert alert-danger" role="alert" id="danger_message<?php echo $result['id']; ?>" style="display: none;padding: 12px 12px;"></div>
                           <div class="alert alert-success" role="alert" id="success_message<?php echo $result['id']; ?>" style="display: none;padding: 12px 12px;"></div>
                       </div>


                                    </div>
                                </li>
                                
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
<?php } ?>
        
            </div>
        </div>

       
        
    </div>
                </div>
            </div>
        </div>
        <!-- main page content ends -->

    </main>
    <!-- Page ends-->

<?php include 'footer.php' ?>
    <!-- Menu Modal -->
     <?php include 'inc-home-filter.php';?>

    <!-- filter menu ends-->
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
     <script type="text/javascript">
        function map(zoomlvl){
             var zoomlevel = $('#zoomlevel').val();
    var locations = [
    <?php $sql11 = "SELECT latitude,longitude,Address,id,CompName FROM tbl_users WHERE latitude!='' AND longitude!='' AND Roll=3";
    $row22 = getList($sql11);
    foreach($row22 as $result){?>
      ['<?php echo $result['CompName'];?>', <?php echo $result['latitude'];?>, <?php echo $result['longitude'];?>, <?php echo $result['id'];?>],
      <?php } ?>
    ];

    var map = new google.maps.Map(document.getElementById('map'), {
      zoom: zoomlvl,
      center: new google.maps.LatLng(<?php echo $MyLattitude;?>, <?php echo $MyLongitude;?>),
      mapTypeId: google.maps.MapTypeId.ROADMAP
    });

    var infowindow = new google.maps.InfoWindow();

    var marker, i;
    var iconBase = '';
    for (i = 0; i < locations.length; i++) {  
      marker = new google.maps.Marker({
        position: new google.maps.LatLng(locations[i][1], locations[i][2]),
        map: map,
        icon: {
   //url: iconBase + 'shopmarker.webp',
   //size: new google.maps.Size(20, 80),
   //scaledSize: new google.maps.Size(20, 80),
   //anchor: new google.maps.Point(0, 50)
  }
      });

      google.maps.event.addListener(marker, 'click', (function(marker, i) {
        return function() {
          infowindow.setContent(locations[i][0]);
          infowindow.open(map, marker);
        }
      })(marker, i));
    }
        }
       
  </script>
<script type="text/javascript">
    function getKm(km,id,zoom){
        $('#zoomlevel').val(zoom);
        var prevkm = $('#prevkm').val();
        $('#'+prevkm).removeClass('active');
        $('#'+id).addClass('active');
        $('#prevkm').val(id);
        companyList();
        sliderCompanyList(km);
        map(zoom);
    }
    function companyList(){
        var action = 'companyList';
      $.ajax({
  type: "POST",
  url: "ajax_files/ajax_companies.php",
   data:{action:action},  
  success: function(data){
    console.log(data);
      $('#companylist').html(data);
  }
  });
    }

    function sliderCompanyList(km){
        var action = 'sliderCompanyList';
      $.ajax({
  type: "POST",
  url: "ajax_files/ajax_companies.php",
   data:{action:action,km:km},  
  success: function(data){
    console.log(data);
      $('#slidercomplists').html(data);
  }
  });
    }

    $(document).ready(function(){
        map(12);
companyList(10);
sliderCompanyList(10);
         });
</script>
</body>

</html>