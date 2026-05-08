<?php include_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en" class="default-style layout-fixed layout-navbar-fixed">
<head>
<title><?php echo $Proj_Title; ?> - Login</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
<meta name="description" content="" />
<meta name="keywords" content="">
<meta name="author" content="" />
<?php include_once 'header_script.php'; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
.job-portal-login {
  font-family: 'Plus Jakarta Sans', 'Roboto', sans-serif;
  min-height: 100vh;
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 1.5rem;
  overflow: hidden;
}
.job-portal-login__bg {
  position: absolute;
  inset: 0;
  background: url('assets/img/bg/21.jpg') center/cover no-repeat;
  z-index: 0;
}
.job-portal-login__bg::after {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg, rgba(13, 59, 102, 0.88) 0%, rgba(18, 94, 78, 0.82) 45%, rgba(8, 40, 70, 0.9) 100%);
  z-index: 1;
}
.job-portal-login__pattern {
  position: absolute;
  inset: 0;
  z-index: 2;
  opacity: 0.06;
  background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
  pointer-events: none;
}
.job-portal-login__inner {
  position: relative;
  z-index: 3;
  width: 100%;
  max-width: 920px;
}
.job-portal-login__shell {
  display: flex;
  flex-wrap: wrap;
  border-radius: 1.25rem;
  overflow: hidden;
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35), 0 0 0 1px rgba(255, 255, 255, 0.08);
  background: #fff;
}
.job-portal-login__hero {
  flex: 1 1 320px;
  min-height: 320px;
  background: linear-gradient(160deg, #0d3b66 0%, #125e4e 55%, #0a4d5c 100%);
  color: #fff;
  padding: 2.5rem 2rem;
  display: flex;
  flex-direction: column;
  justify-content: center;
  position: relative;
}
.job-portal-login__hero::before {
  content: '';
  position: absolute;
  top: -40%;
  right: -30%;
  width: 280px;
  height: 280px;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.08);
}
.job-portal-login__hero-badge {
  display: inline-block;
  font-size: 0.7rem;
  font-weight: 600;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  padding: 0.35rem 0.65rem;
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.15);
  margin-bottom: 1rem;
}
.job-portal-login__hero h1 {
  font-size: 1.65rem;
  font-weight: 700;
  line-height: 1.25;
  margin-bottom: 0.75rem;
  position: relative;
}
.job-portal-login__hero p.lead {
  font-size: 0.95rem;
  opacity: 0.92;
  line-height: 1.55;
  margin-bottom: 1.5rem;
  position: relative;
}
.job-portal-login__hero-list {
  list-style: none;
  padding: 0;
  margin: 0;
  position: relative;
}
.job-portal-login__hero-list li {
  display: flex;
  align-items: flex-start;
  gap: 0.65rem;
  font-size: 0.875rem;
  margin-bottom: 0.85rem;
  opacity: 0.95;
}
.job-portal-login__hero-list li:last-child { margin-bottom: 0; }
.job-portal-login__hero-list .jp-icon {
  flex-shrink: 0;
  width: 1.35rem;
  height: 1.35rem;
  border-radius: 0.35rem;
  background: rgba(255, 255, 255, 0.18);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 0.75rem;
}
.job-portal-login__form-wrap {
  flex: 1 1 380px;
  padding: 2.25rem 2rem 2.5rem;
  background: #fafbfc;
}
@media (min-width: 768px) {
  .job-portal-login__form-wrap {
    padding: 2.75rem 2.5rem 3rem;
  }
}
.job-portal-login__logo {
  text-align: center;
  margin-bottom: 1.5rem;
}
.job-portal-login__logo img {
  max-width: 200px;
  height: auto;
}
.job-portal-login__title {
  text-align: center;
  margin-bottom: 0.35rem;
}
.job-portal-login__title h2 {
  font-size: 1.35rem;
  font-weight: 700;
  color: #1a2332;
  margin: 0;
}
.job-portal-login__title p {
  font-size: 0.9rem;
  color: #5c6b7a;
  margin: 0.35rem 0 0;
}
.job-portal-login .jp-input-wrap {
  position: relative;
}
.job-portal-login .jp-input-wrap .jp-input-icon--suffix {
  position: absolute;
  right: 0.85rem;
  left: auto;
  top: 50%;
  transform: translateY(-50%);
  color: #8b9aab;
  font-size: 1.05rem;
  pointer-events: none;
  z-index: 1;
  line-height: 1;
}
.job-portal-login .jp-toggle-password {
  position: absolute;
  right: 0.35rem;
  top: 50%;
  transform: translateY(-50%);
  z-index: 2;
  width: 2.4rem;
  height: 2.4rem;
  padding: 0;
  margin: 0;
  border: none;
  background: transparent;
  color: #8b9aab;
  border-radius: 0.45rem;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: color 0.2s, background 0.2s;
}
.job-portal-login .jp-toggle-password:hover {
  color: #125e4e;
  background: rgba(18, 94, 78, 0.08);
}
.job-portal-login .jp-toggle-password:focus {
  outline: none;
  box-shadow: 0 0 0 2px rgba(18, 94, 78, 0.3);
}
.job-portal-login .jp-toggle-password .feather {
  width: 1.15rem;
  height: 1.15rem;
}
.job-portal-login .jp-toggle-password .jp-pw-eye-closed {
  display: none;
}
.job-portal-login .jp-toggle-password.is-visible .jp-pw-eye-open {
  display: none;
}
.job-portal-login .jp-toggle-password.is-visible .jp-pw-eye-closed {
  display: block;
}
.job-portal-login .jp-input-wrap .form-control {
  padding-left: 0.9rem;
  padding-right: 2.75rem;
  height: calc(1.5em + 1rem + 4px);
  border-radius: 0.65rem;
  border: 1px solid #e1e8ef;
  background: #fff;
  font-size: 0.95rem;
  transition: border-color 0.2s, box-shadow 0.2s;
}
.job-portal-login .jp-input-wrap .form-control:focus {
  border-color: #125e4e;
  box-shadow: 0 0 0 3px rgba(18, 94, 78, 0.15);
  background: #fff;
}
.job-portal-login .form-label {
  font-weight: 600;
  font-size: 0.8rem;
  color: #3d4f5f;
  margin-bottom: 0.4rem;
}
.job-portal-login .form-group { margin-bottom: 1.15rem; }
.job-portal-login__submit {
  width: 100%;
  border: none;
  border-radius: 0.65rem;
  padding: 0.75rem 1.25rem;
  font-weight: 600;
  font-size: 0.95rem;
  letter-spacing: 0.04em;
  text-transform: uppercase;
  background: linear-gradient(135deg, #125e4e 0%, #0d4a52 100%);
  color: #fff;
  box-shadow: 0 4px 14px rgba(18, 94, 78, 0.4);
  transition: transform 0.15s, box-shadow 0.2s;
}
.job-portal-login__submit:hover:not(:disabled) {
  transform: translateY(-1px);
  box-shadow: 0 8px 22px rgba(18, 94, 78, 0.45);
  color: #fff;
}
.job-portal-login__submit:disabled {
  opacity: 0.85;
  cursor: not-allowed;
}
.job-portal-login__foot {
  text-align: center;
  margin-top: 1.5rem;
  font-size: 0.75rem;
  color: #8b9aab;
}
.job-portal-login__foot i {
  margin-right: 0.35rem;
  color: #125e4e;
}
</style>
</head>
<body>

<div class="page-loader">
<div class="bg-primary"></div>
</div>

<div class="job-portal-login">
  <div class="job-portal-login__bg" aria-hidden="true"></div>
  <div class="job-portal-login__pattern" aria-hidden="true"></div>
  <div class="job-portal-login__inner">
    <div class="job-portal-login__shell">
      <div class="job-portal-login__hero d-none d-md-flex">
        <span class="job-portal-login__hero-badge">Admin portal</span>
        <h1><?php echo htmlspecialchars($Proj_Title, ENT_QUOTES, 'UTF-8'); ?></h1>
        <p class="lead">Manage job listings, employer accounts, and candidate applications from one secure dashboard built for hiring teams.</p>
        <ul class="job-portal-login__hero-list">
          <li>
            <span class="jp-icon"><i class="ion ion-md-briefcase"></i></span>
            <span>Post and moderate job openings across categories and locations.</span>
          </li>
          <li>
            <span class="jp-icon"><i class="ion ion-md-people"></i></span>
            <span>Review applications and keep employer data organized.</span>
          </li>
          <li>
            <span class="jp-icon"><i class="ion ion-md-checkmark-circle"></i></span>
            <span>Track activity and keep your job portal running smoothly.</span>
          </li>
        </ul>
      </div>
      <div class="job-portal-login__form-wrap">
        <div class="job-portal-login__logo">
          <img src="../jobcompany/logo.jpg" alt="<?php echo htmlspecialchars($Proj_Title, ENT_QUOTES, 'UTF-8'); ?>">
        </div>
        <p class="d-md-none text-center small text-muted mb-0 px-2"><?php echo htmlspecialchars($Proj_Title, ENT_QUOTES, 'UTF-8'); ?> · Admin</p>
        <div class="job-portal-login__title">
          <h2>Welcome back</h2>
          <p>Sign in to the admin panel</p>
        </div>

        <form id="validation-form" method="post" class="mt-4">
          <div class="form-group">
            <label class="form-label" for="login-username">Username</label>
            <div class="jp-input-wrap">
              <input type="text" id="login-username" name="Username" class="form-control" placeholder="Enter your username" required autocomplete="username">
              <span class="jp-input-icon--suffix" aria-hidden="true"><i class="ion ion-md-person"></i></span>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label" for="login-password">Password</label>
            <div class="jp-input-wrap">
              <input type="password" id="login-password" name="Password" class="form-control" placeholder="Enter your password" required autocomplete="current-password">
              <button type="button" class="jp-toggle-password" id="toggle-password" aria-label="Show password" aria-pressed="false" title="Show password">
                <i class="feather icon-eye jp-pw-eye-open" aria-hidden="true"></i>
                <i class="feather icon-eye-off jp-pw-eye-closed" aria-hidden="true"></i>
              </button>
            </div>
          </div>
          <input type="hidden" name="Roll" value="">
          <button type="submit" id="submit" class="btn job-portal-login__submit mt-1">Sign in</button>
        </form>

        <p class="job-portal-login__foot"><i class="ion ion-md-shield"></i> Secure connection for authorized staff only</p>
      </div>
    </div>
  </div>
</div>


<?php include_once 'footer_script.php'; ?>

<script type="text/javascript">
function error_toast(){
    var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
   $.growl.error({
      title:    'Error',
      message:  'Invalid Username / Password',
      location: isRtl ? 'tl' : 'tr'
    });
  }
    function success_toast(){
    var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
   $.growl.success({
      title:    'Success',
      message:  'Login Successfull! Please Wait...',
      location: isRtl ? 'tl' : 'tr'
    });
  }
	 $(document).ready(function(){
	 		$('#toggle-password').on('click', function() {
	 			var $input = $('#login-password');
	 			var $btn = $(this);
	 			var showing = $input.attr('type') === 'password';
	 			$input.attr('type', showing ? 'text' : 'password');
	 			$btn.toggleClass('is-visible', showing);
	 			$btn.attr('aria-pressed', showing ? 'true' : 'false');
	 			$btn.attr('aria-label', showing ? 'Hide password' : 'Show password');
	 			$btn.attr('title', showing ? 'Hide password' : 'Show password');
	 		});

	 		$('#validation-form').on('submit', function(e){
	 		e.preventDefault();    
    if ($('#validation-form').valid()){ 
    	   $.ajax({  
                url :"ajax_files/ajax_login.php",  
                method:"POST",  
                data:new FormData(this),  
                contentType:false,  
                processData:false,  
                 beforeSend:function(){
     $('#submit').attr('disabled','disabled');
     $('#submit').text('Please wait…');
    },
                success:function(data){ 
                  //alert(data);
                  res = JSON.parse(data);
                  Status = res.Status;
                  Roll = res.Roll;
                     if(Status == 1){
                     	 success_toast();
                     setTimeout(function(){  
                   
                 window.location.href = 'dashboard.php'; 
                 
                    }, 2000);
                     
                     }
                     else{
                    error_toast();
                  
                     }
                      $('#submit').attr('disabled',false);
     				$('#submit').text('Sign in');
                }  
           })  



    }
else{
  //$('#Fname').focus();
    return false;
}
  });






	   });
</script>
</body>
</html>
