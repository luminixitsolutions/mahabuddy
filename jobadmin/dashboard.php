<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$_SESSION['pagevalue'] = $_REQUEST['pagevalue'];
if($_GET['uid']){
  $_SESSION['Admin']['id'] = $_GET['uid'];
$user_id = $_SESSION['Admin']['id'];
}
else{
$user_id = $_SESSION['Admin']['id'];
}
$MainPage="Dashboard";
$Page = "Dashboard";

$cnt_company    = getRow("SELECT * FROM tbl_users WHERE Roll=3");
$cnt_candidate  = getRow("SELECT * FROM tbl_users WHERE Roll=2");
$cnt_recruiters = getRow("SELECT * FROM tbl_users WHERE Roll=4");
$cnt_jobs       = getRow("SELECT * FROM tbl_post_jobs");

$cnt_enquiry    = getRow("SELECT * FROM tbl_enquiry");
$cnt_applied    = getRow("SELECT * FROM tbl_applied_jobs");
$cnt_chef_auditor_req = 0;
$q_car = @$conn->query("SELECT COUNT(*) AS c FROM tbl_company_chef_auditor_requests");
if ($q_car && ($r_car = $q_car->fetch_assoc())) {
	$cnt_chef_auditor_req = (int) $r_car['c'];
}
$cnt_jobs_appr  = getRow("SELECT * FROM tbl_post_jobs WHERE DeletStatus=0 AND Status='1'");
$cnt_jobs_pend  = getRow("SELECT * FROM tbl_post_jobs WHERE DeletStatus=0 AND Status!='1'");

$recent_enquiries = array();
$q_enq = $conn->query("SELECT id, Name, EmailId, Phone, Message, CreatedDate FROM tbl_enquiry ORDER BY CreatedDate DESC LIMIT 5");
if ($q_enq) {
  while ($r = $q_enq->fetch_assoc()) {
    $recent_enquiries[] = $r;
  }
}

$recent_jobs = array();
$q_jobs = $conn->query("SELECT tp.id, tp.Title, tp.url, tp.Status, tp.Sponsered, tp.CreatedDate, tp.CompId, tu.CompName, tu.url AS compurl FROM tbl_post_jobs tp LEFT JOIN tbl_users tu ON tu.id=tp.CompId WHERE tp.DeletStatus=0 ORDER BY tp.CreatedDate DESC LIMIT 5");
if ($q_jobs) {
  while ($r = $q_jobs->fetch_assoc()) {
    $r['applied_cnt'] = getRow("SELECT * FROM tbl_applied_jobs WHERE JobId='".intval($r['id'])."'");
    $recent_jobs[] = $r;
  }
}

$recent_companies = array();
$q_co = $conn->query("SELECT id, CompName, url, Phone, EmailId, Status, CreatedDate, Photo FROM tbl_users WHERE Roll=3 ORDER BY CreatedDate DESC LIMIT 4");
if ($q_co) {
  while ($r = $q_co->fetch_assoc()) {
    $recent_companies[] = $r;
  }
}

$recent_candidates = array();
$q_ca = $conn->query("SELECT tu.id, tu.Fname, tu.Lname, tu.url, tu.Phone, tu.EmailId, tu.Status, tu.CreatedDate, tu.Photo, td.Name AS Category FROM tbl_users tu LEFT JOIN tbl_category td ON td.id=tu.CatId WHERE tu.Roll=2 ORDER BY tu.CreatedDate DESC LIMIT 4");
if ($q_ca) {
  while ($r = $q_ca->fetch_assoc()) {
    $recent_candidates[] = $r;
  }
}

function dash_h($s) {
  return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

function dash_date($d) {
  if ($d === null || $d === '') {
    return '—';
  }
  $t = strtotime(str_replace('-', '/', $d));
  return $t ? date('d/m/Y', $t) : '—';
}
?>
<!DOCTYPE html>
<html lang="en" class="default-style layout-fixed layout-navbar-fixed">
<head>
<title><?php echo $Proj_Title; ?> - Dashboard</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
<meta name="description" content="" />
<meta name="keywords" content="">
<meta name="author" content="" />
<?php include_once 'header_script.php'; ?>
</head>
<body>
<div class="layout-wrapper layout-2">
<div class="layout-inner">

<?php include_once 'sidebar.php'; ?>


<div class="layout-container">

<?php include_once 'top_header.php'; ?>


<div class="layout-content">
<div class="container-fluid flex-grow-1 container-p-y">
<div class="text-muted small mt-0 mb-4 d-block breadcrumb">
</div>

<div class="dashboard-hero mb-4">
<h1 class="mb-1">Dashboard</h1>
<p class="mb-0">Overview of your platform — key numbers, trends, and latest activity at a glance.</p>
</div>

<div class="row dashboard-metrics-row">
<div class="col-sm-6 col-xl-3">
<a href="view-company.php"><div class="card mb-4 dashboard-stat-card stat-company">
<div class="card-body">
<div class="d-flex align-items-center justify-content-between">
<div>
<div class="small text-uppercase stat-card-label">Total company</div>
<div class="text-large font-weight-bold"><?php echo (int) $cnt_company; ?></div>
</div>
<div class="stat-icon-wrap"><span class="ion ion-md-contacts"></span></div>
</div>
</div>
</div></a>
</div>

<div class="col-sm-6 col-xl-3">
<a href="view-employees.php"><div class="card mb-4 dashboard-stat-card stat-candidate">
<div class="card-body">
<div class="d-flex align-items-center justify-content-between">
<div>
<div class="small text-uppercase stat-card-label">Total candidate</div>
<div class="text-large font-weight-bold"><?php echo (int) $cnt_candidate; ?></div>
</div>
<div class="stat-icon-wrap"><span class="ion ion-md-contacts"></span></div>
</div>
</div>
</div></a>
</div>

<div class="col-sm-6 col-xl-3">
<a href="view-recruiters.php"><div class="card mb-4 dashboard-stat-card stat-recruiter">
<div class="card-body">
<div class="d-flex align-items-center justify-content-between">
<div>
<div class="small text-uppercase stat-card-label">Total recruiters</div>
<div class="text-large font-weight-bold"><?php echo (int) $cnt_recruiters; ?></div>
</div>
<div class="stat-icon-wrap"><span class="ion ion-md-person"></span></div>
</div>
</div>
</div></a>
</div>

<div class="col-sm-6 col-xl-3">
<a href="view-job-posts.php"><div class="card mb-4 dashboard-stat-card stat-jobs">
<div class="card-body">
<div class="d-flex align-items-center justify-content-between">
<div>
<div class="small text-uppercase stat-card-label">Total post jobs</div>
<div class="text-large font-weight-bold"><?php echo (int) $cnt_jobs; ?></div>
</div>
<div class="stat-icon-wrap"><span class="ion ion-md-bookmarks"></span></div>
</div>
</div>
</div></a>
</div>
</div>

<div class="row">
<div class="col-sm-6 col-xl-3">
<a href="chef-auditor-requests.php"><div class="card mb-4 dashboard-stat-card dashboard-stat-card--compact stat-chef-auditor">
<div class="card-body">
<div class="d-flex align-items-center justify-content-between">
<div>
<div class="small text-uppercase stat-card-label">Chef / Auditor requests</div>
<div class="text-large font-weight-bold"><?php echo (int) $cnt_chef_auditor_req; ?></div>
</div>
<div class="stat-icon-wrap"><i class="feather icon-clipboard"></i></div>
</div>
</div>
</div></a>
</div>

<div class="col-sm-6 col-xl-3">
<div class="card mb-4 dashboard-stat-card dashboard-stat-card--compact stat-enquiry">
<div class="card-body">
<div class="d-flex align-items-center justify-content-between">
<div>
<div class="small text-uppercase stat-card-label">Contact enquiries</div>
<div class="text-large font-weight-bold"><?php echo (int) $cnt_enquiry; ?></div>
</div>
<div class="stat-icon-wrap"><i class="feather icon-inbox"></i></div>
</div>
</div>
</div>
</div>

<div class="col-sm-6 col-xl-3">
<div class="card mb-4 dashboard-stat-card dashboard-stat-card--compact stat-applied">
<div class="card-body">
<div class="d-flex align-items-center justify-content-between">
<div>
<div class="small text-uppercase stat-card-label">Job applications</div>
<div class="text-large font-weight-bold"><?php echo (int) $cnt_applied; ?></div>
</div>
<div class="stat-icon-wrap"><i class="feather icon-trending-up"></i></div>
</div>
</div>
</div>
</div>

<div class="col-sm-6 col-xl-3">
<a href="view-job-posts.php"><div class="card mb-4 dashboard-stat-card dashboard-stat-card--compact stat-job-approved">
<div class="card-body">
<div class="d-flex align-items-center justify-content-between">
<div>
<div class="small text-uppercase stat-card-label">Jobs approved</div>
<div class="text-large font-weight-bold"><?php echo (int) $cnt_jobs_appr; ?></div>
</div>
<div class="stat-icon-wrap"><span class="ion ion-md-checkmark-circle"></span></div>
</div>
</div>
</div></a>
</div>

<div class="col-sm-6 col-xl-3">
<a href="view-job-posts.php"><div class="card mb-4 dashboard-stat-card dashboard-stat-card--compact stat-job-pending">
<div class="card-body">
<div class="d-flex align-items-center justify-content-between">
<div>
<div class="small text-uppercase stat-card-label">Jobs pending</div>
<div class="text-large font-weight-bold"><?php echo (int) $cnt_jobs_pend; ?></div>
</div>
<div class="stat-icon-wrap"><i class="feather icon-clock"></i></div>
</div>
</div>
</div></a>
</div>
</div>

<div class="row mb-4">
<div class="col-lg-4 mb-4 mb-lg-0">
<div class="card dashboard-chart-card h-100">
<div class="card-header">Platform mix</div>
<div class="card-body">
<div class="dashboard-chart-wrap">
<canvas id="chartPlatform"></canvas>
</div>
</div>
</div>
</div>
<div class="col-lg-4 mb-4 mb-lg-0">
<div class="card dashboard-chart-card h-100">
<div class="card-header">Job posts (approved vs pending)</div>
<div class="card-body">
<div class="dashboard-chart-wrap">
<canvas id="chartJobStatus"></canvas>
</div>
</div>
</div>
</div>
<div class="col-lg-4">
<div class="card dashboard-chart-card h-100">
<div class="card-header">Activity snapshot</div>
<div class="card-body">
<div class="dashboard-chart-wrap">
<canvas id="chartActivity"></canvas>
</div>
</div>
</div>
</div>
</div>

<div class="dashboard-section-head">
<h2>Recent contact enquiries</h2>
</div>
<div class="row mb-4">
<?php if (count($recent_enquiries) === 0) { ?>
<div class="col-12">
<div class="card dashboard-data-card"><div class="card-body text-muted text-center py-4">No enquiries yet.</div></div>
</div>
<?php } else { ?>
<?php foreach ($recent_enquiries as $en) {
  $snippet = strip_tags((string) $en['Message']);
  if (strlen($snippet) > 100) {
    $snippet = substr($snippet, 0, 100) . '…';
  }
?>
<div class="col-md-6 col-xl-4 mb-3">
<div class="card dashboard-item-card">
<div class="card-body">
<div class="item-title"><?php echo dash_h($en['Name']); ?></div>
<div class="item-meta"><?php echo dash_h($en['EmailId']); ?> · <?php echo dash_h($en['Phone']); ?></div>
<div class="item-meta mt-1"><?php echo dash_date($en['CreatedDate']); ?></div>
<?php if ($snippet !== '') { ?><div class="item-snippet"><?php echo dash_h($snippet); ?></div><?php } ?>
</div>
</div>
</div>
<?php } ?>
<?php } ?>
</div>

<div class="dashboard-section-head">
<h2>Latest job posts</h2>
<a href="view-job-posts.php" class="small font-weight-semibold">View all</a>
</div>
<div class="row mb-4">
<?php if (count($recent_jobs) === 0) { ?>
<div class="col-12">
<div class="card dashboard-data-card"><div class="card-body text-muted text-center py-4">No job posts yet.</div></div>
</div>
<?php } else { ?>
<?php foreach ($recent_jobs as $job) { ?>
<div class="col-md-6 col-xl-4 mb-3">
<div class="card dashboard-item-card">
<div class="card-body">
<div class="item-title">
<a href="../job-details/id/<?php echo (int) $job['id']; ?>/url/<?php echo dash_h($job['url']); ?>" target="_blank" rel="noopener"><?php echo dash_h($job['Title']); ?></a>
</div>
<div class="item-meta">
<a href="../company-details/id/<?php echo (int) $job['CompId']; ?>/url/<?php echo dash_h($job['compurl']); ?>" target="_blank" rel="noopener"><?php echo dash_h($job['CompName']); ?></a>
 · <?php echo dash_date($job['CreatedDate']); ?>
</div>
<div class="d-flex flex-wrap align-items-center mt-2" style="gap:6px;">
<span class="badge badge-pill <?php echo ($job['Status'] == '1') ? 'badge-success' : 'badge-warning'; ?>"><?php echo ($job['Status'] == '1') ? 'Approved' : 'Pending'; ?></span>
<span class="badge badge-pill <?php echo ($job['Sponsered'] == '1') ? 'badge-primary' : 'badge-secondary'; ?>"><?php echo ($job['Sponsered'] == '1') ? 'Sponsored' : 'Free'; ?></span>
<a class="badge badge-pill badge-light border text-dark" href="view-candidates.php?jobid=<?php echo (int) $job['id']; ?>">Applied: <?php echo (int) $job['applied_cnt']; ?></a>
</div>
</div>
</div>
</div>
<?php } ?>
<?php } ?>
</div>

<div class="row mb-2">
<div class="col-lg-6 mb-4 mb-lg-0">
<div class="dashboard-section-head">
<h2>Recent companies</h2>
<a href="view-company.php" class="small font-weight-semibold">View all</a>
</div>
<?php if (count($recent_companies) === 0) { ?>
<div class="card dashboard-data-card"><div class="card-body text-muted text-center py-3">No companies yet.</div></div>
<?php } else { ?>
<?php foreach ($recent_companies as $co) { ?>
<div class="card dashboard-item-card mb-3">
<div class="card-body d-flex align-items-center">
<?php
$photo = $co['Photo'];
$img = 'user_icon.jpg';
if ($photo !== '' && file_exists('../uploads/'.$photo)) {
  $img = '../uploads/'.$photo;
} elseif ($photo !== '') {
  $img = 'user_icon.jpg';
}
?>
<img src="<?php echo dash_h($img); ?>" alt="" class="rounded-circle mr-3" width="44" height="44" style="object-fit:cover;">
<div class="flex-grow-1 min-w-0">
<div class="item-title mb-0 text-truncate">
<a href="../company-details/id/<?php echo (int) $co['id']; ?>/url/<?php echo dash_h($co['url']); ?>" target="_blank" rel="noopener"><?php echo dash_h($co['CompName']); ?></a>
</div>
<div class="item-meta"><?php echo dash_date($co['CreatedDate']); ?> ·
<span class="<?php echo ($co['Status'] == '1') ? 'text-success' : 'text-warning'; ?>"><?php echo ($co['Status'] == '1') ? 'Approved' : 'Pending'; ?></span>
</div>
</div>
</div>
</div>
<?php } ?>
<?php } ?>
</div>
<div class="col-lg-6">
<div class="dashboard-section-head">
<h2>Recent candidates</h2>
<a href="view-candidate.php" class="small font-weight-semibold">View all</a>
</div>
<?php if (count($recent_candidates) === 0) { ?>
<div class="card dashboard-data-card"><div class="card-body text-muted text-center py-3">No candidates yet.</div></div>
<?php } else { ?>
<?php foreach ($recent_candidates as $ca) {
  $img = 'user_icon.jpg';
  if (!empty($ca['Photo']) && file_exists('../uploads/'.$ca['Photo'])) {
    $img = '../uploads/'.$ca['Photo'];
  }
  $name = trim($ca['Fname'].' '.$ca['Lname']);
?>
<div class="card dashboard-item-card mb-3">
<div class="card-body d-flex align-items-center">
<img src="<?php echo $img; ?>" alt="" class="rounded-circle mr-3" width="44" height="44" style="object-fit:cover;">
<div class="flex-grow-1 min-w-0">
<div class="item-title mb-0 text-truncate">
<a href="../employer-profile/id/<?php echo (int) $ca['id']; ?>/url/<?php echo dash_h($ca['url']); ?>" target="_blank" rel="noopener"><?php echo dash_h($name); ?></a>
</div>
<div class="item-meta text-truncate"><?php echo dash_h($ca['Category']); ?> · <?php echo dash_date($ca['CreatedDate']); ?> ·
<span class="<?php echo ($ca['Status'] == '1') ? 'text-success' : 'text-warning'; ?>"><?php echo ($ca['Status'] == '1') ? 'Approved' : 'Pending'; ?></span>
</div>
</div>
</div>
</div>
<?php } ?>
<?php } ?>
</div>
</div>

</div>

<?php //include_once 'footer.php'; ?>
</div>

</div>

</div>

<div class="layout-overlay layout-sidenav-toggle"></div>
</div>


<?php include_once 'footer_script.php'; ?>
<script src="assets/libs/chartjs/chartjs.js"></script>
<script type="text/javascript">
(function() {
  if (typeof Chart === 'undefined') return;
  var c1 = [<?php echo (int) $cnt_company; ?>, <?php echo (int) $cnt_candidate; ?>, <?php echo (int) $cnt_recruiters; ?>, <?php echo (int) $cnt_jobs; ?>];
  var el1 = document.getElementById('chartPlatform');
  if (el1) {
    new Chart(el1.getContext('2d'), {
      type: 'doughnut',
      data: {
        labels: ['Companies', 'Candidates', 'Recruiters', 'Job posts'],
        datasets: [{ data: c1, backgroundColor: ['#1565c0', '#2e7d32', '#ef6c00', '#00838f'], borderWidth: 2, borderColor: '#fff' }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        legend: { position: 'bottom' },
        title: { display: false }
      }
    });
  }
  var appr = <?php echo (int) $cnt_jobs_appr; ?>;
  var pend = <?php echo (int) $cnt_jobs_pend; ?>;
  var el2 = document.getElementById('chartJobStatus');
  if (el2) {
    new Chart(el2.getContext('2d'), {
      type: 'doughnut',
      data: {
        labels: ['Approved', 'Pending'],
        datasets: [{ data: [appr, pend], backgroundColor: ['#2e7d32', '#ff9800'], borderWidth: 2, borderColor: '#fff' }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        legend: { position: 'bottom' },
        title: { display: false }
      }
    });
  }
  var el3 = document.getElementById('chartActivity');
  if (el3) {
    new Chart(el3.getContext('2d'), {
      type: 'horizontalBar',
      data: {
        labels: ['Enquiries', 'Applications', 'Approved jobs', 'Pending jobs'],
        datasets: [{
          label: 'Count',
          data: [
            <?php echo (int) $cnt_enquiry; ?>,
            <?php echo (int) $cnt_applied; ?>,
            <?php echo (int) $cnt_jobs_appr; ?>,
            <?php echo (int) $cnt_jobs_pend; ?>
          ],
          backgroundColor: ['#6a1b9a', '#3949ab', '#1b5e20', '#e65100'],
          borderWidth: 0
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        legend: { display: false },
        scales: {
          xAxes: [{ ticks: { beginAtZero: true, precision: 0 } }],
          yAxes: [{ gridLines: { display: false } }]
        }
      }
    });
  }
})();
</script>
</body>
</html>
