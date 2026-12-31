<?php

session_start();

require_once __DIR__ . '/../../Model/Login/RegisterModel.php';

$registerModel = new RegisterModel();
$message = '';
$messageType = '';
$oldData = [
    'full_name' => '',
    'user_id' => '',
    'email' => '',
    'role' => ''
];

if (!isset($_SESSION['register_csrf'])) {
    $_SESSION['register_csrf'] = bin2hex(random_bytes(32));
}

if (isset($_SESSION['register_message'])) {
    $message = $_SESSION['register_message'];
    $messageType = $_SESSION['register_message_type'];
    unset($_SESSION['register_message']);
    unset($_SESSION['register_message_type']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oldData['full_name'] = isset($_POST['full_name']) ? $registerModel->cleanInput((string)$_POST['full_name']) : '';
    $oldData['user_id'] = isset($_POST['user_id']) ? $registerModel->cleanInput((string)$_POST['user_id']) : '';
    $oldData['email'] = isset($_POST['email']) ? $registerModel->cleanInput((string)$_POST['email']) : '';
    $oldData['role'] = isset($_POST['role']) ? $registerModel->cleanInput((string)$_POST['role']) : '';

    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['register_csrf'], (string)$_POST['csrf_token'])) {
        $message = 'Invalid form request. Please try again.';
        $messageType = 'error';
    } else {
        $result = $registerModel->registerUser($_POST);
        $message = $result['message'];

        if ($result['status']) {
            $_SESSION['register_message'] = $message;
            $_SESSION['register_message_type'] = 'success';
            header('Location: registerController.php');
            exit();
        } else {
            $messageType = 'error';
        }
    }
}

$csrfToken = $_SESSION['register_csrf'];

require_once __DIR__ . '/../../View/Login/register.php';

?>
