<?php
session_start();
include_once 'config.php';
include_once 'auth.php';

$Page = 'Chef-Auditor-Master';
$MainPage = 'Masters';

/* Ensure table exists (single configuration row id=1) */
$conn->query("CREATE TABLE IF NOT EXISTS `tbl_chef_auditor_master` (
  `id` int NOT NULL DEFAULT 1,
  `chef_hourly_rate` decimal(12,2) NOT NULL DEFAULT 0.00,
  `chef_advance_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `chef_status` tinyint(1) NOT NULL DEFAULT 1,
  `auditor_shop_rate` decimal(12,2) NOT NULL DEFAULT 0.00,
  `auditor_advance_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `auditor_status` tinyint(1) NOT NULL DEFAULT 1,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

$chk = $conn->query("SELECT id FROM tbl_chef_auditor_master WHERE id = 1 LIMIT 1");
if ($chk && $chk->num_rows === 0) {
	$conn->query("INSERT INTO tbl_chef_auditor_master (id) VALUES (1)");
}

$saveMsg = '';
$saveErr = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_chef_auditor_master'])) {
	$chef_hourly       = isset($_POST['chef_hourly_rate']) ? floatval($_POST['chef_hourly_rate']) : 0;
	$chef_adv          = isset($_POST['chef_advance_percent']) ? floatval($_POST['chef_advance_percent']) : 0;
	$chef_status       = isset($_POST['chef_status']) ? (int) $_POST['chef_status'] : 1;
	$auditor_shop      = isset($_POST['auditor_shop_rate']) ? floatval($_POST['auditor_shop_rate']) : 0;
	$auditor_adv       = isset($_POST['auditor_advance_percent']) ? floatval($_POST['auditor_advance_percent']) : 0;
	$auditor_status    = isset($_POST['auditor_status']) ? (int) $_POST['auditor_status'] : 1;

	if ($chef_adv < 0 || $chef_adv > 100 || $auditor_adv < 0 || $auditor_adv > 100) {
		$saveErr = 'Advance percentage must be between 0 and 100.';
	} elseif ($chef_hourly < 0 || $auditor_shop < 0) {
		$saveErr = 'Rates cannot be negative.';
	} else {
		$chef_status    = $chef_status ? 1 : 0;
		$auditor_status = $auditor_status ? 1 : 0;
		$st = $conn->prepare('UPDATE tbl_chef_auditor_master SET chef_hourly_rate = ?, chef_advance_percent = ?, chef_status = ?, auditor_shop_rate = ?, auditor_advance_percent = ?, auditor_status = ? WHERE id = 1');
		if ($st) {
			$st->bind_param('ddiddi', $chef_hourly, $chef_adv, $chef_status, $auditor_shop, $auditor_adv, $auditor_status);
			if ($st->execute()) {
				$saveMsg = 'Chef / Auditor master settings saved.';
			} else {
				$saveErr = 'Could not save settings.';
			}
			$st->close();
		} else {
			$saveErr = 'Could not prepare statement.';
		}
	}
}

$row = ['chef_hourly_rate' => 0, 'chef_advance_percent' => 0, 'chef_status' => 1, 'auditor_shop_rate' => 0, 'auditor_advance_percent' => 0, 'auditor_status' => 1];
$q = $conn->query('SELECT * FROM tbl_chef_auditor_master WHERE id = 1 LIMIT 1');
if ($q && $q->num_rows) {
	$row = $q->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en" class="default-style layout-fixed layout-navbar-fixed">
<head>
<title><?php echo htmlspecialchars($Proj_Title); ?> | Chef / Auditor Master</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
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
<h4 class="font-weight-bold py-3 mb-0">Chef / Auditor Master</h4>
<div class="text-muted small mt-0 mb-4 d-block breadcrumb">
<ol class="breadcrumb">
<li class="breadcrumb-item"><a href="dashboard.php"><i class="feather icon-home"></i></a></li>
<li class="breadcrumb-item">Masters</li>
<li class="breadcrumb-item active">Chef / Auditor Master</li>
</ol>
</div>

<?php if ($saveMsg !== '') { ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
<?php echo htmlspecialchars($saveMsg); ?>
<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
</div>
<?php } ?>
<?php if ($saveErr !== '') { ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
<?php echo htmlspecialchars($saveErr); ?>
<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
</div>
<?php } ?>

<form method="post" action="">
<input type="hidden" name="save_chef_auditor_master" value="1" />

<div class="form-row">
<div class="col-lg-6 mb-4">
<div class="card h-100">
<div class="card-header"><strong>Chef</strong></div>
<div class="card-body">
<div class="form-group">
<label class="form-label">Hourly rate <span class="text-danger">*</span></label>
<input type="number" name="chef_hourly_rate" class="form-control" step="0.01" min="0" required
	value="<?php echo htmlspecialchars($row['chef_hourly_rate']); ?>" placeholder="0.00">
<small class="text-muted">Amount per hour</small>
</div>
<div class="form-group">
<label class="form-label">Advance amount (%) <span class="text-danger">*</span></label>
<input type="number" name="chef_advance_percent" class="form-control" step="0.01" min="0" max="100" required
	value="<?php echo htmlspecialchars($row['chef_advance_percent']); ?>" placeholder="0">
</div>
<div class="form-group mb-0">
<label class="form-label">Status <span class="text-danger">*</span></label>
<select name="chef_status" class="form-control" required>
<option value="1" <?php echo ((int) $row['chef_status'] === 1) ? 'selected' : ''; ?>>Active</option>
<option value="0" <?php echo ((int) $row['chef_status'] === 0) ? 'selected' : ''; ?>>Inactive</option>
</select>
</div>
</div>
</div>
</div>

<div class="col-lg-6 mb-4">
<div class="card h-100">
<div class="card-header"><strong>Auditor</strong></div>
<div class="card-body">
<div class="form-group">
<label class="form-label">Shop-wise rate <span class="text-danger">*</span></label>
<input type="number" name="auditor_shop_rate" class="form-control" step="0.01" min="0" required
	value="<?php echo htmlspecialchars($row['auditor_shop_rate']); ?>" placeholder="0.00">
<small class="text-muted">Rate per shop</small>
</div>
<div class="form-group">
<label class="form-label">Advance amount (%) <span class="text-danger">*</span></label>
<input type="number" name="auditor_advance_percent" class="form-control" step="0.01" min="0" max="100" required
	value="<?php echo htmlspecialchars($row['auditor_advance_percent']); ?>" placeholder="0">
</div>
<div class="form-group mb-0">
<label class="form-label">Status <span class="text-danger">*</span></label>
<select name="auditor_status" class="form-control" required>
<option value="1" <?php echo ((int) $row['auditor_status'] === 1) ? 'selected' : ''; ?>>Active</option>
<option value="0" <?php echo ((int) $row['auditor_status'] === 0) ? 'selected' : ''; ?>>Inactive</option>
</select>
</div>
</div>
</div>
</div>
</div>

<button type="submit" class="btn btn-primary"><i class="ion ion-md-save mr-1"></i> Save master</button>
</form>

</div>

<?php include_once 'footer.php'; ?>

</div>
</div>

<div class="layout-overlay layout-sidenav-toggle"></div>
</div>

<?php include_once 'footer_script.php'; ?>
</body>
</html>
