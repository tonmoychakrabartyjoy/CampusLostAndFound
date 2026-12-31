<?php

session_start();

/*
// Uncomment this guard once login.php sets $_SESSION['user_email'] and $_SESSION['role']:
if (!isset($_SESSION['user_email']) || $_SESSION['role'] !== 'student') {
    header("Location: ../../view/login.php?error=" . urlencode("Please login first."));
    exit();
}
*/

require_once __DIR__ . '/../../model/student/ItemsBrowseModel.php';

$browseModel  = new ItemsBrowseModel();
$cookieExpiry = time() + (86400 * 7);

$sessionUserId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
$sessionEmail  = isset($_SESSION['user_email']) ? (string)$_SESSION['user_email'] : null;

$baseUser = $browseModel->getUserInfo($sessionUserId, $sessionEmail, 0);
$uid      = (int)$baseUser['id'];

$action = isset($_GET['action']) ? $browseModel->cleanFilterParam((string)$_GET['action']) : '';

$savedFilters = [];
if (isset($_COOKIE['clf_saved_filters'])) {
    $decoded = json_decode($_COOKIE['clf_saved_filters'], true);
    if (is_array($decoded)) {
        $savedFilters = $decoded;
    }
}

$lastSearchQuery = isset($_COOKIE['clf_last_search'])
    ? $browseModel->cleanFilterParam((string)$_COOKIE['clf_last_search'])
    : '';

if ($action === 'clear_all') {
    setcookie('clf_saved_filters', '', time() - 3600, '/');
    setcookie('clf_last_search', '', time() - 3600, '/');
    $browseModel->clearAllUserSavedSearches($uid);

    $savedFilters     = [];
    $lastSearchQuery  = '';
    $searchQuery      = '';
    $selectedCategory = '';
    $selectedLocation = '';
    $selectedType     = '';
    $selectedDate     = '';
} elseif ($action === 'delete_alert') {
    setcookie('clf_last_search', '', time() - 3600, '/');
    $browseModel->clearUserSavedAlert($uid);

    $lastSearchQuery  = '';
    $searchQuery      = isset($savedFilters['q']) ? $browseModel->cleanFilterParam((string)$savedFilters['q']) : '';
    $selectedCategory = isset($savedFilters['category']) ? $browseModel->cleanFilterParam((string)$savedFilters['category']) : '';
    $selectedLocation = isset($savedFilters['location']) ? $browseModel->cleanFilterParam((string)$savedFilters['location']) : '';
    $selectedType     = isset($savedFilters['type']) ? $browseModel->cleanFilterParam((string)$savedFilters['type']) : '';
    $selectedDate     = isset($savedFilters['date']) ? $browseModel->cleanFilterParam((string)$savedFilters['date']) : '';
} else {
    $hasIncomingParams = isset($_GET['q']) || isset($_GET['category']) || isset($_GET['location']) || isset($_GET['type']) || isset($_GET['date']);

    if ($hasIncomingParams) {
        $searchQuery      = isset($_GET['q']) ? $browseModel->cleanFilterParam((string)$_GET['q']) : '';
        $selectedCategory = isset($_GET['category']) ? $browseModel->cleanFilterParam((string)$_GET['category']) : '';
        $selectedLocation = isset($_GET['location']) ? $browseModel->cleanFilterParam((string)$_GET['location']) : '';
        $selectedType     = isset($_GET['type']) ? $browseModel->cleanFilterParam((string)$_GET['type']) : '';
        $selectedDate     = isset($_GET['date']) ? $browseModel->cleanFilterParam((string)$_GET['date']) : '';

        $filterPayload = [
            'q'        => $searchQuery,
            'category' => $selectedCategory,
            'location' => $selectedLocation,
            'type'     => $selectedType,
            'date'     => $selectedDate
        ];

        setcookie('clf_saved_filters', json_encode($filterPayload), $cookieExpiry, '/');
        $savedFilters = $filterPayload;

        if ($searchQuery !== '') {
            setcookie('clf_last_search', $searchQuery, $cookieExpiry, '/');
            $lastSearchQuery = $searchQuery;
        }

        $browseModel->saveUserSearch($uid, $searchQuery, $selectedCategory, $selectedLocation, $selectedType);
    } else {
        // Fallback to MySQL saved_searches if cookies are empty
        if (empty($savedFilters) && $lastSearchQuery === '') {
            $dbSaved = $browseModel->getLatestSavedSearch($uid);
            if ($dbSaved !== null) {
                $savedFilters    = $dbSaved;
                $lastSearchQuery = $dbSaved['q'];
            }
        }

        $searchQuery      = isset($savedFilters['q']) ? $browseModel->cleanFilterParam((string)$savedFilters['q']) : '';
        $selectedCategory = isset($savedFilters['category']) ? $browseModel->cleanFilterParam((string)$savedFilters['category']) : '';
        $selectedLocation = isset($savedFilters['location']) ? $browseModel->cleanFilterParam((string)$savedFilters['location']) : '';
        $selectedType     = isset($savedFilters['type']) ? $browseModel->cleanFilterParam((string)$savedFilters['type']) : '';
        $selectedDate     = isset($savedFilters['date']) ? $browseModel->cleanFilterParam((string)$savedFilters['date']) : '';
    }
}

$categories    = $browseModel->getActiveCategories();
$locations     = $browseModel->getActiveLocations();
$matchedAlerts = $browseModel->getMatchingFoundAlerts($lastSearchQuery);
$alertCount    = count($matchedAlerts);

$user       = $browseModel->getUserInfo($sessionUserId, $sessionEmail, $alertCount);
$items      = $browseModel->filterItems($searchQuery, $selectedCategory, $selectedLocation, $selectedType, $selectedDate);
$totalItems = count($items);

require_once __DIR__ . '/../../view/student/items_browse.php';

?>