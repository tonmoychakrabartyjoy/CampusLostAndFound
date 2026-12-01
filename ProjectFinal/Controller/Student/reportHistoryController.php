<?php

require_once __DIR__ . '/../../model/student/ReportHistoryModel.php';

$historyModel = new ReportHistoryModel();

$user = $historyModel->getUserInfo();
$reports = $historyModel->getReportsHistory();
$claims = $historyModel->getClaimsHistory();

$activeTab = (isset($_GET['tab']) && $_GET['tab'] === 'claims') ? 'claims' : 'reports';
$selectedStatus = isset($_GET['status']) ? $historyModel->cleanParam($_GET['status']) : "";

$reportCount = count($reports);
$claimCount = count($claims);

require_once __DIR__ . '/../../view/student/report_history.php';

?>