<?php
require_once("auth.php");
require_once("../model/ItemModel.php");
require_once("../model/TaxonomyModel.php");
requireAdmin();

$search = trim($_GET['q'] ?? "");
$category = (int) ($_GET['category'] ?? 0);
$location = (int) ($_GET['location'] ?? 0);
$type = $_GET['type'] ?? "";

$items = (new ItemModel())->getLiveItems($search, $category, $location, $type);
$tax = new TaxonomyModel();
$categories = $tax->getAll("category");
$locations = $tax->getAll("location");
include("../view/admin/items.php");
