<?php

session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'security') {
    header('Location: /CampusLostAndFound/ProjectFinal/Controller/Login/loginController.php');
    exit();
}

if (!isset($_SESSION['security_csrf'])) {
    $_SESSION['security_csrf'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/../../Model/Security/SecurityModel.php';

$securityModelObj = new SecurityModel();
$officerId = (int)$_SESSION['user_id'];

function saveSecurityImage(array $file, string $folder, string $prefix): string {
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return '';
    }

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowedExtensions = ['jpg', 'jpeg', 'png'];

    if (!in_array($extension, $allowedExtensions, true) || $file['size'] > 5 * 1024 * 1024) {
        return '';
    }

    $uploadDirectory = __DIR__ . '/../../uploads/security/' . $folder . '/';

    if (!is_dir($uploadDirectory)) {
        mkdir($uploadDirectory, 0777, true);
    }

    $fileName = $prefix . '_' . time() . '.' . $extension;
    $fullPath = $uploadDirectory . $fileName;

    if (!move_uploaded_file($file['tmp_name'], $fullPath)) {
        return '';
    }

    return 'uploads/security/' . $folder . '/' . $fileName;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['security_csrf'], (string)$_POST['csrf_token'])) {
        $_SESSION['storage_message'] = 'Invalid form request. Please try again.';
    } else {
        $action = isset($_POST['action']) ? (string)$_POST['action'] : '';
        $itemId = trim((string)($_POST['item_id'] ?? ''));

        try {
            if ($action === 'assign_locker') {
                $lockerId = trim((string)($_POST['locker_id'] ?? ''));
                $note = trim((string)($_POST['storage_note'] ?? ''));

                if ($itemId === '' || $lockerId === '') {
                    $_SESSION['storage_message'] = 'Please enter an item ID and locker ID.';
                } else if ($securityModelObj->assignLocker($itemId, $lockerId, $note, $officerId)) {
                    $_SESSION['storage_message'] = 'Locker information updated successfully.';
                } else {
                    $_SESSION['storage_message'] = 'Item was not found or cannot be stored.';
                }
            } else if ($action === 'record_handover') {
                $recipient = trim((string)($_POST['recipient_name'] ?? ''));
                $recipientId = trim((string)($_POST['recipient_id'] ?? ''));
                $handoverDate = (string)($_POST['handover_date'] ?? '');
                $verificationReference = trim((string)($_POST['verification_reference'] ?? ''));
                $note = trim((string)($_POST['handover_note'] ?? ''));

                if ($itemId === '' || $recipient === '' || $recipientId === '' || $handoverDate === '') {
                    $_SESSION['storage_message'] = 'Please fill in all required handover fields.';
                } else if (!isset($_FILES['recipient_signature']) || $_FILES['recipient_signature']['error'] === UPLOAD_ERR_NO_FILE) {
                    $_SESSION['storage_message'] = 'Please attach the recipient signature image.';
                } else {
                    $signaturePath = saveSecurityImage($_FILES['recipient_signature'], 'signatures', 'signature');

                    if ($signaturePath === '') {
                        $_SESSION['storage_message'] = 'Please select a valid JPG or PNG signature image under 5 MB.';
                    } else if ($securityModelObj->recordHandover($itemId, $recipient, $recipientId, $handoverDate, $signaturePath, $verificationReference, $note, $officerId)) {
                        $_SESSION['storage_message'] = 'Handover record saved successfully.';
                    } else {
                        $_SESSION['storage_message'] = 'Item was not found in storage or has already been handed over.';
                    }
                }
            } else if ($action === 'record_disposal') {
                $reason = trim((string)($_POST['disposal_reason'] ?? ''));
                $details = trim((string)($_POST['disposal_details'] ?? ''));

                if ($itemId === '' || $reason === '' || $details === '') {
                    $_SESSION['storage_message'] = 'Please complete the disposal form.';
                } else if ($securityModelObj->disposeItem($itemId, $reason, $details, $officerId)) {
                    $_SESSION['storage_message'] = 'Disposal record saved successfully.';
                } else {
                    $_SESSION['storage_message'] = 'Item was not found or cannot be disposed.';
                }
            } else if ($action === 'void_slip') {
                $slipId = trim((string)($_POST['dispatch_slip_id'] ?? ''));
                $reason = trim((string)($_POST['void_reason'] ?? ''));

                if ($slipId === '' || $reason === '') {
                    $_SESSION['storage_message'] = 'Please enter the dispatch slip ID and reason.';
                } else if ($securityModelObj->voidDispatchSlip($slipId, $reason, $officerId)) {
                    $_SESSION['storage_message'] = 'Dispatch slip voided successfully.';
                } else {
                    $_SESSION['storage_message'] = 'Dispatch slip was not found or has already been voided.';
                }
            }
        } catch (PDOException $e) {
            $_SESSION['storage_message'] = 'A database error occurred while processing the request.';
        }
    }

    header('Location: itemStorageController.php');
    exit();
}

$inventory = $securityModelObj->getInventory();
$activityLog = $securityModelObj->getActivityLog();
$csrfToken = $_SESSION['security_csrf'];

$message = '';
if (isset($_SESSION['storage_message'])) {
    $message = $_SESSION['storage_message'];
    unset($_SESSION['storage_message']);
}

require_once __DIR__ . '/../../View/Security/item_storage.php';

?>
