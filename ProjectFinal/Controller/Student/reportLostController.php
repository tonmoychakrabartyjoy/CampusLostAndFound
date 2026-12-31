<?php

session_start();

/*
// Uncomment this guard once login.php sets $_SESSION['user_email'] and $_SESSION['role']:
if (!isset($_SESSION['user_email']) || $_SESSION['role'] !== 'student') {
    header("Location: ../../view/login.php?error=" . urlencode("Please login first."));
    exit();
}
*/

require_once __DIR__ . '/../../model/student/ReportLostModel.php';

$lostModel     = new ReportLostModel();
$sessionUserId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
$sessionEmail  = isset($_SESSION['user_email']) ? (string)$_SESSION['user_email'] : null;

$user       = $lostModel->getUserInfo($sessionUserId, $sessionEmail);
$categories = $lostModel->getActiveCategories();
$locations  = $lostModel->getActiveLocations();

$serverMsg      = '';
$serverMsgColor = '#d93025';
$oldItemName    = '';
$oldCategory    = '';
$oldDesc        = '';
$oldLocation    = '';
$oldDate        = '';
$oldTime        = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oldItemName = isset($_POST['item_name']) ? $lostModel->cleanInput((string)$_POST['item_name']) : '';
    $oldCategory = isset($_POST['catagory']) ? $lostModel->cleanInput((string)$_POST['catagory']) : '';
    $oldDesc     = isset($_POST['description']) ? $lostModel->cleanInput((string)$_POST['description']) : '';
    $oldLocation = isset($_POST['lost_location']) ? $lostModel->cleanInput((string)$_POST['lost_location']) : '';
    $oldDate     = isset($_POST['date']) ? $lostModel->cleanInput((string)$_POST['date']) : '';
    $oldTime     = isset($_POST['Time']) ? $lostModel->cleanInput((string)$_POST['Time']) : '';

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

require_once __DIR__ . '/../../view/student/report_lost.php';

?>