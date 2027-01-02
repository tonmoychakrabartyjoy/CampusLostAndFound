<?php
// AJAX (GET): is this email already registered? Replies in JSON.
require_once("../controller/auth.php");
header("Content-Type: application/json");

if (!isAdmin()) {
	http_response_code(403);
	echo json_encode(["taken" => false]);
	exit();
}
$taken = (new UserModel())->emailTaken(trim($_GET['email'] ?? ""), (int) ($_GET['id'] ?? 0));
echo json_encode(["taken" => $taken]);
