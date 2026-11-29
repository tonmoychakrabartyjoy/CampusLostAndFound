<?php

require_once __DIR__ . '/../../model/student/ReportFoundModel.php';

$user = getFoundReporterUser();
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
    $oldItemName = isset($_POST['item_name']) ? cleanFoundInput($_POST['item_name']) : "";
    $oldCategory = isset($_POST['catagory']) ? cleanFoundInput($_POST['catagory']) : "";
    $oldDesc = isset($_POST['description']) ? cleanFoundInput($_POST['description']) : "";
    $oldLocation = isset($_POST['found_location']) ? cleanFoundInput($_POST['found_location']) : "";
    $oldCustody = isset($_POST['custody_status']) ? cleanFoundInput($_POST['custody_status']) : "";
    $oldDate = isset($_POST['date']) ? cleanFoundInput($_POST['date']) : "";
    $oldTime = isset($_POST['Time']) ? cleanFoundInput($_POST['Time']) : "";

    $result = validateFoundPropertyReport($_POST);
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