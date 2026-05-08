<?php
session_start();
include_once 'config.php';
include_once 'auth.php';

$Page = 'Chef-Auditor-Requests';
$MainPage = 'ChefAuditorRequests';

$conn->query("CREATE TABLE IF NOT EXISTS `tbl_company_chef_auditor_requests` (
  `id` int NOT NULL AUTO_INCREMENT,
  `company_user_id` int NOT NULL,
  `request_type` enum('chef','auditor') NOT NULL,
  `chef_hours` decimal(8,2) DEFAULT NULL,
  `auditor_shops` int DEFAULT NULL,
  `hourly_rate_snapshot` decimal(12,2) DEFAULT NULL,
  `shop_rate_snapshot` decimal(12,2) DEFAULT NULL,
  `advance_percent_snapshot` decimal(5,2) NOT NULL DEFAULT 0.00,
  `total_estimated` decimal(12,2) NOT NULL DEFAULT 0.00,
  `advance_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `razorpay_order_id` varchar(64) DEFAULT NULL,
  `razorpay_payment_id` varchar(64) DEFAULT NULL,
  `payment_status` enum('pending','paid','failed') NOT NULL DEFAULT 'pending',
  `notes` varchar(500) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_company` (`company_user_id`),
  KEY `idx_order` (`razorpay_order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

function ca_req_company_label($row) {
	$name = trim((string) ($row['CompName'] ?? ''));
	if ($name !== '') {
		return $name;
	}
	$fn = trim((string) ($row['Fname'] ?? ''));
	$ln = trim((string) ($row['Lname'] ?? ''));
	$full = trim($fn . ' ' . $ln);
	if ($full !== '') {
		return $full;
	}
	return 'User #' . (int) ($row['company_user_id'] ?? 0);
}
?>
<!DOCTYPE html>
<html lang="en" class="default-style layout-fixed layout-navbar-fixed">
<head>
<title><?php echo htmlspecialchars($Proj_Title); ?> | Chef / Auditor requests (job company)</title>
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
<h4 class="font-weight-bold py-3 mb-0">Chef / Auditor requests</h4>
<div class="text-muted small mt-0 mb-4 d-block breadcrumb">
<ol class="breadcrumb">
<li class="breadcrumb-item"><a href="dashboard.php"><i class="feather icon-home"></i></a></li>
<li class="breadcrumb-item active">Chef / Auditor requests</li>
</ol>
</div>
<p class="text-muted small mb-4">These enquiries are created when a company uses Chef or Auditor booking in the job company app.</p>

<div class="card">
<div class="card-datatable table-responsive">
<table id="caRequestsTable" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
<thead>
<tr>
<th>#</th>
<th>Company / account</th>
<th>Phone</th>
<th>Email</th>
<th>Type</th>
<th>Hours / shops</th>
<th>Rate snapshot</th>
<th>Adv. %</th>
<th>Total est.</th>
<th>Advance</th>
<th>Payment</th>
<th>Razorpay order</th>
<th>Notes</th>
<th>Created</th>
</tr>
</thead>
<tbody>
<?php
$sql = "SELECT r.*, tu.CompName, tu.Phone AS company_phone, tu.EmailId AS company_email, tu.Fname, tu.Lname
	FROM tbl_company_chef_auditor_requests r
	LEFT JOIN tbl_users tu ON tu.id = r.company_user_id
	ORDER BY r.id DESC";
$res = $conn->query($sql);
$sr = 1;
if ($res) {
	while ($row = $res->fetch_assoc()) {
		$type = $row['request_type'] === 'auditor' ? 'Auditor' : 'Chef';
		if ($row['request_type'] === 'chef') {
			$qtyLabel = $row['chef_hours'] !== null ? number_format((float) $row['chef_hours'], 2) . ' hrs' : '—';
			$rateLabel = $row['hourly_rate_snapshot'] !== null ? '₹' . number_format((float) $row['hourly_rate_snapshot'], 2) . '/hr' : '—';
		} else {
			$qtyLabel = $row['auditor_shops'] !== null ? (int) $row['auditor_shops'] . ' shops' : '—';
			$rateLabel = $row['shop_rate_snapshot'] !== null ? '₹' . number_format((float) $row['shop_rate_snapshot'], 2) . '/shop' : '—';
		}
		$pay = $row['payment_status'];
		$payClass = $pay === 'paid' ? 'success' : ($pay === 'failed' ? 'danger' : 'warning');
		?>
<tr>
<td><?php echo $sr++; ?></td>
<td><?php echo htmlspecialchars(ca_req_company_label($row)); ?></td>
<td><?php echo htmlspecialchars((string) ($row['company_phone'] ?? '')); ?></td>
<td><?php echo htmlspecialchars((string) ($row['company_email'] ?? '')); ?></td>
<td><?php echo htmlspecialchars($type); ?></td>
<td><?php echo htmlspecialchars($qtyLabel); ?></td>
<td><?php echo htmlspecialchars($rateLabel); ?></td>
<td><?php echo number_format((float) $row['advance_percent_snapshot'], 2); ?>%</td>
<td>₹<?php echo number_format((float) $row['total_estimated'], 2); ?></td>
<td>₹<?php echo number_format((float) $row['advance_amount'], 2); ?></td>
<td><span class="badge badge-<?php echo $payClass; ?>"><?php echo htmlspecialchars($pay); ?></span></td>
<td class="small"><?php echo $row['razorpay_order_id'] ? htmlspecialchars($row['razorpay_order_id']) : '—'; ?></td>
<td class="small"><?php
$notes = trim((string) ($row['notes'] ?? ''));
echo $notes !== '' ? htmlspecialchars($notes) : '—';
?></td>
<td><?php echo !empty($row['created_at']) ? date('d/m/Y H:i', strtotime($row['created_at'])) : ''; ?></td>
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
$(document).ready(function() {
	$('#caRequestsTable').DataTable({
		order: [[0, 'asc']],
		pageLength: 25,
		responsive: true
	});
});
</script>
</body>
</html>
