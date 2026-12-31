<?php

session_start();

/*
// Uncomment this guard once login.php sets $_SESSION['user_email'] and $_SESSION['role']:
if (!isset($_SESSION['user_email']) || $_SESSION['role'] !== 'student') {
    header("Location: ../../view/login.php?error=" . urlencode("Please login first."));
    exit();
}
*/

require_once __DIR__ . '/../../model/student/ReportFoundModel.php';

$foundModel    = new ReportFoundModel();
$sessionUserId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
$sessionEmail  = isset($_SESSION['user_email']) ? (string)$_SESSION['user_email'] : null;

$user       = $foundModel->getUserInfo($sessionUserId, $sessionEmail);
$categories = $foundModel->getActiveCategories();
$locations  = $foundModel->getActiveLocations();

$serverMsg      = '';
$serverMsgColor = '#d93025';
$oldItemName    = '';
$oldCategory    = '';
$oldDesc        = '';
$oldLocation    = '';
$oldCustody     = '';
$oldDate        = '';
$oldTime        = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oldItemName = isset($_POST['item_name']) ? $foundModel->cleanInput((string)$_POST['item_name']) : '';
    $oldCategory = isset($_POST['catagory']) ? $foundModel->cleanInput((string)$_POST['catagory']) : '';
    $oldDesc     = isset($_POST['description']) ? $foundModel->cleanInput((string)$_POST['description']) : '';
    $oldLocation = isset($_POST['found_location']) ? $foundModel->cleanInput((string)$_POST['found_location']) : '';
    $oldCustody  = isset($_POST['custody_status']) ? $foundModel->cleanInput((string)$_POST['custody_status']) : '';
    $oldDate     = isset($_POST['date']) ? $foundModel->cleanInput((string)$_POST['date']) : '';
    $oldTime     = isset($_POST['Time']) ? $foundModel->cleanInput((string)$_POST['Time']) : '';

    $result    = $foundModel->submitFoundReport((int)$user['id'], $_POST, $_FILES);
    $serverMsg = $result['message'];

    if ($result['status']) {
        $serverMsgColor = '#137333';
        $oldItemName    = '';
        $oldCategory    = '';
        $oldDesc        = '';
        $oldLocation    = '';
        $oldCustody     = '';
        $oldDate        = '';
        $oldTime        = '';
    }
}

require_once __DIR__ . '/../../view/student/report_found.php';

?>