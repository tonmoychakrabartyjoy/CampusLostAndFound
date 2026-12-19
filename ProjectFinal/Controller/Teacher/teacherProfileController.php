<?php
session_start();
require_once(__DIR__ . "/../../Model/Teacher/TeacherModel.php");
$teacherModelObj = new TeacherModel();

$profile = $teacherModelObj->getProfile();

require_once(__DIR__ . "/../../View/Teacher/profile.php");
?>
