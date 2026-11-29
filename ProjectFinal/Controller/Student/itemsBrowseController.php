<?php

require_once __DIR__ . '/../../model/student/ItemsBrowseModel.php';

$searchQuery = isset($_GET['q']) ? trim($_GET['q']) : "";
$selectedCategory = isset($_GET['category']) ? trim($_GET['category']) : "";
$selectedLocation = isset($_GET['location']) ? trim($_GET['location']) : "";
$selectedType = isset($_GET['type']) ? trim($_GET['type']) : "";


$user = getBrowsePageUser();
$items = getAllCatalogItems();
$totalItems = count($items);


require_once __DIR__ . '/../../view/student/items_browse.php';

?>