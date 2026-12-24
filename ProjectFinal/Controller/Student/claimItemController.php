<?php

session_start();

/*
// Uncomment this guard once your login session is connected across all pages:
if (!isset($_SESSION['user_email']) || $_SESSION['role'] !== 'student') {
    header("Location: ../../view/login.php?error=" . urlencode("Please login first."));
    exit();
}
*/

require_once __DIR__ . '/../../model/student/ClaimItemModel.php';

$claimModel = new ClaimItemModel();

$sessionUserId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
$sessionEmail  = isset($_SESSION['user_email']) ? (string)$_SESSION['user_email'] : null;

$itemId   = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$claimant = $claimModel->getClaimantInfo($sessionUserId, $sessionEmail);
$item     = $claimModel->getItemById($itemId);

$serverMsg      = '';
$serverMsgColor = '#d93025';
$oldPhone       = $claimant['phone'] ?? '';
$oldDesc        = '';
$oldSlot        = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $item !== null) {
    $oldPhone = isset($_POST['contact_phone']) ? $claimModel->cleanInput($_POST['contact_phone']) : '';
    $oldDesc  = isset($_POST['ownership_proof_desc']) ? $claimModel->cleanInput($_POST['ownership_proof_desc']) : '';
    $oldSlot  = isset($_POST['collection_time']) ? $claimModel->cleanInput($_POST['collection_time']) : '';

    $result = $claimModel->submitClaim(
        (int)$item['id'],
        (int)$claimant['id'],
        (string)$item['title'],
        $_POST,
        $_FILES
    );

    $serverMsg = $result['message'];

    if ($result['status']) {
        $serverMsgColor = '#137333';
        $oldPhone       = $claimant['phone'] ?? '';
        $oldDesc        = '';
        $oldSlot        = '';
        // Refresh item card so updated status displays immediately
        $item = $claimModel->getItemById((int)$item['id']);
    }
}

require_once __DIR__ . '/../../view/student/claim_item.php';

?>