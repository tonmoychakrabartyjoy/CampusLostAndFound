<?php

require_once __DIR__ . '/../../model/student/ItemsBrowseModel.php';

$browseModel = new ItemsBrowseModel();

$searchQuery = isset($_GET['q']) ? $browseModel->cleanFilterParam($_GET['q']) : "";
$selectedCategory = isset($_GET['category']) ? $browseModel->cleanFilterParam($_GET['category']) : "";
$selectedLocation = isset($_GET['location']) ? $browseModel->cleanFilterParam($_GET['location']) : "";
$selectedType = isset($_GET['type']) ? $browseModel->cleanFilterParam($_GET['type']) : "";

$user = $browseModel->getUserInfo();
$items = $browseModel->getAllItems();
$totalItems = count($items);

require_once __DIR__ . '/../../view/student/items_browse.php';

?>