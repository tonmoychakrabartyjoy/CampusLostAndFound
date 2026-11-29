<?php

require_once __DIR__ . '/../../model/student/ReportLostModel.php';

$user = getLostReporterUser();
$serverMsg = "";
$serverMsgColor = "#d93025";

$oldItemName = "";
$oldCategory = "";
$oldDesc = "";
$oldLocation = "";
$oldDate = "";
$oldTime = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oldItemName = isset($_POST['item_name']) ? cleanLostInput($_POST['item_name']) : "";
    $oldCategory = isset($_POST['catagory']) ? cleanLostInput($_POST['catagory']) : "";
    $oldDesc = isset($_POST['description']) ? cleanLostInput($_POST['description']) : "";
    $oldLocation = isset($_POST['lost_location']) ? cleanLostInput($_POST['lost_location']) : "";
    $oldDate = isset($_POST['date']) ? cleanLostInput($_POST['date']) : "";
    $oldTime = isset($_POST['Time']) ? cleanLostInput($_POST['Time']) : "";

    $result = validateLostPropertyReport($_POST);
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