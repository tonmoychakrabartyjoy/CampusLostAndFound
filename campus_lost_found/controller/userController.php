<?php
require_once("auth.php");
require_once("../model/AuditModel.php");
requireAdmin();
$userModel = new UserModel();
$audit = new AuditModel();
$roles = ["student", "staff", "security", "admin"];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	checkToken();
	$action = $_POST['action'] ?? "";
	$id = (int) ($_POST['id'] ?? 0);

	if ($action === "delete") {
		$user = $userModel->findById($id);
		if (!$user || $id === (int) $_SESSION['user_id']) {
			redirectWith("userController.php", "error", "This account cannot be deleted.");
		}
		$userModel->deleteUser($id);
		$audit->log($_SESSION['user_id'], "User Moderation", "Deleted account " . $user['email']);
		redirectWith("userController.php", "success", "Account deleted.");
	}

	// create or update: same validation
	$data = [
		"campus_id" => trim($_POST['campus_id'] ?? ""),
		"full_name" => trim($_POST['full_name'] ?? ""),
		"email" => strtolower(trim($_POST['email'] ?? "")),
		"role" => $_POST['role'] ?? "",
		"status" => $_POST['status'] ?? "",
		"password" => $_POST['password'] ?? ""
	];
	$errors = [];
	if (!preg_match('/^[A-Za-z0-9\-]{3,30}$/', $data['campus_id'])) {
		$errors['campus_id'] = "3-30 letters, numbers or dashes";
	} else if ($userModel->campusIdTaken($data['campus_id'], $id)) {
		$errors['campus_id'] = "This campus ID already exists";
	}
	if (!preg_match('/^[A-Za-z][A-Za-z. \-]{2,119}$/', $data['full_name'])) {
		$errors['full_name'] = "Enter at least 3 letters";
	}
	if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || !preg_match('/[@.]aiub\.edu$/', $data['email'])) {
		$errors['email'] = "Use a valid AIUB email";
	} else if ($userModel->emailTaken($data['email'], $id)) {
		$errors['email'] = "This email already exists";
	}
	if (!in_array($data['role'], $roles)) {
		$errors['role'] = "Select a role";
	}
	if (!in_array($data['status'], ["Active", "Deactivated"])) {
		$errors['status'] = "Select a status";
	}
	// password: required for a new account, optional while editing
	if (($id === 0 || $data['password'] !== "") && strlen($data['password']) < 8) {
		$errors['password'] = "At least 8 characters";
	}
	if ($id === (int) $_SESSION['user_id'] && ($data['role'] !== "admin" || $data['status'] !== "Active")) {
		$errors['role'] = "You cannot remove your own admin access";
	}
	if ($id > 0 && !$userModel->findById($id)) {
		redirectWith("userController.php", "error", "Account not found.");
	}

	if (!empty($errors)) {
		unset($data['password']);
		$_SESSION['errors'] = $errors;
		$_SESSION['old'] = $data;
		header("Location: userController.php" . ($id > 0 ? "?edit=$id" : ""));
		exit();
	}
	if ($id > 0) {
		$userModel->updateUser($id, $data);
		$audit->log($_SESSION['user_id'], "User Moderation", "Updated account " . $data['email']);
	} else {
		$userModel->createUser($data);
		$audit->log($_SESSION['user_id'], "User Provisioning", "Created " . $data['role'] . " account " . $data['email']);
	}
	redirectWith("userController.php", "success", $id > 0 ? "Account updated." : "Account created.");
}

$editId = (int) ($_GET['edit'] ?? 0);
$editUser = $editId > 0 ? $userModel->findById($editId) : false;
$errors = $_SESSION['errors'] ?? [];
$form = $_SESSION['old'] ?? ($editUser ?: []);
unset($_SESSION['errors'], $_SESSION['old']);
$search = trim($_GET['q'] ?? "");
$users = $userModel->getUserList($search);
include("../view/admin/users.php");
