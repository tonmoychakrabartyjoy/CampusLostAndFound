<?php
session_start();
require_once("../model/UserModel.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	header("Location: ../view/login.php");
	exit();
}

$email = trim($_POST['email'] ?? "");
$password = $_POST['pass'] ?? "";
$error = "";

// PHP form validation
if ($email === "" || $password === "") {
	$error = "Email and password are required.";
} else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
	$error = "Email is invalid.";
} else {
	$user = (new UserModel())->findByEmail($email);
	if (!$user || !password_verify($password, $user['password_hash'])) {
		$error = "Wrong email or password.";
	} else if ($user['status'] !== 'Active') {
		$error = "This account is deactivated.";
	} else if ($user['role'] !== 'admin') {
		$error = "This portal is for administrators only.";
	}
}

if ($error !== "") {
	$_SESSION['login_error'] = $error;
	header("Location: ../view/login.php");
	exit();
}

session_regenerate_id(true); // new session id after login
$_SESSION['logged_in'] = true;
$_SESSION['user_id'] = $user['id'];
$_SESSION['name'] = $user['full_name'];
$_SESSION['role'] = $user['role'];
$_SESSION['token'] = bin2hex(random_bytes(16));

// "Remember my email" cookie (30 days). The password is never stored in a cookie.
if (isset($_POST['remember'])) {
	setcookie("remember_email", $email, time() + 3600 * 24 * 30, "/");
} else {
	setcookie("remember_email", "", time() - 3600, "/");
}
header("Location: ./dashboardController.php");
