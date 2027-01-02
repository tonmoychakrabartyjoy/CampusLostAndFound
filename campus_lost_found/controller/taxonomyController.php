<?php
require_once("auth.php");
require_once("../model/TaxonomyModel.php");
require_once("../model/AuditModel.php");
requireAdmin();
$tax = new TaxonomyModel();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	checkToken();
	$page = "taxonomyController.php";
	$action = $_POST['action'] ?? "";
	$type = $_POST['type'] ?? "";
	$id = (int) ($_POST['id'] ?? 0);
	$name = trim($_POST['name'] ?? "");

	if (!$tax->isType($type)) {
		redirectWith($page, "error", "Choose category or location.");
	}
	$row = $id > 0 ? $tax->find($type, $id) : false;
	if ($action !== "add" && !$row) {
		redirectWith($page, "error", "Entry not found.");
	}

	if ($action === "delete" && $type === "category") {
		$tax->delete($type, $id);
		$message = "Deleted category " . $row['name'];
	} else if ($action === "add" || $action === "rename") {
		$max = $type === "category" ? 100 : 120;
		if (strlen($name) < 2 || strlen($name) > $max) {
			redirectWith($page, "error", "Name must be 2 to $max characters.");
		}
		if ($tax->nameTaken($type, $name, $id)) {
			redirectWith($page, "error", "That name already exists.");
		}
		if ($action === "add") {
			$tax->add($type, $name);
			$message = "Added $type $name";
		} else {
			$tax->rename($type, $id, $name);
			$message = "Renamed " . $row['name'] . " to $name";
		}
	} else {
		redirectWith($page, "error", "Unknown action.");
	}
	(new AuditModel())->log($_SESSION['user_id'], "Taxonomy Update", $message);
	redirectWith($page, "success", $message . ".");
}

$locations = $tax->getAll("location");
$categories = $tax->getAll("category");
include("../view/admin/taxonomy.php");
