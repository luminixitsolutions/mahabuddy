<?php
session_start();
include_once 'config.php';
include_once 'auth.php';
include_once 'includes/chef_auditor_account_tables.php';

$MainPage = 'AuditorAccount';
$Page = 'View-Auditor-Account';

if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
	$id = (int) $_GET['id'];
	$conn->query("DELETE FROM tbl_auditor_accounts WHERE id = '$id' LIMIT 1");
	header('Location: view-auditor-account.php?deleted=1');
	exit;
}
?>
<!DOCTYPE html>
<html lang="en" class="default-style layout-fixed layout-navbar-fixed">
<head>
<title><?php echo htmlspecialchars($Proj_Title); ?> | Auditor Accounts</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
<?php include_once 'header_script.php'; ?>
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.bootstrap.min.css">
</head>
<body>
<div class="layout-wrapper layout-2">
<div class="layout-inner">
<?php include_once 'sidebar.php'; ?>
<div class="layout-container">
<?php include_once 'top_header.php'; ?>
<div class="layout-content">
<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">Auditor Accounts
<span style="float: right;">
<a href="add-auditor-account.php" class="btn btn-secondary btn-round"><i class="ion ion-md-add mr-2"></i> Add Auditor</a></span>
</h4>

<?php if (isset($_GET['saved'])) { ?><div class="alert alert-success">Saved successfully.</div><?php } ?>
<?php if (isset($_GET['deleted'])) { ?><div class="alert alert-info">Deleted.</div><?php } ?>

<div class="card">
<div class="card-datatable table-responsive">
<table id="example" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
<thead>
<tr>
<th>#</th>
<th>Name</th>
<th>Email</th>
<th>Mobile</th>
<th>Shop rate</th>
<th>Advance %</th>
<th>Aadhar</th>
<th>PAN</th>
<th>IFSC</th>
<th>Docs</th>
<th>Status</th>
<th>Created</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php
$sr = 1;
$sql = 'SELECT * FROM tbl_auditor_accounts ORDER BY id DESC';
$res = $conn->query($sql);
if ($res) {
	while ($row = $res->fetch_assoc()) {
		?>
<tr>
<td><?php echo $sr++; ?></td>
<td><?php echo htmlspecialchars($row['full_name']); ?></td>
<td><?php echo htmlspecialchars($row['email']); ?></td>
<td><?php echo htmlspecialchars($row['phone']); ?></td>
<td><?php echo number_format((float) $row['shop_rate'], 2); ?></td>
<td><?php echo number_format((float) $row['advance_percent'], 2); ?>%</td>
<td><?php echo htmlspecialchars($row['aadhar_no'] ?? ''); ?></td>
<td><?php echo htmlspecialchars($row['pan_no'] ?? ''); ?></td>
<td><?php echo htmlspecialchars($row['bank_ifsc'] ?? ''); ?></td>
<td><?php
$du = '../uploads/chef_auditor/';
if (!empty($row['aadhar_document'])) {
	echo '<a href="' . htmlspecialchars($du . $row['aadhar_document']) . '" target="_blank">Aadhar</a> ';
}
if (!empty($row['pan_document'])) {
	echo '<a href="' . htmlspecialchars($du . $row['pan_document']) . '" target="_blank">PAN</a>';
}
if (empty($row['aadhar_document']) && empty($row['pan_document'])) {
	echo '—';
}
?></td>
<td><?php echo ((int) $row['status'] === 1) ? '<span style="color:green;">Active</span>' : '<span style="color:red;">Inactive</span>'; ?></td>
<td><?php echo !empty($row['created_at']) ? date('d/m/Y', strtotime($row['created_at'])) : ''; ?></td>
<td>
<a href="add-auditor-account.php?id=<?php echo (int) $row['id']; ?>" title="Edit"><i class="lnr lnr-pencil mr-2"></i></a>
<a onclick="return confirm('Delete this auditor account?');" href="view-auditor-account.php?id=<?php echo (int) $row['id']; ?>&action=delete" title="Delete"><i class="lnr lnr-trash text-danger"></i></a>
</td>
</tr>
		<?php
	}
}
?>
</tbody>
</table>
</div>
</div>

</div>
<?php include_once 'footer.php'; ?>
</div>
</div>
<div class="layout-overlay layout-sidenav-toggle"></div>
</div>
<?php include_once 'footer_script.php'; ?>
<script src="https://cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.3/js/responsive.bootstrap.min.js"></script>
<script>
$(document).ready(function() { $('#example').DataTable({}); });
</script>
</body>
</html>
