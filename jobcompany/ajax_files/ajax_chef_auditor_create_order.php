<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once '../config.php';
require_once '../inc_chef_auditor.php';

if (empty($_SESSION['User']['id'])) {
	echo json_encode(['ok' => false, 'error' => 'Please log in.']);
	exit;
}

chef_auditor_ensure_master_table($conn);
chef_auditor_ensure_requests_table($conn);
$companyUserId = chef_auditor_resolve_company_user_id($conn);
if ($companyUserId < 1) {
	echo json_encode(['ok' => false, 'error' => 'Invalid account.']);
	exit;
}

$type = isset($_POST['request_type']) ? $_POST['request_type'] : '';
$notes = isset($_POST['notes']) ? trim((string) $_POST['notes']) : '';
if (strlen($notes) > 500) {
	$notes = substr($notes, 0, 500);
}

$m = $conn->query('SELECT * FROM tbl_chef_auditor_master WHERE id = 1 LIMIT 1');
if (!$m || !$m->num_rows) {
	echo json_encode(['ok' => false, 'error' => 'Chef/Auditor master is not configured. Contact admin.']);
	exit;
}
$master = $m->fetch_assoc();

if ($type === 'chef') {
	if (empty($master['chef_status']) || (int) $master['chef_status'] !== 1) {
		echo json_encode(['ok' => false, 'error' => 'Chef service is not active.']);
		exit;
	}
	$hours = isset($_POST['chef_hours']) ? floatval($_POST['chef_hours']) : 0;
	if ($hours < 0.5 || $hours > 500) {
		echo json_encode(['ok' => false, 'error' => 'Enter hours between 0.5 and 500.']);
		exit;
	}
	$hourly = (float) $master['chef_hourly_rate'];
	$advPct = (float) $master['chef_advance_percent'];
	$total = round($hourly * $hours, 2);
	$advance = round($total * ($advPct / 100.0), 2);
	if ($advance < 1) {
		echo json_encode(['ok' => false, 'error' => 'Advance amount is too low (minimum ₹1). Adjust hours or master rates.']);
		exit;
	}
	$hourSnap = $hourly;
	$shopSnap = null;
	$shops = null;
} elseif ($type === 'auditor') {
	if (empty($master['auditor_status']) || (int) $master['auditor_status'] !== 1) {
		echo json_encode(['ok' => false, 'error' => 'Auditor service is not active.']);
		exit;
	}
	$shops = isset($_POST['auditor_shops']) ? (int) $_POST['auditor_shops'] : 0;
	if ($shops < 1 || $shops > 10000) {
		echo json_encode(['ok' => false, 'error' => 'Enter number of shops between 1 and 10000.']);
		exit;
	}
	$shopRate = (float) $master['auditor_shop_rate'];
	$advPct = (float) $master['auditor_advance_percent'];
	$total = round($shopRate * $shops, 2);
	$advance = round($total * ($advPct / 100.0), 2);
	if ($advance < 1) {
		echo json_encode(['ok' => false, 'error' => 'Advance amount is too low (minimum ₹1). Adjust shops or master rates.']);
		exit;
	}
	$hourSnap = null;
	$shopSnap = $shopRate;
	$hours = null;
} else {
	echo json_encode(['ok' => false, 'error' => 'Invalid request type.']);
	exit;
}

$escNotes = $conn->real_escape_string($notes);
$typeEsc = $conn->real_escape_string($type);
$chVal = $hours === null ? 'NULL' : floatval($hours);
$shVal = $shops === null ? 'NULL' : (int) $shops;
$hrVal = $hourSnap === null ? 'NULL' : floatval($hourSnap);
$srVal = $shopSnap === null ? 'NULL' : floatval($shopSnap);
$pap = floatval($advPct);
$ptot = floatval($total);
$padv = floatval($advance);

$sqlIns = "INSERT INTO tbl_company_chef_auditor_requests (company_user_id, request_type, chef_hours, auditor_shops, hourly_rate_snapshot, shop_rate_snapshot, advance_percent_snapshot, total_estimated, advance_amount, payment_status, notes) VALUES (
	$companyUserId,
	'$typeEsc',
	" . ($hours === null ? 'NULL' : $chVal) . ",
	" . ($shops === null ? 'NULL' : $shVal) . ",
	" . ($hourSnap === null ? 'NULL' : $hrVal) . ",
	" . ($shopSnap === null ? 'NULL' : $srVal) . ",
	$pap,
	$ptot,
	$padv,
	'pending',
	'$escNotes'
)";
if (!$conn->query($sqlIns)) {
	echo json_encode(['ok' => false, 'error' => 'Could not save request.']);
	exit;
}
$requestId = (int) $conn->insert_id;

$amountPaise = (int) round($advance * 100);
if ($amountPaise < 100) {
	$conn->query("DELETE FROM tbl_company_chef_auditor_requests WHERE id = $requestId LIMIT 1");
	echo json_encode(['ok' => false, 'error' => 'Invalid payment amount.']);
	exit;
}

$receipt = 'car_' . $requestId . '_' . time();
$res = razorpay_create_order_http($RazorpayKeyId, $RazorpayKeySecret, $amountPaise, $receipt);
if ($res['http_code'] < 200 || $res['http_code'] >= 300 || empty($res['data']['id'])) {
	$conn->query("DELETE FROM tbl_company_chef_auditor_requests WHERE id = $requestId LIMIT 1");
	$msg = isset($res['data']['error']['description']) ? $res['data']['error']['description'] : 'Could not start payment.';
	echo json_encode(['ok' => false, 'error' => $msg]);
	exit;
}

$orderId = $conn->real_escape_string($res['data']['id']);
$conn->query("UPDATE tbl_company_chef_auditor_requests SET razorpay_order_id = '$orderId' WHERE id = $requestId AND company_user_id = $companyUserId LIMIT 1");

echo json_encode([
	'ok' => true,
	'key_id' => $RazorpayKeyId,
	'order_id' => $res['data']['id'],
	'amount' => $amountPaise,
	'currency' => 'INR',
	'request_id' => $requestId,
	'name' => 'Maha Buddy',
	'description' => $type === 'chef' ? 'Chef booking advance' : 'Auditor booking advance',
]);
