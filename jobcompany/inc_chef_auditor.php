<?php
/**
 * Chef / auditor request helpers: table bootstrap and company user id for jobcompany session.
 */
function chef_auditor_ensure_master_table($conn) {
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
	$chk = $conn->query('SELECT id FROM tbl_chef_auditor_master WHERE id = 1 LIMIT 1');
	if ($chk && $chk->num_rows === 0) {
		$conn->query('INSERT INTO tbl_chef_auditor_master (id) VALUES (1)');
	}
}

function chef_auditor_ensure_requests_table($conn) {
	$sql = "CREATE TABLE IF NOT EXISTS `tbl_company_chef_auditor_requests` (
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
	) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
	$conn->query($sql);
}

function chef_auditor_resolve_company_user_id($conn) {
	if (empty($_SESSION['User']['id'])) {
		return 0;
	}
	$uid = (int) $_SESSION['User']['id'];
	$q = $conn->query("SELECT Roll, CompId FROM tbl_users WHERE id = $uid LIMIT 1");
	if (!$q || !$q->num_rows) {
		return 0;
	}
	$r = $q->fetch_assoc();
	$roll = (int) $r['Roll'];
	if ($roll === 5 || $roll === 7) {
		return (int) $r['CompId'];
	}
	return $uid;
}

function razorpay_create_order_http($keyId, $keySecret, $amountPaise, $receipt) {
	$ch = curl_init('https://api.razorpay.com/v1/orders');
	curl_setopt_array($ch, [
		CURLOPT_POST => true,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_USERPWD => $keyId . ':' . $keySecret,
		CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
		CURLOPT_POSTFIELDS => json_encode([
			'amount' => (int) $amountPaise,
			'currency' => 'INR',
			'receipt' => (string) $receipt,
			'payment_capture' => 1,
		]),
	]);
	$body = curl_exec($ch);
	$code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
	curl_close($ch);
	$data = json_decode($body, true);
	return ['http_code' => $code, 'data' => $data, 'raw' => $body];
}
