<?php
session_start();
require_once(__DIR__ . "/../../Model/Teacher/TeacherModel.php");
$teacherModelObj = new TeacherModel();

$teacherData = [
    "reports" => $teacherModelObj->getPriorityReports(),
    "claims" => $teacherModelObj->getFastTrackClaims(),
    "notices" => $teacherModelObj->getDepartmentalNotices()
];

require_once(__DIR__ . "/../../View/Teacher/faculty_dashboard.php");
?>
