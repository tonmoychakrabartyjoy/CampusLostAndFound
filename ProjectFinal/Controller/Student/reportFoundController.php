<?php

require_once __DIR__ . '/../../model/student/ReportFoundModel.php';

$foundModel = new ReportFoundModel();
$user = $foundModel->getUserInfo();

$serverMsg = "";
$serverMsgColor = "#d93025";
$oldItemName = "";
$oldCategory = "";
$oldDesc = "";
$oldLocation = "";
$oldCustody = "";
$oldDate = "";
$oldTime = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oldItemName = isset($_POST['item_name']) ? $foundModel->cleanInput($_POST['item_name']) : "";
    $oldCategory = isset($_POST['catagory']) ? $foundModel->cleanInput($_POST['catagory']) : "";
    $oldDesc = isset($_POST['description']) ? $foundModel->cleanInput($_POST['description']) : "";
    $oldLocation = isset($_POST['found_location']) ? $foundModel->cleanInput($_POST['found_location']) : "";
    $oldCustody = isset($_POST['custody_status']) ? $foundModel->cleanInput($_POST['custody_status']) : "";
    $oldDate = isset($_POST['date']) ? $foundModel->cleanInput($_POST['date']) : "";
    $oldTime = isset($_POST['Time']) ? $foundModel->cleanInput($_POST['Time']) : "";

    $result = $foundModel->validateFoundReport($_POST);
    $serverMsg = $result['message'];

    if ($result['status']) {
        $serverMsgColor = "#137333";
        $oldItemName = "";
        $oldCategory = "";
        $oldDesc = "";
        $oldLocation = "";
        $oldCustody = "";
        $oldDate = "";
        $oldTime = "";
    }
}

require_once __DIR__ . '/../../view/student/report_found.php';

?>