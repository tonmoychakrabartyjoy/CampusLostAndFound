<?php
// AJAX (POST): switch the status of a user, category or location. Replies in JSON.
require_once("../controller/auth.php");
require_once("../model/TaxonomyModel.php");
require_once("../model/AuditModel.php");
header("Content-Type: application/json");

function reply($code, $data) {
	http_response_code($code);
	echo json_encode($data);
	exit();
}

if (!isAdmin()) {
	reply(403, ["success" => false, "message" => "Admin login required."]);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	reply(405, ["success" => false, "message" => "POST only."]);
}
checkToken();

$type = $_POST['type'] ?? "";
$id = (int) ($_POST['id'] ?? 0);
$tax = new TaxonomyModel();

if ($type === "user") {
	$userModel = new UserModel();
	$user = $userModel->findById($id);
	if (!$user || $id === (int) $_SESSION['user_id']) {
		reply(400, ["success" => false, "message" => "This account cannot be changed."]);
	}
	$status = $user['status'] === "Active" ? "Deactivated" : "Active";
	$userModel->setStatus($id, $status);
	$label = $user['email'];
} else if ($tax->isType($type) && ($row = $tax->find($type, $id))) {
	$status = $tax->toggle($type, $id);
	$label = $row['name'];
} else {
	reply(400, ["success" => false, "message" => "Record not found."]);
}

(new AuditModel())->log($_SESSION['user_id'], "Status Change", "$type $label is now $status");
reply(200, ["success" => true, "status" => $status]);
