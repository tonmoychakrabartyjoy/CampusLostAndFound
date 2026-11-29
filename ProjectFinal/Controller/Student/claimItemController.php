<?php

require_once __DIR__ . '/../../model/student/ClaimItemModel.php';

// Get selected item ID from URL (?id=101), default to 101
$itemId = isset($_GET['id']) ? (int)$_GET['id'] : 101;

$claimant = getClaimantInfo();
$item = getClaimableItemById($itemId);

$serverMsg = "";
$serverMsgColor = "#d93025";
$oldPhone = "";
$oldDesc = "";
$oldSlot = "";

// Handle POST form submission if submitted to server
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oldPhone = isset($_POST['contact_phone']) ? cleanInput($_POST['contact_phone']) : "";
    $oldDesc = isset($_POST['ownership_proof_desc']) ? cleanInput($_POST['ownership_proof_desc']) : "";
    $oldSlot = isset($_POST['collection_time']) ? cleanInput($_POST['collection_time']) : "";

    $result = validateClaimSubmission($_POST);
    $serverMsg = $result['message'];

    if ($result['status']) {
        $serverMsgColor = "#137333";
        $oldPhone = "";
        $oldDesc = "";
        $oldSlot = "";
    }
}

require_once __DIR__ . '/../../view/student/claim_item.php';

?>