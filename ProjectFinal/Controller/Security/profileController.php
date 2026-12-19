<?php
require_once(__DIR__ . "/../../Middleware/securityAuth.php");
require_once(__DIR__ . "/../../Model/Security/SecurityModel.php");
$securityModelObj = new SecurityModel();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : "";

    if ($action === "update_profile") {
        $fullName = $_POST['full_name'];
        $officerId = $_POST['student_id'];
        $email = $_POST['email'];
        $department = $_POST['department'];
        $phone = $_POST['phone'];
        $pictureName = $_POST['profile_picture_name'];
        $pictureValid = $_POST['profile_picture_valid'];

        if ($pictureName !== "" && $pictureValid !== "1") {
            $securityModelObj->updateProfile($fullName, $officerId, $email, $department, $phone, "");
            $_SESSION['profile_message'] = "Please select an image file.";
        } else {
            $securityModelObj->updateProfile($fullName, $officerId, $email, $department, $phone, $pictureName);
            $_SESSION['profile_message'] = "Profile information updated on this page.";
        }
    }

    //header("Location: ../controller/profileController.php");
    header("Location: profileController.php");
    exit();
}

$profile = $securityModelObj->getProfile();

$message = "";
if (isset($_SESSION['profile_message'])) {
    $message = $_SESSION['profile_message'];
    $_SESSION['profile_message'] = "";
}

require_once(__DIR__ . "/../../View/Security/profile.php");
