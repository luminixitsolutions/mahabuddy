 <div class="filter">
        <div class="card shadow h-100">
            <div class="card-header">
                <div class="row">
                    <div class="col align-self-center">
                        <!-- <div class="form-floating">
                            <input type="text" class="form-control" id="search_text" oninput="searchJobRoll()"  placeholder="Search Job Roll">
                            <label for="input-select">Search Work Location</label>
                            
                            
                        
                        </div> -->
                         <div class="mb-1">
                    <h6>Filter By Salary</h6>
                </div>
               
                    </div>
                    <div class="col-auto px-0" style="padding-right: 10px !important;">
                        <button style="border-radius: 50%;" class="btn btn-default btn-44 filter-btn">
                                <i class="bi bi-x-circle size-22"></i>
                            </button>
                    </div>
                </div>
            </div>
            <div class=" overflow-auto">
                
               
            <div class="form-group floating-form-group active mb-4 salarylist">
                
                

                
            </div>
           
        </div>
    </div>
    </div>
    <input type="hidden" value="<?php echo $userid;?>" id="UserId" name="UserId" >
<input type="hidden" id="SalaryRangeId" name="SalaryRange" value="">
  <input type="hidden" id="SkillId" name="SkillId" value="">
  <input type="hidden" id="RecentPostId" name="RecentPostId" value="">
  <input type="hidden" id="JobTypeId" name="JobTypeId" value="">
     <div class="filter2">
        <div class="card shadow h-100">
            <div class="card-header">
                <div class="row">
                    <div class="col align-self-center">
                       <div class="form-floating">
                            <input type="text" class="form-control" id="search_text" oninput="searchJobRoll()"  placeholder="Search Job Roll">
                            <label for="input-select">Search Skills</label>
                            
                            
                        
                        </div> 
                         
               
                    </div>
                    <div class="col-auto px-0" style="padding-right: 10px !important;">
                        <button style="border-radius: 50%;" class="btn btn-default btn-44 filter-btn2">
                                <i class="bi bi-x-circle size-22"></i>
                            </button>
                    </div>
                </div>
            </div>
            <div class=" overflow-auto">
                
               
            <div class="form-group floating-form-group active mb-4 skilllist">
                
                

                
            </div>
           
        </div>
    </div>
    </div>

    <div class="filter3">
        <div class="card shadow h-100">
            <div class="card-header">
                <div class="row">
                    <div class="col align-self-center">
                      <!--  <div class="form-floating">
                            <input type="text" class="form-control" id="search_text" oninput="searchJobRoll()"  placeholder="Search Job Roll">
                            <label for="input-select">Search Skills</label>
                            
                            
                        
                        </div>  -->
                         
               <div class="mb-1">
                    <h6>Filter By Recent Posts</h6>
                </div>
               
                    </div>
                    <div class="col-auto px-0" style="padding-right: 10px !important;">
                        <button style="border-radius: 50%;" class="btn btn-default btn-44 filter-btn3">
                                <i class="bi bi-x-circle size-22"></i>
                            </button>
                    </div>
                </div>
            </div>
            <div class=" overflow-auto">
                
               
            <div class="form-group floating-form-group active mb-4 recentpostlist">
                
                

                
            </div>
           
        </div>
    </div>
    </div>

    <div class="filter4">
        <div class="card shadow h-100">
            <div class="card-header">
                <div class="row">
                    <div class="col align-self-center">
                      <!--  <div class="form-floating">
                            <input type="text" class="form-control" id="search_text" oninput="searchJobRoll()"  placeholder="Search Job Roll">
                            <label for="input-select">Search Skills</label>
                            
                            
                        
                        </div>  -->
                         
               <div class="mb-1">
                    <h6>Filter By Job Type</h6>
                </div>
               
                    </div>
                    <div class="col-auto px-0" style="padding-right: 10px !important;">
                        <button style="border-radius: 50%;" class="btn btn-default btn-44 filter-btn4">
                                <i class="bi bi-x-circle size-22"></i>
                            </button>
                    </div>
                </div>
            </div>
            <div class=" overflow-auto">
                
               
            <div class="form-group floating-form-group active mb-4 jobtypelist">
                
                

                
            </div>
           
        </div>
    </div>
    </div>