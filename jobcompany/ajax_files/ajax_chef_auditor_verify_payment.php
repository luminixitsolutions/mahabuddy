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

$requestId = isset($_POST['request_id']) ? (int) $_POST['request_id'] : 0;
$razorpayOrderId = isset($_POST['razorpay_order_id']) ? trim((string) $_POST['razorpay_order_id']) : '';
$razorpayPaymentId = isset($_POST['razorpay_payment_id']) ? trim((string) $_POST['razorpay_payment_id']) : '';
$razorpaySignature = isset($_POST['razorpay_signature']) ? trim((string) $_POST['razorpay_signature']) : '';

if ($requestId < 1 || $razorpayOrderId === '' || $razorpayPaymentId === '' || $razorpaySignature === '') {
	echo json_encode(['ok' => false, 'error' => 'Missing payment details.']);
	exit;
}

$expected = hash_hmac('sha256', $razorpayOrderId . '|' . $razorpayPaymentId, $RazorpayKeySecret);
if (!hash_equals($expected, $razorpaySignature)) {
	echo json_encode(['ok' => false, 'error' => 'Payment verification failed.']);
	exit;
}

$oidEsc = $conn->real_escape_string($razorpayOrderId);
$payEsc = $conn->real_escape_string($razorpayPaymentId);
$q = $conn->query("SELECT id, payment_status FROM tbl_company_chef_auditor_requests WHERE id = $requestId AND company_user_id = $companyUserId AND razorpay_order_id = '$oidEsc' LIMIT 1");
if (!$q || !$q->num_rows) {
	echo json_encode(['ok' => false, 'error' => 'Request not found.']);
	exit;
}
$row = $q->fetch_assoc();
if ($row['payment_status'] === 'paid') {
	echo json_encode(['ok' => true, 'message' => 'Payment already recorded.']);
	exit;
}

$conn->query("UPDATE tbl_company_chef_auditor_requests SET payment_status = 'paid', razorpay_payment_id = '$payEsc' WHERE id = $requestId AND company_user_id = $companyUserId LIMIT 1");
echo json_encode(['ok' => true, 'message' => 'Advance payment received.']);
