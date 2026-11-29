<?php

require_once __DIR__ . '/../../model/student/ProfileModel.php';

$profile = getStudentProfileData();
$profileMsg = "";
$profileMsgColor = "#d93025";
$passwordMsg = "";
$passwordMsgColor = "#d93025";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['form_action']) && $_POST['form_action'] === 'update_profile') {
        $result = validateProfileUpdate($_POST);
        $profileMsg = $result['message'];
        if ($result['status']) {
            $profileMsgColor = "#137333";
            $profile['fullName'] = cleanProfileInput($_POST['full_name']);
            $profile['department'] = cleanProfileInput($_POST['department']);
            $profile['phone'] = cleanProfileInput($_POST['phone_number']);
            $profile['emailAlerts'] = isset($_POST['email_alerts']);
        }
    }

    if (isset($_POST['form_action']) && $_POST['form_action'] === 'change_password') {
        $result = validatePasswordUpdate($_POST);
        $passwordMsg = $result['message'];
        if ($result['status']) {
            $passwordMsgColor = "#137333";
        }
    }
}

require_once __DIR__ . '/../../view/student/profile.php';

?>