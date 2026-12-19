<?php
require_once(__DIR__ . "/../../Middleware/securityAuth.php");
require_once(__DIR__ . "/../../Model/Security/SecurityModel.php");

$securityModelObj = new SecurityModel();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];

    if ($action === "assign_locker") {
        $itemId = trim($_POST['item_id']);
        $lockerId = trim($_POST['locker_id']);
        $note = trim($_POST['storage_note']);
        $itemIndex = $securityModelObj->findInventoryItem($itemId);

        if ($itemIndex === -1) {
            $_SESSION['storage_message'] = "Item ID was not found in the inventory.";
        } else {
            $securityModelObj->assignLocker($itemIndex, $lockerId, $note);
            $_SESSION['storage_message'] = "Locker information updated.";
        }
    } else if ($action === "record_handover") {
        $itemId = trim($_POST['item_id']);
        $recipient = trim($_POST['recipient_name']);
        $recipientId = trim($_POST['recipient_id']);
        $handoverDate = $_POST['handover_date'];
        $signatureName = $_POST['signature_name'];
        $signatureValid = $_POST['signature_valid'];
        $verificationReference = $_POST['verification_reference'];
        $note = $_POST['handover_note'];
        $itemIndex = $securityModelObj->findInventoryItem($itemId);
        $inventory = $securityModelObj->getInventory();

        if ($itemIndex === -1) {
            $_SESSION['storage_message'] = "Item ID was not found in the inventory.";
        } else if ($inventory[$itemIndex]['storage_status'] === "Disposed") {
            $_SESSION['storage_message'] = "A disposed item cannot be handed over.";
        } else if ($signatureName === "") {
            $_SESSION['storage_message'] = "Please attach the recipient signature image.";
        } else if ($signatureValid !== "1") {
            $_SESSION['storage_message'] = "Please select an image file for the recipient signature.";
        } else {
            $securityModelObj->recordHandover(
                $itemIndex,
                $recipient,
                $recipientId,
                $handoverDate,
                $signatureName,
                $verificationReference,
                $note
            );
            $_SESSION['storage_message'] = "Handover record added.";
        }
    } else if ($action === "record_disposal") {
        $itemId = trim($_POST['item_id']);
        $reason = $_POST['disposal_reason'];
        $details = trim($_POST['disposal_details']);
        $itemIndex = $securityModelObj->findInventoryItem($itemId);

        if ($itemIndex === -1) {
            $_SESSION['storage_message'] = "Item ID was not found in the inventory.";
        } else {
            $securityModelObj->disposeItem($itemIndex, $reason, $details);
            $_SESSION['storage_message'] = "Disposal record added.";
        }
    } else if ($action === "void_slip") {
        $slipId = trim($_POST['dispatch_slip_id']);
        $reason = trim($_POST['void_reason']);

        $securityModelObj->addActivity($slipId, "Dispatch slip voided", $reason);
        $_SESSION['storage_message'] = "Dispatch slip marked as void in this demonstration.";
    }

    //header("Location: ../controller/itemStorageController.php");
    header("Location: itemStorageController.php");
    exit();
}

$inventory = $securityModelObj->getInventory();
$activityLog = $securityModelObj->getActivityLog();

$message = "";
if (isset($_SESSION['storage_message'])) {
    $message = $_SESSION['storage_message'];
    $_SESSION['storage_message'] = "";
}

require_once(__DIR__ . "/../../View/Security/item_storage.php");
