<?php
session_start();
require_once(__DIR__ . "/../../Model/Teacher/TeacherModel.php");
$teacherModelObj = new TeacherModel();

$teacherData = [
    "logs" => $teacherModelObj->getActivityLogs()
];

require_once(__DIR__ . "/../../View/Teacher/faculty_activity_log.php");
?>