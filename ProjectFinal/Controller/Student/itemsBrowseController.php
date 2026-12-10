<?php

require_once __DIR__ . '/../../model/student/ItemsBrowseModel.php';

$browseModel = new ItemsBrowseModel();
$cookieExpiry = time() + (86400 * 7);

$action = isset($_GET['action']) ? $browseModel->cleanFilterParam($_GET['action']) : "";

$savedFilters = [];
if (isset($_COOKIE['clf_saved_filters'])) {
    $decoded = json_decode($_COOKIE['clf_saved_filters'], true);
    if (is_array($decoded)) {
        $savedFilters = $decoded;
    }
}

$lastSearchQuery = isset($_COOKIE['clf_last_search']) ? $browseModel->cleanFilterParam($_COOKIE['clf_last_search']) : "";

if ($action === "clear_all") {
    setcookie("clf_saved_filters", "", time() - 3600, "/");
    setcookie("clf_last_search", "", time() - 3600, "/");
    $savedFilters = [];
    $lastSearchQuery = "";
    $searchQuery = "";
    $selectedCategory = "";
    $selectedLocation = "";
    $selectedType = "";
    $selectedDate = "";
} elseif ($action === "delete_alert") {
    setcookie("clf_last_search", "", time() - 3600, "/");
    $lastSearchQuery = "";
    $searchQuery = isset($savedFilters['q']) ? $savedFilters['q'] : "";
    $selectedCategory = isset($savedFilters['category']) ? $savedFilters['category'] : "";
    $selectedLocation = isset($savedFilters['location']) ? $savedFilters['location'] : "";
    $selectedType = isset($savedFilters['type']) ? $savedFilters['type'] : "";
    $selectedDate = isset($savedFilters['date']) ? $savedFilters['date'] : "";
} else {
    $hasIncomingParams = isset($_GET['q']) || isset($_GET['category']) || isset($_GET['location']) || isset($_GET['type']) || isset($_GET['date']);

    if ($hasIncomingParams) {
        $searchQuery = isset($_GET['q']) ? $browseModel->cleanFilterParam($_GET['q']) : "";
        $selectedCategory = isset($_GET['category']) ? $browseModel->cleanFilterParam($_GET['category']) : "";
        $selectedLocation = isset($_GET['location']) ? $browseModel->cleanFilterParam($_GET['location']) : "";
        $selectedType = isset($_GET['type']) ? $browseModel->cleanFilterParam($_GET['type']) : "";
        $selectedDate = isset($_GET['date']) ? $browseModel->cleanFilterParam($_GET['date']) : "";

        $filterPayload = [
            "q" => $searchQuery,
            "category" => $selectedCategory,
            "location" => $selectedLocation,
            "type" => $selectedType,
            "date" => $selectedDate
        ];

        setcookie("clf_saved_filters", json_encode($filterPayload), $cookieExpiry, "/");
        $savedFilters = $filterPayload;

        if ($searchQuery !== "") {
            setcookie("clf_last_search", $searchQuery, $cookieExpiry, "/");
            $lastSearchQuery = $searchQuery;
        }
    } else {
        $searchQuery = isset($savedFilters['q']) ? $savedFilters['q'] : "";
        $selectedCategory = isset($savedFilters['category']) ? $savedFilters['category'] : "";
        $selectedLocation = isset($savedFilters['location']) ? $savedFilters['location'] : "";
        $selectedType = isset($savedFilters['type']) ? $savedFilters['type'] : "";
        $selectedDate = isset($savedFilters['date']) ? $savedFilters['date'] : "";
    }
}

$matchedAlerts = $browseModel->getMatchingFoundAlerts($lastSearchQuery);
$alertCount = count($matchedAlerts);

$user = $browseModel->getUserInfo($alertCount);
$items = $browseModel->filterItems($searchQuery, $selectedCategory, $selectedLocation, $selectedType, $selectedDate);
$totalItems = count($items);

require_once __DIR__ . '/../../view/student/items_browse.php';

?>