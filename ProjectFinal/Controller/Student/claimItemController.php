<?php

require_once __DIR__ . '/../../model/student/ClaimItemModel.php';

$claimModel = new ClaimItemModel();

$itemId = isset($_GET['id']) ? (int)$_GET['id'] : 101;
$claimant = $claimModel->getClaimantInfo();
$item = $claimModel->getItemById($itemId);

$serverMsg = "";
$serverMsgColor = "#d93025";
$oldPhone = "";
$oldDesc = "";
$oldSlot = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oldPhone = isset($_POST['contact_phone']) ? $claimModel->cleanInput($_POST['contact_phone']) : "";
    $oldDesc = isset($_POST['ownership_proof_desc']) ? $claimModel->cleanInput($_POST['ownership_proof_desc']) : "";
    $oldSlot = isset($_POST['collection_time']) ? $claimModel->cleanInput($_POST['collection_time']) : "";

    $result = $claimModel->validateClaimSubmission($_POST);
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