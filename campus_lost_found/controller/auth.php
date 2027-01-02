<?php
// Included by every protected controller and api file (RBAC)
session_start();
require_once(__DIR__ . "/../model/UserModel.php");

// true only for a logged in user who is STILL an active admin in the database
function isAdmin() {
	if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
		return false;
	}
	$user = (new UserModel())->findById($_SESSION['user_id']);
	return $user && $user['role'] === 'admin' && $user['status'] === 'Active';
}

// for pages: send everyone else to the login page
function requireAdmin() {
	if (!isAdmin()) {
		$_SESSION['login_error'] = "Please log in as an administrator.";
		header("Location: ../view/login.php");
		exit();
	}
}

// CSRF: every POST must carry the token stored in the session
function checkToken() {
	if (!isset($_POST['token'], $_SESSION['token']) || !hash_equals($_SESSION['token'], $_POST['token'])) {
		http_response_code(403);
		die("Invalid request token.");
	}
}

// save a one-time message and go back to a controller
function redirectWith($page, $type, $message) {
	$_SESSION['flash'] = ["type" => $type, "message" => $message];
	header("Location: $page");
	exit();
}
