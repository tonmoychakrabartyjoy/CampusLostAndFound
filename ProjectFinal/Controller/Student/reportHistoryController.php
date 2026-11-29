<?php

require_once __DIR__ . '/../../model/student/ReportHistoryModel.php';

$user = getHistoryPageUser();
$reports = getStudentReportsHistory();
$claims = getStudentClaimsHistory();

$activeTab = (isset($_GET['tab']) && $_GET['tab'] === 'claims') ? 'claims' : 'reports';
$selectedStatus = isset($_GET['status']) ? trim($_GET['status']) : "";

$reportCount = count($reports);
$claimCount = count($claims);

require_once __DIR__ . '/../../view/student/report_history.php';

?>