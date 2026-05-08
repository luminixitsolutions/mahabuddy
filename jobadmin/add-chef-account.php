<?php
session_start();
include_once 'config.php';
include_once 'auth.php';
include_once 'includes/chef_auditor_account_tables.php';

$user_id = (int) $_SESSION['Admin']['id'];
$MainPage = 'ChefAccount';
$Page = 'Add-Chef-Account';

$uploadBase = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'chef_auditor';

$defaults = [
	'full_name' => '', 'email' => '', 'phone' => '', 'password' => '',
	'hourly_rate' => '', 'advance_percent' => '', 'status' => '1', 'address' => '',
	'aadhar_no' => '', 'pan_no' => '', 'aadhar_document' => '', 'pan_document' => '',
	'bank_account_holder' => '', 'bank_name' => '', 'bank_account_no' => '', 'bank_ifsc' => '', 'bank_branch' => '',
];
$editId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$row = $defaults;

$masterDefaults = ['chef_hourly_rate' => 0, 'chef_advance_percent' => 0];
$mt = @$conn->query('SELECT chef_hourly_rate, chef_advance_percent FROM tbl_chef_auditor_master WHERE id = 1 LIMIT 1');
if ($mt && $mt->num_rows) {
	$masterDefaults = $mt->fetch_assoc();
}

$recordFound = true;
if ($editId > 0) {
	$q = $conn->prepare('SELECT * FROM tbl_chef_accounts WHERE id = ? LIMIT 1');
	$q->bind_param('i', $editId);
	$q->execute();
	$res = $q->get_result();
	if ($res && $res->num_rows) {
		$row = array_merge($defaults, $res->fetch_assoc());
		$row['password'] = '';
	} else {
		$recordFound = false;
	}
	$q->close();
}

$err = '';
$ok = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_chef_account'])) {
	$full_name = trim($_POST['full_name'] ?? '');
	$email = trim($_POST['email'] ?? '');
	$phone = trim($_POST['phone'] ?? '');
	$password = $_POST['password'] ?? '';
	$hourly_rate = isset($_POST['hourly_rate']) ? floatval($_POST['hourly_rate']) : 0;
	$advance_percent = isset($_POST['advance_percent']) ? floatval($_POST['advance_percent']) : 0;
	$status = isset($_POST['status']) ? (int) $_POST['status'] : 1;
	$address = trim($_POST['address'] ?? '');
	$aadhar_no = trim($_POST['aadhar_no'] ?? '');
	$pan_no = trim($_POST['pan_no'] ?? '');
	$bank_account_holder = trim($_POST['bank_account_holder'] ?? '');
	$bank_name = trim($_POST['bank_name'] ?? '');
	$bank_account_no = trim($_POST['bank_account_no'] ?? '');
	$bank_ifsc = trim($_POST['bank_ifsc'] ?? '');
	$bank_branch = trim($_POST['bank_branch'] ?? '');
	$pid = isset($_POST['id']) ? (int) $_POST['id'] : 0;

	$oldAadhar = trim($_POST['old_aadhar_document'] ?? '');
	$oldPan = trim($_POST['old_pan_document'] ?? '');

	if ($full_name === '' || $email === '' || $phone === '') {
		$err = 'Name, email and mobile are required.';
	} elseif ($hourly_rate < 0 || $advance_percent < 0 || $advance_percent > 100) {
		$err = 'Check hourly rate and advance % (0–100).';
	} else {
		$exId = $pid > 0 ? $pid : 0;
		$dup = $conn->prepare('SELECT id FROM tbl_chef_accounts WHERE email = ? AND id != ? LIMIT 1');
		$dup->bind_param('si', $email, $exId);
		$dup->execute();
		$dr = $dup->get_result();
		if ($dr && $dr->num_rows > 0) {
			$err = 'This email is already used by another chef account.';
		}
		$dup->close();

		if ($err === '') {
			$dup2 = $conn->prepare('SELECT id FROM tbl_chef_accounts WHERE phone = ? AND id != ? LIMIT 1');
			$dup2->bind_param('si', $phone, $exId);
			$dup2->execute();
			$dr2 = $dup2->get_result();
			if ($dr2 && $dr2->num_rows > 0) {
				$err = 'This mobile number is already used by another chef account.';
			}
			$dup2->close();
		}
	}

	$prefix = $pid > 0 ? 'chef_' . $pid : 'chef_new';
	$aadhar_doc = $oldAadhar !== '' ? $oldAadhar : ($row['aadhar_document'] ?? '');
	$pan_doc = $oldPan !== '' ? $oldPan : ($row['pan_document'] ?? '');

	if ($err === '') {
		$u1 = chef_auditor_save_upload('aadhar_document', $aadhar_doc, $prefix, $uploadBase);
		if ($u1 === false) {
			$err = 'Aadhar document: upload JPG, PNG or PDF only.';
		} else {
			$aadhar_doc = $u1;
		}
	}
	if ($err === '') {
		$u2 = chef_auditor_save_upload('pan_document', $pan_doc, $prefix . '_pan', $uploadBase);
		if ($u2 === false) {
			$err = 'PAN document: upload JPG, PNG or PDF only.';
		} else {
			$pan_doc = $u2;
		}
	}

	if ($err === '') {
		if ($pid <= 0 && $password === '') {
			$err = 'Password is required for new account.';
		} elseif ($pid > 0 && $password === '') {
			$st = $conn->prepare('UPDATE tbl_chef_accounts SET full_name=?, email=?, phone=?, hourly_rate=?, advance_percent=?, status=?, address=?, aadhar_no=?, pan_no=?, aadhar_document=?, pan_document=?, bank_account_holder=?, bank_name=?, bank_account_no=?, bank_ifsc=?, bank_branch=?, modified_at=NOW() WHERE id=?');
			$st->bind_param(
				'sssddisssssssssssi',
				$full_name,
				$email,
				$phone,
				$hourly_rate,
				$advance_percent,
				$status,
				$address,
				$aadhar_no,
				$pan_no,
				$aadhar_doc,
				$pan_doc,
				$bank_account_holder,
				$bank_name,
				$bank_account_no,
				$bank_ifsc,
				$bank_branch,
				$pid
			);
			if ($st->execute()) {
				header('Location: add-chef-account.php?id=' . $pid . '&saved=1');
				exit;
			}
			$err = 'Could not update.';
			$st->close();
		} else {
			if ($pid <= 0) {
				$st = $conn->prepare('INSERT INTO tbl_chef_accounts (full_name, email, phone, password, hourly_rate, advance_percent, status, address, aadhar_no, pan_no, aadhar_document, pan_document, bank_account_holder, bank_name, bank_account_no, bank_ifsc, bank_branch, created_by) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
				$st->bind_param(
					'ssssddisssssssssssi',
					$full_name,
					$email,
					$phone,
					$password,
					$hourly_rate,
					$advance_percent,
					$status,
					$address,
					$aadhar_no,
					$pan_no,
					$aadhar_doc,
					$pan_doc,
					$bank_account_holder,
					$bank_name,
					$bank_account_no,
					$bank_ifsc,
					$bank_branch,
					$user_id
				);
				if ($st->execute()) {
					header('Location: view-chef-account.php?saved=1');
					exit;
				}
				$err = 'Could not save.';
				$st->close();
			} else {
				$st = $conn->prepare('UPDATE tbl_chef_accounts SET full_name=?, email=?, phone=?, password=?, hourly_rate=?, advance_percent=?, status=?, address=?, aadhar_no=?, pan_no=?, aadhar_document=?, pan_document=?, bank_account_holder=?, bank_name=?, bank_account_no=?, bank_ifsc=?, bank_branch=?, modified_at=NOW() WHERE id=?');
				$st->bind_param(
					'ssssddisssssssssssi',
					$full_name,
					$email,
					$phone,
					$password,
					$hourly_rate,
					$advance_percent,
					$status,
					$address,
					$aadhar_no,
					$pan_no,
					$aadhar_doc,
					$pan_doc,
					$bank_account_holder,
					$bank_name,
					$bank_account_no,
					$bank_ifsc,
					$bank_branch,
					$pid
				);
				if ($st->execute()) {
					header('Location: add-chef-account.php?id=' . $pid . '&saved=1');
					exit;
				}
				$err = 'Could not update.';
				$st->close();
			}
		}
	}
}

if (isset($_GET['saved'])) {
	$ok = 'Saved successfully.';
}
if ($editId > 0 && !$recordFound && !isset($_POST['save_chef_account'])) {
	$err = 'Record not found.';
}

$docUrl = '../uploads/chef_auditor/';
?>
<!DOCTYPE html>
<html lang="en" class="default-style layout-fixed layout-navbar-fixed">
<head>
<title><?php echo htmlspecialchars($Proj_Title); ?> | <?php echo $editId ? 'Edit' : 'Add'; ?> Chef Account</title>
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
<h4 class="font-weight-bold py-3 mb-0"><?php echo $editId ? 'Edit' : 'Add'; ?> Chef Account</h4>
<div class="text-muted small mt-0 mb-4 d-block breadcrumb">
<ol class="breadcrumb">
<li class="breadcrumb-item"><a href="dashboard.php"><i class="feather icon-home"></i></a></li>
<li class="breadcrumb-item">Chef Account</li>
<li class="breadcrumb-item active"><?php echo $editId ? 'Edit' : 'Add'; ?></li>
</ol>
</div>

<?php if ($ok) { ?><div class="alert alert-success"><?php echo htmlspecialchars($ok); ?></div><?php } ?>
<?php if ($err) { ?><div class="alert alert-danger"><?php echo htmlspecialchars($err); ?></div><?php } ?>

<div class="card mb-4">
<div class="card-body">
<form method="post" action="" enctype="multipart/form-data">
<input type="hidden" name="save_chef_account" value="1" />
<input type="hidden" name="id" value="<?php echo (int) $editId; ?>" />
<input type="hidden" name="old_aadhar_document" value="<?php echo htmlspecialchars($row['aadhar_document'] ?? ''); ?>" />
<input type="hidden" name="old_pan_document" value="<?php echo htmlspecialchars($row['pan_document'] ?? ''); ?>" />

<div class="form-row">
<div class="form-group col-12"><h6 class="mb-3 text-muted">Account</h6></div>
<div class="form-group col-md-6">
<label class="form-label">Full name <span class="text-danger">*</span></label>
<input type="text" name="full_name" class="form-control" required value="<?php echo htmlspecialchars($row['full_name']); ?>" autocomplete="off">
</div>
<div class="form-group col-md-6">
<label class="form-label">Email <span class="text-danger">*</span></label>
<input type="email" name="email" class="form-control" required value="<?php echo htmlspecialchars($row['email']); ?>" autocomplete="off">
</div>
<div class="form-group col-md-6">
<label class="form-label">Mobile <span class="text-danger">*</span></label>
<input type="text" name="phone" class="form-control" required value="<?php echo htmlspecialchars($row['phone']); ?>" autocomplete="off">
</div>
<div class="form-group col-md-6">
<label class="form-label">Password <?php echo $editId ? '(leave blank to keep current)' : '<span class="text-danger">*</span>'; ?></label>
<input type="password" name="password" class="form-control" <?php echo $editId ? '' : 'required'; ?> autocomplete="new-password" placeholder="<?php echo $editId ? '••••••••' : ''; ?>">
</div>
<div class="form-group col-md-6">
<label class="form-label">Hourly rate <span class="text-danger">*</span></label>
<input type="number" name="hourly_rate" class="form-control" step="0.01" min="0" required
	value="<?php echo $row['hourly_rate'] !== '' && $row['hourly_rate'] !== null ? htmlspecialchars($row['hourly_rate']) : htmlspecialchars($masterDefaults['chef_hourly_rate']); ?>"
	placeholder="<?php echo htmlspecialchars($masterDefaults['chef_hourly_rate']); ?>">
</div>
<div class="form-group col-md-6">
<label class="form-label">Advance amount (%) <span class="text-danger">*</span></label>
<input type="number" name="advance_percent" class="form-control" step="0.01" min="0" max="100" required
	value="<?php echo $row['advance_percent'] !== '' && $row['advance_percent'] !== null ? htmlspecialchars($row['advance_percent']) : htmlspecialchars($masterDefaults['chef_advance_percent']); ?>">
</div>
<div class="form-group col-md-6">
<label class="form-label">Status <span class="text-danger">*</span></label>
<select name="status" class="form-control" required>
<option value="1" <?php echo ((string) $row['status'] === '1') ? 'selected' : ''; ?>>Active</option>
<option value="0" <?php echo ((string) $row['status'] === '0') ? 'selected' : ''; ?>>Inactive</option>
</select>
</div>

<div class="form-group col-12 mt-3"><h6 class="mb-3 text-muted">Address</h6></div>
<div class="form-group col-md-12">
<label class="form-label">Full address</label>
<textarea name="address" class="form-control" rows="3" placeholder="Street, city, state, pincode"><?php echo htmlspecialchars($row['address'] ?? ''); ?></textarea>
</div>

<div class="form-group col-12 mt-3"><h6 class="mb-3 text-muted">KYC</h6></div>
<div class="form-group col-md-6">
<label class="form-label">Aadhar card no.</label>
<input type="text" name="aadhar_no" class="form-control" maxlength="32" value="<?php echo htmlspecialchars($row['aadhar_no'] ?? ''); ?>" placeholder="12-digit Aadhar">
</div>
<div class="form-group col-md-6">
<label class="form-label">PAN card no.</label>
<input type="text" name="pan_no" class="form-control" maxlength="20" value="<?php echo htmlspecialchars($row['pan_no'] ?? ''); ?>" placeholder="e.g. ABCDE1234F">
</div>
<div class="form-group col-md-6">
<label class="form-label">Aadhar document</label>
<input type="file" name="aadhar_document" class="form-control-file" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf">
<small class="text-muted">JPG, PNG or PDF (max 2 MB recommended)</small>
<?php if (!empty($row['aadhar_document'])) { ?>
<p class="mb-0 mt-1"><a href="<?php echo htmlspecialchars($docUrl . $row['aadhar_document']); ?>" target="_blank">View current file</a></p>
<?php } ?>
</div>
<div class="form-group col-md-6">
<label class="form-label">PAN document</label>
<input type="file" name="pan_document" class="form-control-file" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf">
<small class="text-muted">JPG, PNG or PDF</small>
<?php if (!empty($row['pan_document'])) { ?>
<p class="mb-0 mt-1"><a href="<?php echo htmlspecialchars($docUrl . $row['pan_document']); ?>" target="_blank">View current file</a></p>
<?php } ?>
</div>

<div class="form-group col-12 mt-3"><h6 class="mb-3 text-muted">Bank details</h6></div>
<div class="form-group col-md-6">
<label class="form-label">Account holder name</label>
<input type="text" name="bank_account_holder" class="form-control" value="<?php echo htmlspecialchars($row['bank_account_holder'] ?? ''); ?>">
</div>
<div class="form-group col-md-6">
<label class="form-label">Bank name</label>
<input type="text" name="bank_name" class="form-control" value="<?php echo htmlspecialchars($row['bank_name'] ?? ''); ?>">
</div>
<div class="form-group col-md-6">
<label class="form-label">Account number</label>
<input type="text" name="bank_account_no" class="form-control" value="<?php echo htmlspecialchars($row['bank_account_no'] ?? ''); ?>" autocomplete="off">
</div>
<div class="form-group col-md-6">
<label class="form-label">IFSC code</label>
<input type="text" name="bank_ifsc" class="form-control" maxlength="20" value="<?php echo htmlspecialchars($row['bank_ifsc'] ?? ''); ?>" placeholder="e.g. SBIN0001234">
</div>
<div class="form-group col-md-12">
<label class="form-label">Branch</label>
<input type="text" name="bank_branch" class="form-control" value="<?php echo htmlspecialchars($row['bank_branch'] ?? ''); ?>">
</div>
</div>
<button type="submit" class="btn btn-primary">Save</button>
<a href="view-chef-account.php" class="btn btn-secondary">Back to list</a>
</form>
</div>
</div>

</div>
<?php include_once 'footer.php'; ?>
</div>
</div>
<div class="layout-overlay layout-sidenav-toggle"></div>
</div>
<?php include_once 'footer_script.php'; ?>
</body>
</html>
