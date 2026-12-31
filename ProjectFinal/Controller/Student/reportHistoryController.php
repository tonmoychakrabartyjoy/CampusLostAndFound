<?php

session_start();

/*
// Uncomment this guard once login.php sets $_SESSION['user_email'] and $_SESSION['role']:
if (!isset($_SESSION['user_email']) || $_SESSION['role'] !== 'student') {
    header("Location: ../../view/login.php?error=" . urlencode("Please login first."));
    exit();
}
*/

require_once __DIR__ . '/../../model/student/ReportHistoryModel.php';

$historyModel  = new ReportHistoryModel();
$sessionUserId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
$sessionEmail  = isset($_SESSION['user_email']) ? (string)$_SESSION['user_email'] : null;

$user = $historyModel->getUserInfo($sessionUserId, $sessionEmail);
$uid  = (int)$user['id'];

$activeTab      = (isset($_GET['tab']) && $_GET['tab'] === 'claims') ? 'claims' : 'reports';
$selectedStatus = isset($_GET['status']) ? $historyModel->cleanParam((string)$_GET['status']) : '';
$actionMsg      = '';
$actionMsgColor = '#137333';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action    = isset($_POST['action']) ? $historyModel->cleanParam((string)$_POST['action']) : '';
    $postedTab = isset($_POST['active_tab']) ? $historyModel->cleanParam((string)$_POST['active_tab']) : '';
    if ($postedTab === 'claims' || $postedTab === 'reports') {
        $activeTab = $postedTab;
    }

    if ($action === 'resolve_report') {
        $itemId = isset($_POST['item_id']) ? (int)$_POST['item_id'] : 0;
        $result = $historyModel->markReportResolved($itemId, $uid);
        $actionMsg      = $result['message'];
        $actionMsgColor = $result['status'] ? '#137333' : '#d93025';
    } elseif ($action === 'remove_report') {
        $itemId = isset($_POST['item_id']) ? (int)$_POST['item_id'] : 0;
        $result = $historyModel->removeReport($itemId, $uid);
        $actionMsg      = $result['message'];
        $actionMsgColor = $result['status'] ? '#d93025' : '#d93025';
    } elseif ($action === 'withdraw_claim') {
        $claimId = isset($_POST['claim_id']) ? (int)$_POST['claim_id'] : 0;
        $result  = $historyModel->withdrawClaim($claimId, $uid);
        $actionMsg      = $result['message'];
        $actionMsgColor = $result['status'] ? '#d93025' : '#d93025';
        $activeTab      = 'claims';
    }
}

$reports     = $historyModel->getReportsHistory($uid);
$claims      = $historyModel->getClaimsHistory($uid);
$reportCount = count($reports);
$claimCount  = count($claims);

require_once __DIR__ . '/../../view/student/report_history.php';

?>