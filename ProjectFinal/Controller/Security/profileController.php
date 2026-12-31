<?php

session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'security') {
    header('Location: /CampusLostAndFound/ProjectFinal/Controller/Login/loginController.php');
    exit();
}

if (!isset($_SESSION['security_csrf'])) {
    $_SESSION['security_csrf'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/../../Model/Security/SecurityModel.php';

$securityModelObj = new SecurityModel();
$officerId = (int)$_SESSION['user_id'];

function saveProfileImage(array $file, int $officerId): string {
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return '';
    }

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowedExtensions = ['jpg', 'jpeg', 'png'];

    if (!in_array($extension, $allowedExtensions, true) || $file['size'] > 5 * 1024 * 1024) {
        return '';
    }

    $uploadDirectory = __DIR__ . '/../../uploads/security/profile/';
    if (!is_dir($uploadDirectory)) {
        mkdir($uploadDirectory, 0777, true);
    }

    $fileName = 'profile_' . $officerId . '_' . time() . '.' . $extension;
    $fullPath = $uploadDirectory . $fileName;

    if (!move_uploaded_file($file['tmp_name'], $fullPath)) {
        return '';
    }

    return 'uploads/security/profile/' . $fileName;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['security_csrf'], (string)$_POST['csrf_token'])) {
        $_SESSION['profile_message'] = 'Invalid form request. Please try again.';
    } else {
        $action = isset($_POST['action']) ? (string)$_POST['action'] : '';

        try {
            if ($action === 'update_profile') {
                $fullName = trim((string)($_POST['full_name'] ?? ''));
                $campusId = trim((string)($_POST['student_id'] ?? ''));
                $email = trim((string)($_POST['email'] ?? ''));
                $department = trim((string)($_POST['department'] ?? ''));
                $phone = trim((string)($_POST['phone'] ?? ''));
                $picturePath = '';

                if ($fullName === '' || $campusId === '' || $email === '' || $department === '') {
                    $_SESSION['profile_message'] = 'Please fill in all required profile fields.';
                } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $_SESSION['profile_message'] = 'Please enter a valid email address.';
                } else {
                    $pictureValid = true;
                    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] !== UPLOAD_ERR_NO_FILE) {
                        $picturePath = saveProfileImage($_FILES['profile_picture'], $officerId);
                        if ($picturePath === '') {
                            $pictureValid = false;
                            $_SESSION['profile_message'] = 'Please select a valid JPG or PNG image under 5 MB.';
                        }
                    }

                    if ($pictureValid) {
                        if ($securityModelObj->updateProfile($officerId, $fullName, $campusId, $email, $department, $phone, $picturePath)) {
                            $_SESSION['user_name'] = $fullName;
                            $_SESSION['user_email'] = $email;
                            $_SESSION['campus_id'] = $campusId;
                            $_SESSION['profile_message'] = 'Profile information updated successfully.';
                        } else {
                            $_SESSION['profile_message'] = 'Profile information could not be updated.';
                        }
                    }
                }
            } else if ($action === 'change_password') {
                $currentPassword = (string)($_POST['current_password'] ?? '');
                $newPassword = (string)($_POST['new_password'] ?? '');
                $confirmPassword = (string)($_POST['confirm_password'] ?? '');

                if ($currentPassword === '' || strlen($newPassword) < 6 || $newPassword !== $confirmPassword) {
                    $_SESSION['profile_message'] = 'Enter your current password and a matching new password of at least 6 characters.';
                } else {
                    $result = $securityModelObj->changePassword($officerId, $currentPassword, $newPassword);
                    $_SESSION['profile_message'] = $result['message'];
                }
            } else if ($action === 'update_notifications') {
                $notifyReports = isset($_POST['notify_reports']) ? 1 : 0;
                $notifyClaims = isset($_POST['notify_claims']) ? 1 : 0;
                $notifyRetention = isset($_POST['notify_retention']) ? 1 : 0;

                if ($securityModelObj->updateNotifications($officerId, $notifyReports, $notifyClaims, $notifyRetention)) {
                    $_SESSION['profile_message'] = 'Notification preferences saved successfully.';
                } else {
                    $_SESSION['profile_message'] = 'Notification preferences could not be saved.';
                }
            }
        } catch (PDOException $e) {
            $_SESSION['profile_message'] = 'A database error occurred while updating your profile.';
        }
    }

    header('Location: profileController.php');
    exit();
}

$profile = $securityModelObj->getProfile($officerId);
$csrfToken = $_SESSION['security_csrf'];

$message = '';
if (isset($_SESSION['profile_message'])) {
    $message = $_SESSION['profile_message'];
    unset($_SESSION['profile_message']);
}

require_once __DIR__ . '/../../View/Security/profile.php';

?>
