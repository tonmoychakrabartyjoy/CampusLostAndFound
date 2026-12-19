<?php
session_start();
require_once(__DIR__ . "/../../Model/Teacher/TeacherModel.php");
$teacherModelObj = new TeacherModel();

$items = $teacherModelObj->getItems();

require_once(__DIR__ . "/../../View/Teacher/items_browse.php");
?>
