<?php
require_once("auth.php");
require_once("../model/AuditModel.php");
requireAdmin();
$audit = new AuditModel();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	checkToken();
	$month = $_POST['audit_month'] ?? ""; // format 2026-10
	$note = trim($_POST['admin_note'] ?? "");
	if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month) || $month > date("Y-m")) {
		redirectWith("dashboardController.php", "error", "Choose a valid month (not in the future).");
	}
	if (strlen($note) > 500) {
		redirectWith("dashboardController.php", "error", "Note must be 500 characters or less.");
	}
	$from = "$month-01";
	$to = date("Y-m-t", strtotime($from)); // t = last day of the month
	$audit->saveSnapshot($_SESSION['user_id'], $month, $from, $to, $audit->metrics($from, $to), $note);
	$audit->log($_SESSION['user_id'], "Audit Report", "Generated snapshot for $month");
	redirectWith("dashboardController.php", "success", "Snapshot saved for $month.");
}

// CSV download of the saved snapshots
if (isset($_GET['export'])) {
	header("Content-Type: text/csv");
	header("Content-Disposition: attachment; filename=audit_snapshots.csv");
	$out = fopen("php://output", "w");
	fputcsv($out, ["Month", "Users", "Open lost", "In custody", "Resolved %"], ",", '"', "");
	foreach ($audit->snapshots() as $s) {
		fputcsv($out, [$s['audit_month'], $s['total_users'], $s['open_lost_reports'], $s['items_in_custody'], $s['resolution_rate']], ",", '"', "");
	}
	exit();
}

$metrics = $audit->metrics(date("Y-m-01"), date("Y-m-t"));
$snapshots = $audit->snapshots();
$logs = $audit->recentLogs();
include("../view/admin/dashboard.php");
