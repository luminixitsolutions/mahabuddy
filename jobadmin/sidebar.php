
<?php 
	$user_id = $_SESSION['Admin']['id'];
	$sql77 = "SELECT * FROM tbl_admin WHERE id='$user_id'";
	$row77 = getRecord($sql77);
 ?>
<div class="page-loader">
<div class="bg-primary"></div>
</div>
<div id="layout-sidenav" class="layout-sidenav sidenav sidenav-vertical layout-sidenav-modern logo-dark">
<div class="app-brand demo">
<span class="app-brand-logo demo">
<a href="dashboard.php" class="app-brand-text demo sidenav-text font-weight-normal ml-2">	
<img src="../jobcompany/logo.jpg" alt="<?php echo $Proj_Title; ?>" class="img-fluid" style="width: 100px;">
</a>
</span>
<a href="dashboard.php" class="app-brand-text demo sidenav-text font-weight-normal ml-2">	
</a>
<a href="javascript:" class="layout-sidenav-toggle sidenav-link text-large ml-auto">
<i class="ion ion-md-menu align-middle"></i>
</a>
</div>
<div class="sidenav-divider mt-0"></div>
<ul class="sidenav-inner py-1">
<li class="sidenav-header small font-weight-semibold">Admin Panel</li>
<li class="sidenav-divider mb-1"></li>
<li class="sidenav-item <?php if($Page=='Dashboard') {?> open active <?php } ?>">
<a href="dashboard.php" class="sidenav-link">
<i class="sidenav-icon feather icon-home"></i>
<div>Dashboard</div>
<?php if($Page=='Dashboard') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>

<li class="sidenav-item <?php if($Page=='Chef-Auditor-Requests') {?> open active <?php } ?>">
<a href="chef-auditor-requests.php" class="sidenav-link">
<i class="sidenav-icon feather icon-clipboard"></i>
<div>Chef/Auditor requests</div>
<?php if($Page=='Chef-Auditor-Requests') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>

<!--<li class="sidenav-item open active">
<a href="#" class="sidenav-link">
<i class="sidenav-icon feather icon-home"></i>
<div>Enquiry</div>
<?php if($Page=='Enquiry') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>-->

<!-- <li class="sidenav-item open active">
<a href="notification.php" class="sidenav-link">
<i class="sidenav-icon feather icon-bell"></i>
<div>Notifications</div>
<?php if($Page=='Notifications') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li> -->

<!-- <li class="sidenav-item open active">
<a href="send-mails.php" class="sidenav-link">
<i class="sidenav-icon feather icon-home"></i>
<div>Mails</div>
<?php if($Page=='Mails') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li> -->

<li class="sidenav-item <?php if($MainPage=='Masters') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<i class="sidenav-icon feather icon-layers"></i>
<div>Masters</div>
</a>
<ul class="sidenav-menu">
<li class="sidenav-item <?php if($Page=='Location') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<div>Locations</div>
</a>
<ul class="sidenav-menu">
<li class="sidenav-item">
<a href="country.php" class="sidenav-link">
<div>Country</div>
<?php if($Page2=='Country') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>	
</a>
</li>
<li class="sidenav-item">
<a href="state.php" class="sidenav-link">
<div>State</div>
<?php if($Page2=='State') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>	
</a>
</li>
<li class="sidenav-item">
<a href="city.php" class="sidenav-link">
<div>City/District</div>
<?php if($Page2=='City') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>	
</a>
</li>
 <li class="sidenav-item">
<a href="area.php" class="sidenav-link">
<div>Area</div>
<?php if($Page2=='Area') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>	
</a>
</li> 
</ul>
</li>

<li class="sidenav-item">
<a href="category.php" class="sidenav-link">
<div>Job Rolls</div>
<?php if($Page=='Category') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>

<!-- <li class="sidenav-item">
<a href="view-skills.php" class="sidenav-link">
<div>Skills</div>
<?php if($Page=='Courses') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li> -->

<li class="sidenav-item">
<a href="other-skills.php" class="sidenav-link">
<div>Skills</div>
<?php if($Page=='Other-Skills') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>

<li class="sidenav-item">
<a href="packages.php" class="sidenav-link">
<div>Subscription Packages</div>
<?php if($Page=='Packages') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>

<li class="sidenav-item">
<a href="common-master.php?pageid=1" class="sidenav-link">
<div>Job Types</div>
<?php if($Page=='Job-Types') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>

<li class="sidenav-item">
<a href="common-master.php?pageid=2" class="sidenav-link">
<div>Educations</div>
<?php if($Page=='Educations') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>

<li class="sidenav-item">
<a href="common-master.php?pageid=4" class="sidenav-link">
<div>Jobs Category</div>
<?php if($Page=='Job-Category') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>

<li class="sidenav-item">
<a href="salary-range.php" class="sidenav-link">
<div>Salary Range</div>
<?php if($Page=='Salary') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>

<li class="sidenav-item">
<a href="chef-auditor-master.php" class="sidenav-link">
<div>Chef/Auditor Master</div>
<?php if($Page=='Chef-Auditor-Master') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>

<li class="sidenav-item">
<a href="faqs.php" class="sidenav-link">
<div>Help</div>
<?php if($Page=='Faq') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>

<li class="sidenav-item">
<a href="home-sliders.php" class="sidenav-link">
<div>Home Slider</div>
<?php if($Page=='Home-Slider') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>

</ul>
</li>

<li class="sidenav-item <?php if($MainPage=='Students') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<i class="sidenav-icon feather icon-user-check"></i>
<div>Candidate</div>
</a>
<ul class="sidenav-menu">
<li class="sidenav-item">
<a href="add-candidate.php" class="sidenav-link">
<div> Add Candidate</div>
<?php if($Page=='Add-Students') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="view-candidate.php" class="sidenav-link">
<div> View Candidate</div>
<?php if($Page=='View-Students') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>

</ul>
</li>

<li class="sidenav-item <?php if($MainPage=='Faculty') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<i class="sidenav-icon feather icon-briefcase"></i>
<div>Company</div>
</a>
<ul class="sidenav-menu">
<li class="sidenav-item">
<a href="add-company.php" class="sidenav-link">
<div> Add Company</div>
<?php if($Page=='Add-Faculty') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="view-company.php" class="sidenav-link">
<div> View Company</div>
<?php if($Page=='View-Faculty') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
</ul>
</li>

<li class="sidenav-item <?php if($MainPage=='ChefAccount') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<i class="sidenav-icon feather icon-award"></i>
<div>Chef Account</div>
</a>
<ul class="sidenav-menu">
<li class="sidenav-item">
<a href="add-chef-account.php" class="sidenav-link">
<div>Add Chef Account</div>
<?php if($Page=='Add-Chef-Account') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="view-chef-account.php" class="sidenav-link">
<div>View Chef Accounts</div>
<?php if($Page=='View-Chef-Account') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
</ul>
</li>

<li class="sidenav-item <?php if($MainPage=='AuditorAccount') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<i class="sidenav-icon feather icon-eye"></i>
<div>Auditor Account</div>
</a>
<ul class="sidenav-menu">
<li class="sidenav-item">
<a href="add-auditor-account.php" class="sidenav-link">
<div>Add Auditor Account</div>
<?php if($Page=='Add-Auditor-Account') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="view-auditor-account.php" class="sidenav-link">
<div>View Auditor Accounts</div>
<?php if($Page=='View-Auditor-Account') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
</ul>
</li>

 <li class="sidenav-item <?php if($MainPage=='Franchise') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<i class="sidenav-icon feather icon-map-pin"></i>
<div>Franchise</div>
</a>
<ul class="sidenav-menu">
<li class="sidenav-item">
<a href="add-franchise.php" class="sidenav-link">
<div> Add Franchise</div>
<?php if($Page=='Add-Franchise') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="view-franchise.php" class="sidenav-link">
<div> View Franchise</div>
<?php if($Page=='View-Franchise') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
</ul>
</li> 

<li class="sidenav-item <?php if($MainPage=='Employee') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<i class="sidenav-icon feather icon-users"></i>
<div>Employee</div>
</a>
<ul class="sidenav-menu">
<li class="sidenav-item">
<a href="add-employee.php" class="sidenav-link">
<div> Add Employee</div>
<?php if($Page=='Add-Employee') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="view-employee.php" class="sidenav-link">
<div> View Employee</div>
<?php if($Page=='View-Employee') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>

</ul>
</li>

<li class="sidenav-item <?php if($MainPage=='Freelancer') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<i class="sidenav-icon feather icon-share-2"></i>
<div>Freelancer/Business Partner</div>
</a>
<ul class="sidenav-menu"> 
<li class="sidenav-item">
<a href="add-freelancer.php" class="sidenav-link">
<div> Add Business Partner</div>
<?php if($Page=='Add-Freelancer') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="view-freelancer.php" class="sidenav-link">
<div> View Business Partner</div>
<?php if($Page=='View-Freelancer') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="view-partner-companies.php" class="sidenav-link">
<div> Company List</div>
<?php if($Page=='Company-List') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="view-partner-candidates.php" class="sidenav-link">
<div> Job Seeker List</div>
<?php if($Page=='Job-Seeker-List') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
</ul>
</li>

<li class="sidenav-item <?php if($MainPage=='Job-Post') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<i class="sidenav-icon feather icon-file-text"></i>
<div>Job Post</div>
</a>
<ul class="sidenav-menu">
<li class="sidenav-item">
<a href="post-job.php" class="sidenav-link">
<div> Post Job </div>
<?php if($Page=='Post-Job') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="view-job-posts.php" class="sidenav-link">
<div> View Job Post</div>
<?php if($Page=='View-Job-Post') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
</ul>
</li>


<!-- <li class="sidenav-item <?php if($MainPage=='Test-Series') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<i class="sidenav-icon feather icon-users"></i>
<div>Skill Test</div>
</a>
<ul class="sidenav-menu">
<li class="sidenav-item">
<a href="test-series.php" class="sidenav-link">
<div> Exam Name </div>
<?php if($Page=='TestSeries') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>	
<li class="sidenav-item">
<a href="add-question-answer.php" class="sidenav-link">
<div> Add Question & Answer </div>
<?php if($Page=='Add-Ques-Ans') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="view-question-answer.php" class="sidenav-link">
<div> View Question & Answer</div>
<?php if($Page=='View-Ques-Ans') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
</ul>
</li>
 -->

<li class="sidenav-item <?php if($MainPage=='Reports') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<i class="sidenav-icon feather icon-bar-chart-2"></i>
<div>Reports</div>
</a>
<ul class="sidenav-menu">
<li class="sidenav-item">
<a href="employee-reports.php" class="sidenav-link">
<div> Employee Reports</div>
<?php if($Page=='Employee-Reports') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="company-reports.php" class="sidenav-link">
<div> Company Reports</div>
<?php if($Page=='Company-Reports') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<!-- <li class="sidenav-item">
<a href="recruiter-reports.php" class="sidenav-link">
<div> Recruiter Reports</div>
<?php if($Page=='Recruiter-Reports') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li> -->
<li class="sidenav-item">
<a href="job-post-reports.php" class="sidenav-link">
<div> Job Post Reports</div>
<?php if($Page=='Job-Post-Reports') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="applied-job-reports.php" class="sidenav-link">
<div> Applied Jobs Reports</div>
<?php if($Page=='Applied-Job-Reports') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
</ul>
</li>

<!-- <li class="sidenav-item <?php if($MainPage=='News') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<i class="sidenav-icon feather icon-users"></i>
<div>News</div>
</a>
<ul class="sidenav-menu">
<li class="sidenav-item">
<a href="add-news.php" class="sidenav-link">
<div> Create News</div>
<?php if($Page=='Add-News') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="view-news.php" class="sidenav-link">
<div> View News</div>
<?php if($Page=='View-News') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
</ul>
</li> -->





<li class="sidenav-item <?php if($MainPage=='Page') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<i class="sidenav-icon feather icon-smartphone"></i>
<div>App Information</div>
</a>
<ul class="sidenav-menu">
<!-- <li class="sidenav-item">
<a href="view-pages.php" class="sidenav-link">
<div> Pages</div>
<?php if($Page=='View-Page') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li> -->

<li class="sidenav-item">
<a href="image-gallery.php" class="sidenav-link">
<div> Image Gallery</div>
<?php if($Page=='Image-Gallery') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="video-gallery.php" class="sidenav-link">
<div> Video Gallery</div>
<?php if($Page=='Video-Gallery') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item ">
<a href="testimonials.php" class="sidenav-link">
<div>Testimonials</div>
<?php if($Page=='Testimonials') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>

<li class="sidenav-item">
<a href="about-us.php" class="sidenav-link">
<div>About Us</div>
<?php if($Page=='About') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>

<li class="sidenav-item">
<a href="terms-and-condition.php" class="sidenav-link">
<div>Terms & Condition</div>
<?php if($Page=='Terms-Condition') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>

<li class="sidenav-item">
<a href="privacy-policy.php" class="sidenav-link">
<div>Privacy Policy</div>
<?php if($Page=='Privacy-Policy') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>

<!-- <li class="sidenav-item">
<a href="view-blogs.php" class="sidenav-link">
<div> Blogs</div>
<?php if($Page=='View-Blogs') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li> -->
</ul>
</li>

<li class="sidenav-item <?php if($MainPage=='Account') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<i class="sidenav-icon feather icon-lock"></i>
<div>Account Settings</div>
</a>
<ul class="sidenav-menu">
 <li class="sidenav-item <?php if($Page=='Company') {?> active <?php } ?>">
<a href="company-information.php" class="sidenav-link">
<div><i class="feather icon-user text-muted"></i> Profile</div>
</a>
</li>	
<li class="sidenav-item ">
<a href="change-password.php" class="sidenav-link">
<div><i class="feather icon-unlock text-muted"></i> Change Password</div>
<?php if($Page=='Change-Password') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="logout.php" class="sidenav-link">
<div><i class="feather icon-power text-danger"></i> Log Out</div>
</a>
</li>
</ul>
</li>

</ul>
</div>

