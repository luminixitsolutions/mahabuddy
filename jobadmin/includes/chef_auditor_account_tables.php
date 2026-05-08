<?php
/** Creates tbl_chef_accounts & tbl_auditor_accounts if missing; adds new columns on existing DBs. */
if (!isset($conn)) {
	return;
}

$conn->query("CREATE TABLE IF NOT EXISTS `tbl_chef_accounts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `full_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `hourly_rate` decimal(12,2) NOT NULL DEFAULT 0.00,
  `advance_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `address` text COLLATE utf8mb4_general_ci,
  `aadhar_no` varchar(32) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `pan_no` varchar(20) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `aadhar_document` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `pan_document` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `bank_account_holder` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `bank_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `bank_account_no` varchar(64) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `bank_ifsc` varchar(20) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `bank_branch` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `modified_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

$conn->query("CREATE TABLE IF NOT EXISTS `tbl_auditor_accounts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `full_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `shop_rate` decimal(12,2) NOT NULL DEFAULT 0.00,
  `advance_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `address` text COLLATE utf8mb4_general_ci,
  `aadhar_no` varchar(32) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `pan_no` varchar(20) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `aadhar_document` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `pan_document` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `bank_account_holder` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `bank_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `bank_account_no` varchar(64) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `bank_ifsc` varchar(20) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `bank_branch` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `modified_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

/** @param mysqli $conn */
function chef_auditor_column_exists($conn, $table, $column) {
	$t = preg_replace('/[^a-zA-Z0-9_]/', '', $table);
	$c = preg_replace('/[^a-zA-Z0-9_]/', '', $column);
	$r = @$conn->query("SHOW COLUMNS FROM `$t` LIKE '$c'");
	return $r && $r->num_rows > 0;
}

$chefAuditorExtraCols = [
	'aadhar_no' => "VARCHAR(32) NOT NULL DEFAULT ''",
	'pan_no' => "VARCHAR(20) NOT NULL DEFAULT ''",
	'aadhar_document' => "VARCHAR(255) NOT NULL DEFAULT ''",
	'pan_document' => "VARCHAR(255) NOT NULL DEFAULT ''",
	'bank_account_holder' => "VARCHAR(255) NOT NULL DEFAULT ''",
	'bank_name' => "VARCHAR(255) NOT NULL DEFAULT ''",
	'bank_account_no' => "VARCHAR(64) NOT NULL DEFAULT ''",
	'bank_ifsc' => "VARCHAR(20) NOT NULL DEFAULT ''",
	'bank_branch' => "VARCHAR(255) NOT NULL DEFAULT ''",
];
foreach (['tbl_chef_accounts', 'tbl_auditor_accounts'] as $tbl) {
	foreach ($chefAuditorExtraCols as $col => $def) {
		if (!chef_auditor_column_exists($conn, $tbl, $col)) {
			@$conn->query("ALTER TABLE `$tbl` ADD COLUMN `$col` $def");
		}
	}
}

/**
 * Save uploaded KYC file. Returns $oldPath if no new file, new filename on success, or false on invalid upload.
 *
 * @param string $field $_FILES key
 */
function chef_auditor_save_upload($field, $oldPath, $prefix, $baseDir) {
	if (!isset($_FILES[$field]) || !is_array($_FILES[$field]) || (int) $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
		return $oldPath;
	}
	if ((int) $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
		return false;
	}
	$ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
	$allowed = ['jpg', 'jpeg', 'png', 'pdf'];
	if (!in_array($ext, $allowed, true)) {
		return false;
	}
	if (!is_dir($baseDir)) {
		@mkdir($baseDir, 0755, true);
	}
	$fn = $prefix . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
	$dest = rtrim($baseDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $fn;
	if (!move_uploaded_file($_FILES[$field]['tmp_name'], $dest)) {
		return false;
	}
	return $fn;
}
