<?php

require_once __DIR__ . '/../../model/student/ReportLostModel.php';

$lostModel = new ReportLostModel();
$user = $lostModel->getUserInfo();

$serverMsg = "";
$serverMsgColor = "#d93025";
$oldItemName = "";
$oldCategory = "";
$oldDesc = "";
$oldLocation = "";
$oldDate = "";
$oldTime = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oldItemName = isset($_POST['item_name']) ? $lostModel->cleanInput($_POST['item_name']) : "";
    $oldCategory = isset($_POST['catagory']) ? $lostModel->cleanInput($_POST['catagory']) : "";
    $oldDesc = isset($_POST['description']) ? $lostModel->cleanInput($_POST['description']) : "";
    $oldLocation = isset($_POST['lost_location']) ? $lostModel->cleanInput($_POST['lost_location']) : "";
    $oldDate = isset($_POST['date']) ? $lostModel->cleanInput($_POST['date']) : "";
    $oldTime = isset($_POST['Time']) ? $lostModel->cleanInput($_POST['Time']) : "";

    $result = $lostModel->validateLostReport($_POST);
    $serverMsg = $result['message'];

    if ($result['status']) {
        $serverMsgColor = "#137333";
        $oldItemName = "";
        $oldCategory = "";
        $oldDesc = "";
        $oldLocation = "";
        $oldDate = "";
        $oldTime = "";
    }
}

require_once __DIR__ . '/../../view/student/report_lost.php';

?>