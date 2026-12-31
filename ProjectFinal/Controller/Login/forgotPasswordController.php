<?php

require_once __DIR__ . '/../../Model/Login/PasswordResetModel.php';

$resetModel = new PasswordResetModel();

$statusMsg   = '';
$statusColor = '#d93025';
$oldEmail    = '';
$oldToken    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oldEmail = isset($_POST['email']) ? $resetModel->cleanInput((string)$_POST['email']) : '';
    $oldToken = isset($_POST['security_token']) ? $resetModel->cleanInput((string)$_POST['security_token']) : '';
    $action   = isset($_POST['action']) ? (string)$_POST['action'] : '';

    if ($action === 'request_token') {
        $result    = $resetModel->validateTokenRequest($_POST);
        $statusMsg = $result['message'];
        if ($result['status']) {
            $statusColor = '#137333';
            $oldToken    = '';
        }
    } elseif ($action === 'reset_password') {
        $result    = $resetModel->validatePasswordReset($_POST);
        $statusMsg = $result['message'];
        if ($result['status']) {
            $statusColor = '#137333';
            $oldEmail    = '';
            $oldToken    = '';
        }
    }
}

require_once __DIR__ . '/../../view/Login/forgot_password.php';

?>