<?php

require_once __DIR__ . '/student_auth.php';


if (!isset($_SESSION['user_email']) || $_SESSION['role'] !== 'student') {
    header("Location: ../../view/login.php?error=" . urlencode("Please login first."));
    exit();
}


require_once __DIR__ . '/../../model/student/ReportLostModel.php';

$lostModel     = new ReportLostModel();
$sessionUserId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
$sessionEmail  = isset($_SESSION['user_email']) ? (string)$_SESSION['user_email'] : null;

$user       = $lostModel->getUserInfo($sessionUserId, $sessionEmail);
$categories = $lostModel->getActiveCategories();
$locations  = $lostModel->getActiveLocations();

$editItemId     = 0;
$editItemCode   = '';
$existingPhoto  = '';
$serverMsg      = '';
$serverMsgColor = '#d93025';
$oldItemName    = '';
$oldCategory    = '';
$oldDesc        = '';
$oldLocation    = '';
$oldDate        = '';
$oldTime        = '';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['edit'])) {
    $requestedId = (int)$_GET['edit'];
    $existing = $lostModel->getLostReportById($requestedId, (int)$user['id']);

    if ($existing) {
        $editItemId    = (int)$existing['item_id'];
        $editItemCode  = (string)$existing['item_code'];
        $existingPhoto = (string)($existing['photo_url'] ?? '');
        $oldItemName   = (string)$existing['title'];
        $oldCategory   = (string)($existing['category_id'] ?? '');
        $oldDesc       = (string)($existing['description'] ?? '');
        $oldLocation   = (string)($existing['location_id'] ?? '');
        $oldDate       = (string)($existing['event_date'] ?? '');
        $oldTime       = !empty($existing['event_time']) ? substr((string)$existing['event_time'], 0, 5) : '';
    } else {
        $serverMsg = 'Lost report not found or you do not have permission to edit it.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $editItemId  = isset($_POST['edit_item_id']) ? (int)$_POST['edit_item_id'] : 0;
    $oldItemName = isset($_POST['item_name']) ? $lostModel->cleanInput((string)$_POST['item_name']) : '';
    $oldCategory = isset($_POST['catagory']) ? $lostModel->cleanInput((string)$_POST['catagory']) : '';
    $oldDesc     = isset($_POST['description']) ? $lostModel->cleanInput((string)$_POST['description']) : '';
    $oldLocation = isset($_POST['lost_location']) ? $lostModel->cleanInput((string)$_POST['lost_location']) : '';
    $oldDate     = isset($_POST['date']) ? $lostModel->cleanInput((string)$_POST['date']) : '';
    $oldTime     = isset($_POST['Time']) ? $lostModel->cleanInput((string)$_POST['Time']) : '';

    if ($editItemId > 0) {
        $result    = $lostModel->updateLostReport($editItemId, (int)$user['id'], $_POST, $_FILES);
        $serverMsg = $result['message'];

        if ($result['status']) {
            $serverMsgColor = '#137333';
        }

        $refreshed = $lostModel->getLostReportById($editItemId, (int)$user['id']);
        if ($refreshed) {
            $editItemCode  = (string)$refreshed['item_code'];
            $existingPhoto = (string)($refreshed['photo_url'] ?? '');
        }
    } else {
        $result    = $lostModel->submitLostReport((int)$user['id'], $_POST, $_FILES);
        $serverMsg = $result['message'];

        if ($result['status']) {
            $serverMsgColor = '#137333';
            $oldItemName    = '';
            $oldCategory    = '';
            $oldDesc        = '';
            $oldLocation    = '';
            $oldDate        = '';
            $oldTime        = '';
        }
    }
}

require_once __DIR__ . '/../../view/student/report_lost.php';

?>