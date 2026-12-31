<?php

session_start();

/*
// Uncomment this guard once login.php sets $_SESSION['user_email'] and $_SESSION['role']:
if (!isset($_SESSION['user_email']) || $_SESSION['role'] !== 'student') {
    header("Location: ../../view/login.php?error=" . urlencode("Please login first."));
    exit();
}
*/

require_once __DIR__ . '/../../model/student/ProfileModel.php';

$profileModel  = new ProfileModel();
$sessionUserId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
$sessionEmail  = isset($_SESSION['user_email']) ? (string)$_SESSION['user_email'] : null;

$profile = $profileModel->getProfileData($sessionUserId, $sessionEmail);

$profileMsg       = '';
$profileMsgColor  = '#d93025';
$passwordMsg      = '';
$passwordMsgColor = '#d93025';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['form_action']) ? (string)$_POST['form_action'] : '';

    if ($action === 'update_profile') {
        $result     = $profileModel->updateProfile((int)$profile['id'], $_POST);
        $profileMsg = $result['message'];

        if ($result['status']) {
            $profileMsgColor = '#137333';
            $profile = $profileModel->getProfileData((int)$profile['id'], $sessionEmail);

            if (isset($_SESSION['user_name'])) {
                $_SESSION['user_name'] = $profile['fullName'];
            }
        } else {
            // Preserve typed values if server-side validation fails
            $profile['fullName']    = isset($_POST['full_name']) ? $profileModel->cleanInput((string)$_POST['full_name']) : $profile['fullName'];
            $profile['department']  = isset($_POST['department']) ? $profileModel->cleanInput((string)$_POST['department']) : $profile['department'];
            $profile['phone']       = isset($_POST['phone_number']) ? $profileModel->cleanInput((string)$_POST['phone_number']) : $profile['phone'];
            $profile['emailAlerts'] = isset($_POST['email_alerts']);
        }
    }

    if ($action === 'change_password') {
        $result      = $profileModel->updatePassword((int)$profile['id'], $_POST);
        $passwordMsg = $result['message'];

        if ($result['status']) {
            $passwordMsgColor = '#137333';
        }
    }
}

require_once __DIR__ . '/../../view/student/profile.php';

?>