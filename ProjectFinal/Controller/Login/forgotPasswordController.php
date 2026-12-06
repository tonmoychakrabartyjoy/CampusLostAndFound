<?php

require_once __DIR__ . '/../../Model/login/PasswordResetModel.php';

$resetModel = new PasswordResetModel();

$statusMsg = "";
$statusColor = "#d93025";
$oldEmail = "";
$oldToken = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oldEmail = isset($_POST['email']) ? $resetModel->cleanInput($_POST['email']) : "";
    $oldToken = isset($_POST['security_token']) ? $resetModel->cleanInput($_POST['security_token']) : "";

    if (isset($_POST['action']) && $_POST['action'] === 'request_token') {
        $result = $resetModel->validateTokenRequest($_POST);
        $statusMsg = $result['message'];
        if ($result['status']) {
            $statusColor = "#137333";
        }
    } elseif (isset($_POST['action']) && $_POST['action'] === 'reset_password') {
        $result = $resetModel->validatePasswordReset($_POST);
        $statusMsg = $result['message'];
        if ($result['status']) {
            $statusColor = "#137333";
            $oldEmail = "";
            $oldToken = "";
        }
    }
}

require_once __DIR__ . '/../../view/login/forgot_password.php';

?>