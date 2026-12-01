<?php

require_once __DIR__ . '/../../model/student/ProfileModel.php';

$profileModel = new ProfileModel();
$profile = $profileModel->getProfileData();

$profileMsg = "";
$profileMsgColor = "#d93025";
$passwordMsg = "";
$passwordMsgColor = "#d93025";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['form_action']) && $_POST['form_action'] === 'update_profile') {
        $result = $profileModel->validateProfileUpdate($_POST);
        $profileMsg = $result['message'];
        if ($result['status']) {
            $profileMsgColor = "#137333";
            $profile['fullName'] = $profileModel->cleanInput($_POST['full_name']);
            $profile['department'] = $profileModel->cleanInput($_POST['department']);
            $profile['phone'] = $profileModel->cleanInput($_POST['phone_number']);
            $profile['emailAlerts'] = isset($_POST['email_alerts']);
        }
    }

    if (isset($_POST['form_action']) && $_POST['form_action'] === 'change_password') {
        $result = $profileModel->validatePasswordUpdate($_POST);
        $passwordMsg = $result['message'];
        if ($result['status']) {
            $passwordMsgColor = "#137333";
        }
    }
}

require_once __DIR__ . '/../../view/student/profile.php';

?>